<?php

namespace App\Services;

use App\Models\PembukuanAkun;
use App\Models\PembukuanTransaksi;
use App\Models\PembukuanTransaksiRiwayat;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PembukuanJurnalService
{
    public function catat(
        array $data,
        array $rincian,
        User $pengguna,
        ?array $sumber = null
    ): PembukuanTransaksi {

        if ($sumber !== null) {
            $sumber = Validator::make($sumber, [
                'sumber_modul' => 'required|string|max:100',
                'sumber_id' => 'required|integer|min:1',
                'sumber_kunci' => 'required|string|max:191',
            ])->validate();
        }
        $data = Validator::make($data, [
            'request_id' => ['required', 'uuid'],

            'jenis_transaksi' => [
                'required',
                Rule::in([
                    'pemasukan',
                    'pengeluaran',
                    'tambah_modal',
                    'tarik_modal',
                    'penyesuaian',
                    'modal_awal',
                ]),
            ],

            'tanggal_transaksi' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:1900-01-01',
                'before_or_equal:' . now()->toDateString(),
            ],

            'nama_pihak' => [
                'nullable',
                'string',
                'max:255',
            ],

            'uraian' => [
                'required',
                'string',
                'max:5000',
            ],

            'nomor_referensi' => [
                'nullable',
                'string',
                'max:150',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ])->validate();

        $rincian = Validator::make(
            ['jurnal' => $rincian],
            [
                'jurnal' => [
                    'required',
                    'array',
                    'min:2',
                    'max:100',
                ],

                'jurnal.*.akun_id' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'jurnal.*.debit' => [
                    'required',
                    'regex:/^\d{1,16}(?:\.\d{1,2})?$/',
                ],

                'jurnal.*.kredit' => [
                    'required',
                    'regex:/^\d{1,16}(?:\.\d{1,2})?$/',
                ],

                'jurnal.*.keterangan' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],
            ]
        )->validate()['jurnal'];

        $totalDebit = '0.00';
        $totalKredit = '0.00';

        $jurnal = [];

        foreach (array_values($rincian) as $index => $baris) {

            $debit = bcadd(
                (string) $baris['debit'],
                '0',
                2
            );

            $kredit = bcadd(
                (string) $baris['kredit'],
                '0',
                2
            );

            $adaDebit = bccomp($debit, '0', 2) > 0;
            $adaKredit = bccomp($kredit, '0', 2) > 0;

            if ($adaDebit === $adaKredit) {
                throw ValidationException::withMessages([
                    'jurnal.' . $index =>
                        'Setiap baris jurnal wajib memiliki '
                        . 'nominal Debit atau Kredit, bukan keduanya.',
                ]);
            }

            $totalDebit = bcadd(
                $totalDebit,
                $debit,
                2
            );

            $totalKredit = bcadd(
                $totalKredit,
                $kredit,
                2
            );

            $jurnal[] = [
                'akun_id' => (int) $baris['akun_id'],
                'urutan' => $index + 1,
                'debit' => $debit,
                'kredit' => $kredit,
                'keterangan' => $this->teks(
                    $baris['keterangan'] ?? null
                ),
            ];
        }

        if (
            bccomp($totalDebit, $totalKredit, 2) !== 0
            || bccomp($totalDebit, '0', 2) <= 0
        ) {
            throw ValidationException::withMessages([
                'jurnal' =>
                    'Total Debit wajib sama dengan Total Kredit '
                    . 'dan lebih besar dari nol.',
            ]);
        }

        if (
            bccomp(
                $totalDebit,
                '9999999999999999.99',
                2
            ) > 0
        ) {
            throw ValidationException::withMessages([
                'jurnal' =>
                    'Total nominal melebihi kapasitas penyimpanan.',
            ]);
        }

        $uraian = $this->teks($data['uraian']);

        if ($uraian === null) {
            throw ValidationException::withMessages([
                'uraian' => 'Uraian transaksi wajib diisi.',
            ]);
        }

        $requestId = strtolower($data['request_id']);

        $payload = [
            'jenis_transaksi' => $data['jenis_transaksi'],
            'tanggal_transaksi' => $data['tanggal_transaksi'],
            'nama_pihak' => $this->teks(
                $data['nama_pihak'] ?? null
            ),
            'uraian' => $uraian,
            'nomor_referensi' => $this->teks(
                $data['nomor_referensi'] ?? null
            ),
            'total_nominal' => $totalDebit,
            'keterangan' => $this->teks(
                $data['keterangan'] ?? null
            ),
            'user_id' => (int) $pengguna->id,
        ];

        if ($sumber !== null) {
            $payload += $sumber + ['sumber_pencatatan' => 'otomatis'];
        }

        $requestHash = hash(
            'sha256',
            json_encode(
                [
                    'transaksi' => $payload,
                    'jurnal' => $jurnal,
                ],
                JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
                | JSON_THROW_ON_ERROR
            )
        );

        try {

            return DB::transaction(function () use (
                $payload,
                $jurnal,
                $requestId,
                $requestHash,
                $pengguna
            ) {

                $transaksiLama = PembukuanTransaksi::query()
                    ->where('request_id', $requestId)
                    ->first();

                if ($transaksiLama) {
                    return $this->verifikasiRequest(
                        $transaksiLama,
                        $requestHash,
                        $pengguna
                    );
                }

                $akunIds = array_values(array_unique(
                    array_column($jurnal, 'akun_id')
                ));

                sort($akunIds);

                $akun = PembukuanAkun::query()
                    ->whereIn('id', $akunIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($jurnal as $index => $baris) {

                    $master = $akun->get($baris['akun_id']);

                    if (
                        !$master
                        || !$master->is_active
                        || !$master->is_posting
                    ) {
                        throw ValidationException::withMessages([
                            'jurnal.' . $index . '.akun_id' =>
                                'Akun tidak tersedia, tidak aktif, '
                                . 'atau bukan akun posting.',
                        ]);
                    }
                }

                $nomor = $this->generateNomor(
                    $payload['tanggal_transaksi']
                );

                $transaksi = PembukuanTransaksi::create(
                    array_merge($payload, [
                        'nomor_transaksi' => $nomor,
                        'request_id' => $requestId,
                        'request_hash' => $requestHash,
                        'sumber_pencatatan' => $payload['sumber_pencatatan'] ?? 'manual',
                        'status' => 'aktif',
                    ])
                );

                $transaksi->jurnal()->createMany($jurnal);

                PembukuanTransaksiRiwayat::create([
                    'transaksi_id' => $transaksi->id,
                    'jenis_aktivitas' => 'buat',
                    'data_sebelum' => null,
                    'data_sesudah' => [
                        'transaksi' =>
                            $transaksi->getAttributes(),
                        'jurnal' => $jurnal,
                    ],
                    'alasan' => null,
                    'user_id' => $pengguna->id,
                    'nama_pengguna' => $pengguna->name,
                    'created_at' => now(),
                ]);

                return $transaksi->load('jurnal.akun');

            }, 5);

        } catch (UniqueConstraintViolationException $e) {

            $transaksiLama = PembukuanTransaksi::query()
                ->where('request_id', $requestId)
                ->first();

            if (!$transaksiLama) {
                throw $e;
            }

            return $this->verifikasiRequest(
                $transaksiLama,
                $requestHash,
                $pengguna
            );
        }
    }

    public function batalkan(int $id, string $jenis, string $alasan, User $pengguna): PembukuanTransaksi
    {
        $alasan = trim($alasan);
        Validator::make(['alasan' => $alasan], ['alasan' => 'required|string|max:1000'])->validate();
        return DB::transaction(function () use ($id, $jenis, $alasan, $pengguna) {
            PembukuanAkun::query()->orderBy('id')->lockForUpdate()->firstOrFail();
            $asal = PembukuanTransaksi::where('jenis_transaksi', $jenis)->lockForUpdate()->findOrFail($id);
            if ($asal->status !== 'aktif' || $asal->transaksi_asal_id !== null || $asal->sumber_pencatatan !== 'manual' || $asal->jenis_transaksi === 'modal_awal' || $asal->transaksiPembalik()->exists()) {
                throw ValidationException::withMessages(['alasan' => 'Transaksi ini tidak dapat dibatalkan.']);
            }
            $tanggal = now()->toDateString();
            if ($tanggal < $asal->tanggal_transaksi->format('Y-m-d')) {
                throw ValidationException::withMessages(['alasan' => 'Tanggal pembatalan mendahului transaksi asli.']);
            }
            $sebelum = $asal->getAttributes();
            $baris = $asal->jurnal()->get()->map(fn ($j) => [
                'akun_id' => $j->akun_id, 'urutan' => $j->urutan,
                'debit' => $j->kredit, 'kredit' => $j->debit, 'keterangan' => $j->keterangan,
            ])->all();
            $d = $k = '0.00';
            foreach ($baris as $j) {
                if (bccomp($j['debit'], '0', 2) < 0 || bccomp($j['kredit'], '0', 2) < 0 || ((bccomp($j['debit'], '0', 2) > 0) === (bccomp($j['kredit'], '0', 2) > 0))) {
                    throw ValidationException::withMessages(['alasan' => 'Jurnal asli tidak valid.']);
                }
                $d = bcadd($d, $j['debit'], 2); $k = bcadd($k, $j['kredit'], 2);
            }
            if (count($baris) < 2 || bccomp($d, $k, 2) !== 0 || bccomp($d, $asal->total_nominal, 2) !== 0 || bccomp($d, '0', 2) <= 0) {
                throw ValidationException::withMessages(['alasan' => 'Jurnal asli tidak seimbang.']);
            }
            $balik = PembukuanTransaksi::create([
                'nomor_transaksi' => $this->generateNomor($tanggal),
                'jenis_transaksi' => $asal->jenis_transaksi,
                'sumber_pencatatan' => 'otomatis', 'sumber_modul' => 'pembatalan_transaksi',
                'sumber_id' => $asal->id, 'sumber_kunci' => 'pembatalan-transaksi:'.$asal->id,
                'tanggal_transaksi' => $tanggal, 'nama_pihak' => $asal->nama_pihak,
                'uraian' => 'Pembalik '.$asal->nomor_transaksi,
                'nomor_referensi' => $asal->nomor_transaksi, 'total_nominal' => $d,
                'keterangan' => $alasan, 'status' => 'aktif', 'transaksi_asal_id' => $asal->id,
                'user_id' => $pengguna->id,
            ]);
            $balik->jurnal()->createMany($baris);
            $asal->update(['status' => 'dibalik']);
            foreach ([[$asal, 'batal', $sebelum, ['transaksi' => $asal->getAttributes(), 'pembalik_id' => $balik->id]], [$balik, 'pembalik', null, ['transaksi' => $balik->getAttributes(), 'jurnal' => $baris]]] as [$trx, $aktivitas, $awal, $akhir]) {
                PembukuanTransaksiRiwayat::create([
                    'transaksi_id' => $trx->id, 'jenis_aktivitas' => $aktivitas,
                    'data_sebelum' => $awal, 'data_sesudah' => $akhir, 'alasan' => $alasan,
                    'user_id' => $pengguna->id, 'nama_pengguna' => $pengguna->name, 'created_at' => now(),
                ]);
            }
            return $balik;
        }, 5);
    }

    private function verifikasiRequest(
        PembukuanTransaksi $transaksi,
        string $requestHash,
        User $pengguna
    ): PembukuanTransaksi {

        if (
            (int) $transaksi->user_id !== (int) $pengguna->id
            || !hash_equals(
                (string) $transaksi->request_hash,
                $requestHash
            )
        ) {
            throw ValidationException::withMessages([
                'request_id' =>
                    'Identitas permintaan sudah digunakan '
                    . 'untuk transaksi yang berbeda.',
            ]);
        }

        return $transaksi->load('jurnal.akun');
    }

    private function generateNomor(
        string $tanggal
    ): string {

        if (DB::transactionLevel() < 1) {
            throw new \LogicException(
                'Penomoran wajib dilakukan dalam transaksi database.'
            );
        }

        $tanggal = Carbon::createFromFormat(
            'Y-m-d',
            $tanggal
        );

        $tahun = (int) $tanggal->year;
        $bulan = (int) $tanggal->month;

        $romawi = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        DB::table('nomor_urut_transaksi')
            ->insertOrIgnore([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'nomor_terakhir' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        $nomorUrut = DB::table('nomor_urut_transaksi')
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->lockForUpdate()
            ->first();

        $nomorBerikutnya =
            (int) $nomorUrut->nomor_terakhir + 1;

        DB::table('nomor_urut_transaksi')
            ->where('id', $nomorUrut->id)
            ->update([
                'nomor_terakhir' => $nomorBerikutnya,
                'updated_at' => now(),
            ]);

        return sprintf(
            '%03d/TRX/%s/%04d',
            $nomorBerikutnya,
            $romawi[$bulan],
            $tahun
        );
    }

    private function teks($nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }

        $nilai = trim((string) $nilai);

        return $nilai === '' ? null : $nilai;
    }
}