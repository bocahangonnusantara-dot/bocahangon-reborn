<?php

namespace App\Http\Controllers;

use App\Models\PembukuanAkun;
use App\Models\PembukuanPiutang;
use App\Models\PembukuanPiutangPenerimaan;
use App\Models\PembukuanPiutangRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

class PembukuanDataPiutangController extends Controller
{
    /* =========================================
       DASHBOARD DATA PIUTANG
    ========================================= */

    public function index(Request $request)
    {
        abort_unless(auth()->check(), 403);


        /* =========================================
           VALIDASI FILTER
        ========================================= */

        $request->validate([
            'pencarian' => [
                'nullable',
                'string',
                'max:150',
            ],

            'akun_id' => [
                'nullable',
                'integer',
                'exists:pembukuan_akun,id',
            ],

            'status' => [
                'nullable',
                'in:belum_dibayar,dibayar_sebagian,lunas',
            ],

            'jatuh_tempo' => [
                'nullable',
                'in:lewat,belum_lewat,tanpa_jatuh_tempo',
            ],
        ]);


        $pencarian = trim(
            (string) $request->input('pencarian', '')
        );

        $akunId = $request->input('akun_id');

        $status = $request->input('status');

        $jatuhTempo = $request->input('jatuh_tempo');

        $hariIni = now()->toDateString();


        /* =========================================
           AGREGASI PENERIMAAN PIUTANG
        ========================================= */

        $queryPenerimaan = PembukuanPiutangPenerimaan::query()
            ->select('piutang_id')
            ->selectRaw(
                'SUM(nominal_penerimaan) AS total_penerimaan'
            )
            ->groupBy('piutang_id');


        /* =========================================
           QUERY DASAR DATA PIUTANG
        ========================================= */

        $queryDasar = PembukuanPiutang::query()

            ->leftJoinSub(
                $queryPenerimaan,
                'penerimaan_piutang',
                function ($join) {
                    $join->on(
                        'pembukuan_piutang.id',
                        '=',
                        'penerimaan_piutang.piutang_id'
                    );
                }
            );


        $rumusPenerimaan =
            'COALESCE(penerimaan_piutang.total_penerimaan, 0)';

        $rumusSisaPiutang =
            "pembukuan_piutang.nominal_piutang - {$rumusPenerimaan}";


        /* =========================================
           STATISTIK DATA PIUTANG
        ========================================= */

        $ringkasan = (clone $queryDasar)

            ->selectRaw(
                'COALESCE(SUM(pembukuan_piutang.nominal_piutang), 0)
                AS total_piutang'
            )

            ->selectRaw(
                "COALESCE(SUM({$rumusPenerimaan}), 0)
                AS total_penerimaan"
            )

            ->selectRaw(
                "COALESCE(SUM({$rumusSisaPiutang}), 0)
                AS sisa_piutang"
            )

            ->selectRaw(
                "COALESCE(SUM(
                    CASE
                        WHEN pembukuan_piutang.tanggal_jatuh_tempo < ?
                        AND ({$rumusSisaPiutang}) > 0
                        THEN ({$rumusSisaPiutang})
                        ELSE 0
                    END
                ), 0) AS piutang_jatuh_tempo",
                [$hariIni]
            )

            ->first();


        $statistik = [
            'total_piutang' => $ringkasan->total_piutang,
            'total_penerimaan' => $ringkasan->total_penerimaan,
            'sisa_piutang' => $ringkasan->sisa_piutang,
            'piutang_jatuh_tempo' => $ringkasan->piutang_jatuh_tempo,
        ];
        /* =========================================
           PERSENTASE PELUNASAN PIUTANG
        ========================================= */

        $statistik['persentase_pelunasan'] =
            $statistik['total_piutang'] > 0

                ? round(
                    (
                        $statistik['total_penerimaan']
                        / $statistik['total_piutang']
                    ) * 100,
                    2
                )

                : 0;


        /* =========================================
           JUMLAH PIUTANG LEWAT JATUH TEMPO
        ========================================= */

        $statistik['jumlah_lewat_jatuh_tempo'] =
            (clone $queryDasar)

                ->where(
                    'pembukuan_piutang.tanggal_jatuh_tempo',
                    '<',
                    $hariIni
                )

                ->whereRaw(
                    "({$rumusSisaPiutang}) > 0"
                )

                ->count('pembukuan_piutang.id');


        /* =========================================
           PIUTANG JATUH TEMPO 7 HARI
        ========================================= */

        $batasJatuhTempo = now()
            ->addDays(6)
            ->toDateString();


        $ringkasanJatuhTempo = (clone $queryDasar)

            ->whereBetween(
                'pembukuan_piutang.tanggal_jatuh_tempo',
                [
                    $hariIni,
                    $batasJatuhTempo,
                ]
            )

            ->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            )

            ->selectRaw(
                "COALESCE(
                    SUM({$rumusSisaPiutang}),
                    0
                ) AS total"
            )

            ->selectRaw(
                'COUNT(pembukuan_piutang.id) AS jumlah'
            )

            ->first();


        $statistik['jatuh_tempo_7_hari'] =
            $ringkasanJatuhTempo->total;

        $statistik['jumlah_jatuh_tempo_7_hari'] =
            $ringkasanJatuhTempo->jumlah;


        /* =========================================
           KOMPOSISI SISA PIUTANG BERDASARKAN AKUN
        ========================================= */

        $komposisiPiutang = (clone $queryDasar)

            ->join(
                'pembukuan_akun as akun',
                'pembukuan_piutang.akun_id',
                '=',
                'akun.id'
            )

            ->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            )

            ->select([
                'akun.id as akun_id',
                'akun.kode_akun',
                'akun.nama_akun',
            ])

            ->selectRaw(
                "SUM({$rumusSisaPiutang}) AS sisa_piutang"
            )

            ->selectRaw(
                'COUNT(pembukuan_piutang.id) AS jumlah_piutang'
            )

            ->groupBy(
                'akun.id',
                'akun.kode_akun',
                'akun.nama_akun'
            )

            ->orderByDesc('sisa_piutang')

            ->orderBy('akun.kode_akun')

            ->get();


        foreach ($komposisiPiutang as $komposisi) {

            $komposisi->persentase =
                $statistik['sisa_piutang'] > 0

                    ? round(
                        (
                            $komposisi->sisa_piutang
                            / $statistik['sisa_piutang']
                        ) * 100,
                        2
                    )

                    : 0;
        }

        /* =========================================
           REFERENSI MASTER AKUN PIUTANG
        ========================================= */

        $daftarAkun = PembukuanAkun::query()

            ->where('kelompok_akun', 'aset')

            ->where('jenis_akun', 'piutang')

            ->where('saldo_normal', 'debit')

            ->where('is_posting', true)

            ->orderBy('kode_akun')

            ->get([
                'id',
                'kode_akun',
                'nama_akun',
                'is_active',
            ]);


        /* =========================================
           QUERY DAFTAR DATA PIUTANG
        ========================================= */

        $query = (clone $queryDasar)

            ->select('pembukuan_piutang.*')

            ->selectRaw(
                "{$rumusPenerimaan} AS total_penerimaan"
            )

            ->selectRaw(
                "({$rumusSisaPiutang}) AS sisa_piutang"
            )

            ->selectRaw(
                "CASE
                    WHEN ({$rumusSisaPiutang}) <= 0
                        THEN 'lunas'

                    WHEN {$rumusPenerimaan} > 0
                        THEN 'dibayar_sebagian'

                    ELSE 'belum_dibayar'
                END AS status_pelunasan"
            )

            ->selectRaw(
                "CASE
                    WHEN pembukuan_piutang.tanggal_jatuh_tempo < ?
                    AND ({$rumusSisaPiutang}) > 0
                    THEN 1
                    ELSE 0
                END AS is_jatuh_tempo",
                [$hariIni]
            )

            ->with([
                'akun:id,kode_akun,nama_akun',
            ]);


        /* =========================================
           FILTER PENCARIAN
        ========================================= */

        if ($pencarian !== '') {

            $query->where(function ($subQuery) use ($pencarian) {

                $subQuery

                    ->where(
                        'pembukuan_piutang.nomor_piutang',
                        'like',
                        "%{$pencarian}%"
                    )

                    ->orWhere(
                        'pembukuan_piutang.nama_debitur',
                        'like',
                        "%{$pencarian}%"
                    )

                    ->orWhere(
                        'pembukuan_piutang.uraian',
                        'like',
                        "%{$pencarian}%"
                    )

                    ->orWhere(
                        'pembukuan_piutang.nomor_referensi',
                        'like',
                        "%{$pencarian}%"
                    );

            });
        }


        /* =========================================
           FILTER AKUN PIUTANG
        ========================================= */

        if ($akunId) {

            $query->where(
                'pembukuan_piutang.akun_id',
                $akunId
            );
        }


        /* =========================================
           FILTER STATUS PELUNASAN
        ========================================= */

        if ($status === 'belum_dibayar') {

            $query->whereRaw(
                "{$rumusPenerimaan} = 0"
            );

            $query->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            );
        }


        if ($status === 'dibayar_sebagian') {

            $query->whereRaw(
                "{$rumusPenerimaan} > 0"
            );

            $query->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            );
        }


        if ($status === 'lunas') {

            $query->whereRaw(
                "({$rumusSisaPiutang}) <= 0"
            );
        }


        /* =========================================
           FILTER JATUH TEMPO
        ========================================= */

        if ($jatuhTempo === 'lewat') {

            $query->where(
                'pembukuan_piutang.tanggal_jatuh_tempo',
                '<',
                $hariIni
            );

            $query->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            );
        }


        if ($jatuhTempo === 'belum_lewat') {

            $query->where(
                'pembukuan_piutang.tanggal_jatuh_tempo',
                '>=',
                $hariIni
            );

            $query->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            );
        }


        if ($jatuhTempo === 'tanpa_jatuh_tempo') {

            $query->whereNull(
                'pembukuan_piutang.tanggal_jatuh_tempo'
            );

            $query->whereRaw(
                "({$rumusSisaPiutang}) > 0"
            );
        }


        /* =========================================
           PAGINATION
        ========================================= */

        $daftarPiutang = $query

            ->orderByDesc(
                'pembukuan_piutang.tanggal_piutang'
            )

            ->orderByDesc(
                'pembukuan_piutang.id'
            )

            ->paginate(15)

            ->withQueryString();


        /* =========================================
           TAMPILKAN DASHBOARD
        ========================================= */

        // Tagihan administratif: tidak masuk saldo piutang jurnal.
        $queryTagihanInvoice = \App\Models\Invoice::query()
            ->where('sisa_tagihan', '>', 0);
        $totalTagihanInvoice = (clone $queryTagihanInvoice)->sum('sisa_tagihan');
        $tagihanInvoice = $queryTagihanInvoice
            ->orderByDesc('tanggal_invoice')->orderByDesc('id')
            ->paginate(15, ['*'], 'halaman_invoice')->withQueryString();

                return view(
            'pembukuan.data.piutang.index',
            compact(
                'statistik',
                'komposisiPiutang',
                'daftarAkun',
                'daftarPiutang',
                'tagihanInvoice',
                'totalTagihanInvoice',
                'pencarian',
                'akunId',
                'status',
                'jatuhTempo'
            )
        );
    }
        /* =========================================
       FORM TAMBAH DATA PIUTANG
    ========================================= */

    public function create()
    {
        abort_unless(auth()->check(), 403);

        $daftarAkun = PembukuanAkun::query()

            ->where('kelompok_akun', 'aset')

            ->where('jenis_akun', 'piutang')

            ->where('saldo_normal', 'debit')

            ->where('is_posting', true)

            ->where('is_active', true)

            ->orderBy('kode_akun')

            ->get([
                'id',
                'kode_akun',
                'nama_akun',
            ]);

        return view(
            'pembukuan.data.piutang.create',
            compact('daftarAkun') + ['employees' => \App\Models\Employee::where('tenant_id', app(\App\Services\Tenancy\EmployeeTenant::class)->resolve())->where('status', 'Aktif')->orderBy('nama')->get(['id','nama','jabatan'])]
        );
    }
        /* =========================================
       SIMPAN DATA PIUTANG
    ========================================= */

    public function store(Request $request)
    {
        abort_unless(auth()->check(), 403);

        $pengguna = $request->user();


        /* =========================================
           01. NORMALISASI INPUT
        ========================================= */

        foreach ([
            'nama_debitur',
            'kontak_debitur',
            'alamat_debitur',
            'uraian',
            'nomor_referensi',
            'keterangan',
        ] as $field) {

            $nilai = $request->input($field);

            if (is_string($nilai)) {

                $nilai = trim($nilai);

                $request->merge([
                    $field => $nilai === ''
                        ? null
                        : $nilai,
                ]);
            }
        }


        /* =========================================
           02. VALIDASI DATA PIUTANG
        ========================================= */

        $data = $request->validate([
            'akun_lawan_id' => 'required|integer|min:1',
            'employee_id' => 'nullable|integer|min:1',
            'request_id' => [
            'required',
            'uuid',
        ],

            'akun_id' => [
    'required',
    'integer',
    'min:1',
],
            'tanggal_piutang' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:1900-01-01',
                'before_or_equal:9999-12-31',
            ],

            'nama_debitur' => [
                'required',
                'string',
                'max:255',
            ],

            'kontak_debitur' => [
                'nullable',
                'string',
                'max:100',
            ],

            'alamat_debitur' => [
                'nullable',
                'string',
                'max:5000',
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

            'tanggal_jatuh_tempo' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_piutang',
                'before_or_equal:9999-12-31',
            ],

            'nominal_piutang' => [
                'required',
                'regex:/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/',
                'numeric',
                'min:0.01',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ], [

            'request_id.required' =>
    'Identitas permintaan penyimpanan wajib tersedia.',

'request_id.uuid' =>
    'Identitas permintaan penyimpanan tidak valid.',

'akun_id.required' =>
    'Akun piutang wajib dipilih.',

            'akun_id.exists' =>
                'Akun piutang tidak tersedia atau sudah tidak aktif.',

            'tanggal_piutang.required' =>
                'Tanggal piutang wajib diisi.',

            'tanggal_piutang.date_format' =>
                'Format tanggal piutang tidak valid.',

            'nama_debitur.required' =>
                'Nama debitur wajib diisi.',

            'nama_debitur.max' =>
                'Nama debitur maksimal 255 karakter.',

            'uraian.required' =>
                'Uraian piutang wajib diisi.',

            'tanggal_jatuh_tempo.after_or_equal' =>
                'Tanggal jatuh tempo tidak boleh mendahului tanggal piutang.',

            'tanggal_jatuh_tempo.date_format' =>
                'Format tanggal jatuh tempo tidak valid.',

            'nominal_piutang.required' =>
                'Nominal piutang wajib diisi.',

            'nominal_piutang.regex' =>
                'Format atau batas nominal piutang tidak valid.',

            'nominal_piutang.numeric' =>
                'Nominal piutang harus berupa angka.',

            'nominal_piutang.min' =>
                'Nominal piutang harus lebih besar dari nol.',

        ]);


      /* =========================================
           02A. IDENTITAS PERMINTAAN PENYIMPANAN
        ========================================= */

        $data['request_id'] =
            strtolower($data['request_id']);


        // Normalisasi nominal tanpa konversi float.

        $bagianNominal = explode(
            '.',
            (string) $data['nominal_piutang'],
            2
        );

        $nominalUtuh =
            ltrim($bagianNominal[0], '0');

        $nominalUtuh =
            $nominalUtuh === '' ? '0' : $nominalUtuh;

        $nominalDesimal = str_pad(
            $bagianNominal[1] ?? '',
            2,
            '0'
        );

        $data['nominal_piutang'] =
            $nominalUtuh . '.' . $nominalDesimal;


        /* =========================================
           02B. SNAPSHOT PERMINTAAN AWAL
        ========================================= */

        $snapshotPermintaan = [

            'user_id' => (int) $pengguna->id,

            'akun_id' => (int) $data['akun_id'],
            'akun_lawan_id' => (int) $data['akun_lawan_id'],

            'tanggal_piutang' =>
                $data['tanggal_piutang'],

            'nama_debitur' =>
                $data['nama_debitur'],

            'kontak_debitur' =>
                $data['kontak_debitur'] ?? null,

            'alamat_debitur' =>
                $data['alamat_debitur'] ?? null,

            'uraian' =>
                $data['uraian'],

            'nomor_referensi' =>
                $data['nomor_referensi'] ?? null,

            'tanggal_jatuh_tempo' =>
                $data['tanggal_jatuh_tempo'] ?? null,

            'nominal_piutang' =>
                $data['nominal_piutang'],

            'keterangan' =>
                $data['keterangan'] ?? null,

        ];


        if (!empty($data['employee_id'])) {
            $snapshotPermintaan['employee_id'] = (int) $data['employee_id'];
        }

        $requestHash = hash(
            'sha256',
            json_encode(
                $snapshotPermintaan,
                JSON_UNESCAPED_UNICODE |
                JSON_THROW_ON_ERROR
            )
        );


        $pengirimanUlang = false;


        /* =========================================
           03. TRANSAKSI DATABASE
        ========================================= */

                try {

            $piutang = DB::transaction(

                function () use (
                    $data,
                    $pengguna,
                    $requestHash,
                    &$pengirimanUlang
                ) {
                    PembukuanAkun::query()->orderBy('id')->lockForUpdate()->firstOrFail();

                    $pengirimanUlang = false;


                    /* =====================================
                       03A. CEK PERMINTAAN SEBELUMNYA
                    ===================================== */

                    $piutangExisting =
                        PembukuanPiutang::query()

                            ->where(
                                'request_id',
                                $data['request_id']
                            )

                            ->first();


                    if ($piutangExisting) {

                        $pengirimanUlang = true;

                        return $this->verifikasiRequestPiutang(
                            $piutangExisting,
                            $requestHash,
                            (int) $pengguna->id
                        );

                    }


                /* =====================================
                   04. KUNCI DAN VALIDASI ULANG AKUN
                ===================================== */

                $akun = PembukuanAkun::query()

                    ->where('id', $data['akun_id'])

                    ->where('kelompok_akun', 'aset')

                    ->where('jenis_akun', 'piutang')

                    ->where('saldo_normal', 'debit')

                    ->where('is_posting', true)

                    ->where('is_active', true)

                    ->lockForUpdate()

                    ->first();


                if (!$akun) {

                    throw ValidationException::withMessages([
                        'akun_id' =>
                            'Akun piutang sudah tidak tersedia atau tidak aktif.',
                    ]);
                }


                /* =====================================
                   05. GENERATE NOMOR PIUTANG
                ===================================== */

                $employee = null;
                if ((string) $akun->kode_akun === '1850') {
                    $employee = \App\Models\Employee::where('tenant_id', app(\App\Services\Tenancy\EmployeeTenant::class)->resolve())->where('status', 'Aktif')->lockForUpdate()->find($data['employee_id'] ?? 0);
                    if (!$employee) {
                        throw ValidationException::withMessages(['employee_id' => 'Pilih karyawan aktif untuk kasbon.']);
                    }
                    if ($data['tanggal_piutang'] > now()->toDateString()) {
                        throw ValidationException::withMessages(['tanggal_piutang' => 'Tanggal pemberian kasbon tidak boleh di masa depan.']);
                    }
                    $data['nama_debitur'] = $employee->nama;
                } elseif (!empty($data['employee_id'])) {
                    throw ValidationException::withMessages(['employee_id' => 'Karyawan hanya dapat dipilih untuk akun 1850.']);
                }

                $nomorPiutang = $this->generateNomorPiutang(
                    $data['tanggal_piutang']
                );


                /* =====================================
                   06. SIMPAN DATA PIUTANG
                ===================================== */

                                $piutang = PembukuanPiutang::create([

                    'nomor_piutang' => $nomorPiutang,

                    'request_id' => $data['request_id'],

                    'request_hash' => $requestHash,

                    'sumber_pencatatan' => 'manual',

                    'sumber_modul' => null,

                    'sumber_id' => null,

                    'sumber_kunci' => null,

                    'akun_id' => $akun->id,
                    'employee_id' => $employee?->id,

                    'tanggal_piutang' =>
                        $data['tanggal_piutang'],

                    'nama_debitur' =>
                        $data['nama_debitur'],

                    'kontak_debitur' =>
                        $data['kontak_debitur'] ?? null,

                    'alamat_debitur' =>
                        $data['alamat_debitur'] ?? null,

                    'uraian' =>
                        $data['uraian'],

                    'nomor_referensi' =>
                        $data['nomor_referensi'] ?? null,

                    'tanggal_jatuh_tempo' =>
                        $data['tanggal_jatuh_tempo'] ?? null,

                    'nominal_piutang' =>
                        $data['nominal_piutang'],

                    'keterangan' =>
                        $data['keterangan'] ?? null,

                    'user_id' =>
                        $pengguna->id,

                ]);

                $piutang->refresh();


                /* =====================================
                   07. SIMPAN RIWAYAT AKTIVITAS
                ===================================== */

                PembukuanPiutangRiwayat::create([

                    'piutang_id' => $piutang->id,

                    'jenis_aktivitas' => 'buat',

                    'data_sebelum' => null,

                    'data_sesudah' =>
                        $piutang->getAttributes(),

                    'alasan' => null,

                    'user_id' =>
                        $pengguna->id,

                    'nama_pengguna' =>
                        $pengguna->name,

                    'created_at' => now(),

                ]);

                               $this->catatJurnalPiutang($piutang, null, (int) $data['akun_lawan_id'], $pengguna);
                return $piutang;

            },
            5
        );

        } catch (UniqueConstraintViolationException $exception) {

            $piutangExisting = PembukuanPiutang::query()

                ->where(
                    'request_id',
                    $data['request_id']
                )

                ->first();


            if (!$piutangExisting) {

                throw $exception;

            }


            $piutang = $this->verifikasiRequestPiutang(
                $piutangExisting,
                $requestHash,
                (int) $pengguna->id
            );


            $pengirimanUlang = true;

        }


                /* =========================================
           08. REDIRECT DASHBOARD
        ========================================= */

        return redirect()

            ->route('pembukuan.data.piutang')

            ->with(
                'success',

                $pengirimanUlang

                    ? 'Data piutang ' .
                        $piutang->nomor_piutang .
                        ' sudah tersimpan sebelumnya. Tidak ada pencatatan ganda.'

                    : 'Data piutang ' .
                        $piutang->nomor_piutang .
                        ' berhasil disimpan.'
            );
    }
        /* =========================================
       VERIFIKASI REQUEST PIUTANG
    ========================================= */

        /* =========================================
       DETAIL DATA PIUTANG
    ========================================= */

    public function show($piutangId)
    {
        abort_unless(auth()->check(), 403);

        $hariIni = now()->toDateString();

        $rumusPenerimaan = '
            COALESCE(
                (
                    SELECT SUM(nominal_penerimaan)
                    FROM pembukuan_piutang_penerimaan
                    WHERE pembukuan_piutang_penerimaan.piutang_id
                        = pembukuan_piutang.id
                ),
                0
            )
        ';

        $rumusSisaPiutang = "
            pembukuan_piutang.nominal_piutang
            - ({$rumusPenerimaan})
        ";

        $piutang = PembukuanPiutang::query()

            ->with([
                'akun',
                'pengguna',
                'penerimaan',
                'riwayat',
            ])

            ->select('pembukuan_piutang.*')

            ->selectRaw("
                {$rumusPenerimaan}
                AS total_penerimaan
            ")

            ->selectRaw("
                {$rumusSisaPiutang}
                AS sisa_piutang
            ")

            ->selectRaw("
                CASE

                    WHEN ({$rumusSisaPiutang}) <= 0
                        THEN 'lunas'

                    WHEN ({$rumusPenerimaan}) > 0
                        THEN 'dibayar_sebagian'

                    ELSE 'belum_dibayar'

                END AS status_pelunasan
            ")

            ->selectRaw("
                CASE

                    WHEN tanggal_jatuh_tempo IS NOT NULL

                        AND tanggal_jatuh_tempo < ?

                        AND ({$rumusSisaPiutang}) > 0

                    THEN 1

                    ELSE 0

                END AS is_jatuh_tempo
            ", [$hariIni])

            ->findOrFail($piutangId);


        /* =====================================
           PERSENTASE PELUNASAN
        ===================================== */

        $persentasePelunasan = 0;

        if ((float) $piutang->nominal_piutang > 0) {

            $persentasePelunasan = round(

                (
                    (float) $piutang->total_penerimaan
                    /
                    (float) $piutang->nominal_piutang
                ) * 100,

                2

            );

        }

        $persentasePelunasan = max(
            0,
            min(100, $persentasePelunasan)
        );


        /* =====================================
           TAMPILKAN HALAMAN DETAIL
        ===================================== */

        return view(

            'pembukuan.data.piutang.show',

            compact(
                'piutang',
                'persentasePelunasan'
            )

        );
    }
        /* =========================================
       GENERATE NOMOR PIUTANG
    ========================================= */
        /* =========================================
       FORM EDIT DATA PIUTANG
    ========================================= */

    public function edit($piutangId)
    {
        abort_unless(auth()->check(), 403);

        $piutang = PembukuanPiutang::query()

            ->with([
                'akun',
                'pengguna',
            ])

            ->withSum(
                'penerimaan as total_penerimaan',
                'nominal_penerimaan'
            )

            ->findOrFail($piutangId);


        /* =====================================
           VALIDASI SUMBER PENCATATAN
        ===================================== */

        abort_unless(

            $piutang->sumber_pencatatan === 'manual',

            403,

            'Data piutang otomatis harus diubah melalui modul sumbernya.'

        );


        /* =====================================
           PEMERIKSAAN PENERIMAAN
        ===================================== */

        $sudahAdaPenerimaan = $piutang
            ->penerimaan()
            ->exists();


        /* =====================================
           DAFTAR AKUN PIUTANG
        ===================================== */

        $daftarAkun = PembukuanAkun::query()

            ->where('kelompok_akun', 'aset')

            ->where('jenis_akun', 'piutang')

            ->where('saldo_normal', 'debit')

            ->where('is_posting', true)

            ->where(function ($query) use ($piutang) {

                $query

                    ->where('is_active', true)

                    ->orWhere('id', $piutang->akun_id);

            })

            ->orderBy('kode_akun')

            ->get([
                'id',
                'kode_akun',
                'nama_akun',
                'is_active',
            ]);


        /* =====================================
           VERSI DATA PIUTANG
        ===================================== */

        $versiData = $this->generateVersiDataPiutang(
            $piutang
        );


        /* =====================================
           TAMPILKAN FORM EDIT
        ===================================== */

        return view(

            'pembukuan.data.piutang.edit',

            compact(
                'piutang',
                'daftarAkun',
                'sudahAdaPenerimaan',
                'versiData'
            )

        );
    }


    /* =========================================
       UPDATE DATA PIUTANG
    ========================================= */

    public function update(Request $request, $piutangId)
    {
        abort_unless(auth()->check(), 403);

        $pengguna = $request->user();


        /* =========================================
           01. NORMALISASI INPUT
        ========================================= */

        foreach ([
            'nama_debitur',
            'kontak_debitur',
            'alamat_debitur',
            'uraian',
            'nomor_referensi',
            'keterangan',
            'alasan',
        ] as $field) {

            $nilai = $request->input($field);

            if (is_string($nilai)) {

                $nilai = trim($nilai);

                $request->merge([
                    $field => $nilai === ''
                        ? null
                        : $nilai,
                ]);

            }

        }


        /* =========================================
           02. VALIDASI INPUT
        ========================================= */

        $data = $request->validate([

            'versi_data' => [
                'required',
                'string',
                'regex:/\A[a-f0-9]{64}\z/',
            ],

            'akun_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'nama_debitur' => [
                'required',
                'string',
                'max:255',
            ],

            'kontak_debitur' => [
                'nullable',
                'string',
                'max:100',
            ],

            'alamat_debitur' => [
                'nullable',
                'string',
                'max:5000',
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

            'tanggal_jatuh_tempo' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:9999-12-31',
            ],

            'nominal_piutang' => [
                'required',
                'regex:/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/',
                'numeric',
                'min:0.01',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'alasan' => [
                'required',
                'string',
                'max:5000',
            ],

            'nomor_piutang' => [
                'prohibited',
            ],

            'tanggal_piutang' => [
                'prohibited',
            ],

        ], [

            'versi_data.required' =>
                'Versi data piutang wajib tersedia.',

            'versi_data.regex' =>
                'Versi data piutang tidak valid.',

            'akun_id.required' =>
                'Akun piutang wajib dipilih.',

            'nama_debitur.required' =>
                'Nama debitur wajib diisi.',

            'uraian.required' =>
                'Uraian piutang wajib diisi.',

            'tanggal_jatuh_tempo.date_format' =>
                'Format tanggal jatuh tempo tidak valid.',

            'nominal_piutang.required' =>
                'Nominal piutang wajib diisi.',

            'nominal_piutang.regex' =>
                'Format atau batas nominal piutang tidak valid.',

            'nominal_piutang.min' =>
                'Nominal piutang harus lebih besar dari nol.',

            'alasan.required' =>
                'Alasan perubahan wajib diisi.',

            'alasan.max' =>
                'Alasan perubahan maksimal 5000 karakter.',

            'nomor_piutang.prohibited' =>
                'Nomor piutang tidak dapat diubah.',

            'tanggal_piutang.prohibited' =>
                'Tanggal piutang tidak dapat diubah.',

        ]);


        /* =========================================
           03. NORMALISASI NOMINAL PIUTANG
        ========================================= */

        // Normalisasi tanpa konversi float.

        $bagianNominal = explode(
            '.',
            (string) $data['nominal_piutang'],
            2
        );

        $nominalUtuh = ltrim(
            $bagianNominal[0],
            '0'
        );

        $nominalUtuh =
            $nominalUtuh === ''
                ? '0'
                : $nominalUtuh;

        $nominalDesimal = str_pad(
            $bagianNominal[1] ?? '',
            2,
            '0'
        );

        $data['nominal_piutang'] =
            $nominalUtuh . '.' . $nominalDesimal;


        /* =========================================
           04. TRANSAKSI DATABASE
        ========================================= */

        $piutang = DB::transaction(

            function () use (
                $data,
                $piutangId,
                $pengguna
            ) {


                /* =====================================
                   04A. KUNCI DATA PIUTANG
                ===================================== */

                $piutang = PembukuanPiutang::query()

                    ->lockForUpdate()

                    ->findOrFail($piutangId);


                /* =====================================
                   04B. VALIDASI SUMBER PENCATATAN
                ===================================== */

                abort_unless(

                    $piutang->sumber_pencatatan === 'manual',

                    403,

                    'Data piutang otomatis harus diubah melalui modul sumbernya.'

                );


                /* =====================================
                   04C. VERIFIKASI VERSI DATA
                ===================================== */

                $versiDataSaatIni =
                    $this->generateVersiDataPiutang(
                        $piutang
                    );

                if (!hash_equals(
                    $versiDataSaatIni,
                    $data['versi_data']
                )) {

                    throw ValidationException::withMessages([

                        'versi_data' =>
                            'Data piutang telah berubah sejak formulir dibuka. Muat ulang halaman sebelum melakukan perubahan kembali.',

                    ]);

                }


                /* =====================================
                   04D. VALIDASI TANGGAL JATUH TEMPO
                ===================================== */

                $tanggalPiutang =
                    $piutang->tanggal_piutang->format('Y-m-d');

                $tanggalJatuhTempo =
                    $data['tanggal_jatuh_tempo'] ?? null;

                if (
                    $tanggalJatuhTempo !== null

                    && $tanggalJatuhTempo < $tanggalPiutang
                ) {

                    throw ValidationException::withMessages([

                        'tanggal_jatuh_tempo' =>
                            'Tanggal jatuh tempo tidak boleh mendahului tanggal piutang.',

                    ]);

                }


                /* =====================================
                   04E. PEMERIKSAAN PENERIMAAN
                ===================================== */

                $sudahAdaPenerimaan = $piutang

                    ->penerimaan()

                    ->exists();


                /* =====================================
                   04F. PENGUNCIAN DATA KEUANGAN
                ===================================== */

                if ($sudahAdaPenerimaan) {

                    $pesanValidasi = [];

                    if (
                        (int) $data['akun_id']
                        !== (int) $piutang->akun_id
                    ) {

                        $pesanValidasi['akun_id'] =
                            'Akun piutang tidak dapat diubah karena sudah terdapat penerimaan.';

                    }

                    if (
                        $data['nominal_piutang']
                        !== (string) $piutang->nominal_piutang
                    ) {

                        $pesanValidasi['nominal_piutang'] =
                            'Nominal piutang tidak dapat diubah karena sudah terdapat penerimaan.';

                    }

                    if (!empty($pesanValidasi)) {

                        throw ValidationException::withMessages(
                            $pesanValidasi
                        );

                    }

                }


                /* =====================================
                   04G. VALIDASI MASTER AKUN PIUTANG
                ===================================== */

                if ($this->jurnalAwalPiutang($piutang) && (
                    (int) $data['akun_id'] !== (int) $piutang->akun_id ||
                    bccomp((string) $data['nominal_piutang'], (string) $piutang->nominal_piutang, 2) !== 0
                )) {
                    throw ValidationException::withMessages(['nominal_piutang' => 'Akun dan nominal piutang berjurnal hanya dapat dikoreksi melalui mekanisme koreksi jurnal.']);
                }
                if ($piutang->employee_id && ((int) $data['akun_id'] !== (int) $piutang->akun_id || $data['nama_debitur'] !== $piutang->nama_debitur)) {
                    throw ValidationException::withMessages(['nama_debitur' => 'Identitas dan akun kasbon karyawan tidak dapat diubah.']);
                }
                if ((int) $data['akun_id'] !== (int) $piutang->akun_id && PembukuanAkun::whereKey($data['akun_id'])->where('kode_akun', '1850')->exists()) {
                    throw ValidationException::withMessages(['akun_id' => 'Kasbon baru harus dibuat dengan memilih karyawan.']);
                }
                $akunBerubah =
                    (int) $data['akun_id']
                    !== (int) $piutang->akun_id;

                if ($akunBerubah) {

                    $akun = PembukuanAkun::query()

                        ->where('id', $data['akun_id'])

                        ->where('kelompok_akun', 'aset')

                        ->where('jenis_akun', 'piutang')

                        ->where('saldo_normal', 'debit')

                        ->where('is_posting', true)

                        ->where('is_active', true)

                        ->lockForUpdate()

                        ->first();

                    if (!$akun) {

                        throw ValidationException::withMessages([

                            'akun_id' =>
                                'Akun piutang tidak tersedia atau sudah tidak aktif.',

                        ]);

                    }

                }


                /* =====================================
                   05. SNAPSHOT DATA SEBELUM PERUBAHAN
                ===================================== */

                $dataSebelum =
                    $piutang->getAttributes();


                /* =====================================
                   06. SIAPKAN DATA PERUBAHAN
                ===================================== */

                $piutang->fill([

                    'akun_id' =>
                        (int) $data['akun_id'],

                    'nama_debitur' =>
                        $data['nama_debitur'],

                    'kontak_debitur' =>
                        $data['kontak_debitur'] ?? null,

                    'alamat_debitur' =>
                        $data['alamat_debitur'] ?? null,

                    'uraian' =>
                        $data['uraian'],

                    'nomor_referensi' =>
                        $data['nomor_referensi'] ?? null,

                    'tanggal_jatuh_tempo' =>
                        $tanggalJatuhTempo,

                    'nominal_piutang' =>
                        $data['nominal_piutang'],

                    'keterangan' =>
                        $data['keterangan'] ?? null,

                ]);


                /* =====================================
                   07. PASTIKAN ADA PERUBAHAN DATA
                ===================================== */

                if (!$piutang->isDirty()) {

                    throw ValidationException::withMessages([

                        'alasan' =>
                            'Tidak terdapat perubahan pada Data Piutang.',

                    ]);

                }


                /* =====================================
                   08. SIMPAN PERUBAHAN DATA PIUTANG
                ===================================== */

                $piutang->save();

                $piutang->refresh();


                /* =====================================
                   09. SNAPSHOT DATA SESUDAH PERUBAHAN
                ===================================== */

                $dataSesudah =
                    $piutang->getAttributes();


                /* =====================================
                   10. SIMPAN RIWAYAT PERUBAHAN
                ===================================== */

                PembukuanPiutangRiwayat::create([

                    'piutang_id' =>
                        $piutang->id,

                    'jenis_aktivitas' =>
                        'edit',

                    'data_sebelum' =>
                        $dataSebelum,

                    'data_sesudah' =>
                        $dataSesudah,

                    'alasan' =>
                        $data['alasan'],

                    'user_id' =>
                        $pengguna->id,

                    'nama_pengguna' =>
                        $pengguna->name,

                    'created_at' =>
                        now(),

                ]);


                return $piutang;

            },

            5

        );


        /* =========================================
           11. REDIRECT HALAMAN DETAIL PIUTANG
        ========================================= */

        return redirect()

            ->route(
                'pembukuan.data.piutang.show',
                ['piutangId' => $piutang->id]
            )

            ->with(

                'success',

                'Perubahan Data Piutang ' .
                $piutang->nomor_piutang .
                ' berhasil disimpan.'

            );

    }



    /* =========================================
       FORM CATAT PENERIMAAN PIUTANG
    ========================================= */

    public function createPenerimaan($piutangId)
    {
        abort_unless(auth()->check(), 403);


        /* =====================================
           01. AMBIL DATA PIUTANG
        ===================================== */

        $hasil = DB::transaction(function () use ($piutangId) {

            $piutang = PembukuanPiutang::query()

                ->lockForUpdate()

                ->findOrFail($piutangId);


            $piutang->load([
                'akun',
                'pengguna',
            ]);


            /* =================================
               HITUNG TOTAL PENERIMAAN
            ================================= */

            $totalPenerimaan = bcadd(

                (string) $piutang
                    ->penerimaan()
                    ->sum('nominal_penerimaan'),

                '0',

                2

            );


            /* =================================
               HITUNG SISA PIUTANG
            ================================= */

            $sisaPiutang = bcsub(

                (string) $piutang->nominal_piutang,

                $totalPenerimaan,

                2

            );


            /* =================================
               STATUS PELUNASAN
            ================================= */

            $piutang->total_penerimaan =
                $totalPenerimaan;

            $piutang->sisa_piutang =
                $sisaPiutang;

            $piutang->status_pelunasan =

                bccomp($sisaPiutang, '0', 2) <= 0

                    ? 'lunas'

                    : (
                        bccomp($totalPenerimaan, '0', 2) > 0

                            ? 'dibayar_sebagian'

                            : 'belum_dibayar'
                    );


            /* =================================
               GENERATE VERSI DATA
            ================================= */

            return [

                'piutang' => $piutang,

                'versiData' =>
                    $this->generateVersiDataPiutang(
                        $piutang
                    ),

            ];

        }, 5);


        $piutang = $hasil['piutang'];

        $versiData = $hasil['versiData'];


        /* =====================================
           02. VALIDASI SISA PIUTANG
        ===================================== */

        if (

            bccomp(
                (string) $piutang->sisa_piutang,
                '0',
                2
            ) <= 0

        ) {

            return redirect()

                ->route(

                    'pembukuan.data.piutang.show',

                    ['piutangId' => $piutang->id]

                )

                ->withErrors([

                    'penerimaan' =>
                        'Piutang ini sudah lunas dan tidak dapat menerima penerimaan baru.',

                ]);

        }


        /* =====================================
           03. IDENTITAS REQUEST PENERIMAAN
        ===================================== */

        $requestId = (string) Str::uuid();

        $tanggalPenerimaan = now()->toDateString();


        /* =====================================
           04. TAMPILKAN FORM PENERIMAAN
        ===================================== */

        return view(

            'pembukuan.data.piutang.penerimaan',

            compact(

                'piutang',

                'versiData',

                'requestId',

                'tanggalPenerimaan'

            )

        );

    }


    /* =========================================
       SIMPAN PENERIMAAN PIUTANG
    ========================================= */

    public function storePenerimaan(
        Request $request,
        $piutangId
    )
    {
        abort_unless(auth()->check(), 403);

        $pengguna = auth()->user();

        $userId = (int) $pengguna->id;


        /* =====================================
           01. VALIDASI INPUT
        ===================================== */

        $data = $request->validate([
            'akun_terima_id' => 'required|integer|min:1',

            'request_id' => [
                'required',
                'uuid',
            ],

            'versi_data' => [
                'required',
                'string',
                'regex:/^[a-f0-9]{64}$/',
            ],

            'tanggal_penerimaan' => [
                'required',
                'date_format:Y-m-d',
            ],

            'nominal_penerimaan' => [
                'required',
                'string',
                'regex:/^\d{1,16}(\.\d{1,2})?$/',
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

        ]);


        /* =====================================
           02. NORMALISASI DATA
        ===================================== */

        $requestId = strtolower(
            $data['request_id']
        );

        $nominalPenerimaan = bcadd(
            $data['nominal_penerimaan'],
            '0',
            2
        );

        $nomorReferensi = trim(
            (string) ($data['nomor_referensi'] ?? '')
        );

        $keterangan = trim(
            (string) ($data['keterangan'] ?? '')
        );

        $nomorReferensi =
            $nomorReferensi === ''
                ? null
                : $nomorReferensi;

        $keterangan =
            $keterangan === ''
                ? null
                : $keterangan;


        if (
            bccomp($nominalPenerimaan, '0', 2) <= 0
        ) {

            throw ValidationException::withMessages([

                'nominal_penerimaan' =>
                    'Nominal penerimaan harus lebih besar dari nol.',

            ]);

        }


        /* =====================================
           03. GENERATE REQUEST HASH
        ===================================== */

        $requestHash = hash(

            'sha256',

            json_encode([

                'piutang_id' => (int) $piutangId,
                'akun_terima_id' => (int) $data['akun_terima_id'],

                'user_id' => $userId,

                'tanggal_penerimaan' =>
                    $data['tanggal_penerimaan'],

                'nominal_penerimaan' =>
                    $nominalPenerimaan,

                'nomor_referensi' =>
                    $nomorReferensi,

                'keterangan' =>
                    $keterangan,

            ], JSON_THROW_ON_ERROR)

        );


        /* =====================================
           04. TRANSAKSI DATABASE
        ===================================== */

        try {

            $hasil = DB::transaction(function () use (

                $piutangId,
                $data,
                $requestId,
                $requestHash,
                $nominalPenerimaan,
                $nomorReferensi,
                $keterangan,
                $pengguna,
                $userId

            ) {
                PembukuanAkun::query()->orderBy('id')->lockForUpdate()->firstOrFail();


                /* =============================
                   KUNCI DATA INDUK PIUTANG
                ============================= */

                $piutang = PembukuanPiutang::query()

                    ->lockForUpdate()

                    ->findOrFail($piutangId);


                /* =============================
                   CEGAH PENERIMAAN GANDA
                ============================= */

                $penerimaanLama =
                    PembukuanPiutangPenerimaan::query()

                        ->where(
                            'request_id',
                            $requestId
                        )

                        ->first();


                if ($penerimaanLama) {

                    $this->verifikasiRequestPenerimaanPiutang(

                        $penerimaanLama,

                        (int) $piutangId,

                        $requestHash,

                        $userId

                    );

                    return 'sudah_tercatat';

                }


                /* =============================
                   VALIDASI VERSI DATA
                ============================= */

                if (!$this->jurnalAwalPiutang($piutang)) {
                    throw ValidationException::withMessages(['akun_terima_id' => 'Piutang lama belum direkonsiliasi dengan jurnal pusat.']);
                }

                $versiDataAktual =
                    $this->generateVersiDataPiutang(
                        $piutang
                    );


                if (
                    !hash_equals(
                        $versiDataAktual,
                        $data['versi_data']
                    )
                ) {

                    throw ValidationException::withMessages([

                        'versi_data' =>
                            'Data piutang telah berubah. Muat ulang formulir sebelum mencatat penerimaan.',

                    ]);

                }


                /* =============================
                   VALIDASI TANGGAL PENERIMAAN
                ============================= */

                $tanggalPiutang =
                    $piutang->tanggal_piutang
                        ->format('Y-m-d');


                if (
                    $data['tanggal_penerimaan']
                        < $tanggalPiutang
                ) {

                    throw ValidationException::withMessages([

                        'tanggal_penerimaan' =>
                            'Tanggal penerimaan tidak boleh sebelum tanggal piutang.',

                    ]);

                }


                if (
                    $data['tanggal_penerimaan']
                        > now()->toDateString()
                ) {

                    throw ValidationException::withMessages([

                        'tanggal_penerimaan' =>
                            'Tanggal penerimaan tidak boleh melebihi tanggal hari ini.',

                    ]);

                }


                /* =============================
                   HITUNG SISA PIUTANG
                ============================= */

                $nominalPiutang = bcadd(

                    (string) $piutang->nominal_piutang,

                    '0',

                    2

                );


                $totalPenerimaanSebelum = bcadd(

                    (string) $piutang

                        ->penerimaan()

                        ->sum('nominal_penerimaan'),

                    '0',

                    2

                );


                $sisaPiutangSebelum = bcsub(

                    $nominalPiutang,

                    $totalPenerimaanSebelum,

                    2

                );


                /* =============================
                   VALIDASI SISA PIUTANG
                ============================= */

                if (
                    bccomp(
                        $sisaPiutangSebelum,
                        '0',
                        2
                    ) <= 0
                ) {

                    throw ValidationException::withMessages([

                        'nominal_penerimaan' =>
                            'Piutang ini sudah lunas.',

                    ]);

                }


                if (
                    bccomp(
                        $nominalPenerimaan,
                        $sisaPiutangSebelum,
                        2
                    ) > 0
                ) {

                    throw ValidationException::withMessages([

                        'nominal_penerimaan' =>
                            'Nominal penerimaan melebihi sisa piutang.',

                    ]);

                }


                /* =============================
                   SNAPSHOT SEBELUM PENERIMAAN
                ============================= */

                $dataSebelum = array_merge(

                    $piutang->getAttributes(),

                    [

                        'total_penerimaan' =>
                            $totalPenerimaanSebelum,

                        'sisa_piutang' =>
                            $sisaPiutangSebelum,

                        'status_pelunasan' =>

                            bccomp(
                                $totalPenerimaanSebelum,
                                '0',
                                2
                            ) > 0

                                ? 'dibayar_sebagian'

                                : 'belum_dibayar',

                    ]

                );


                /* =============================
                   SIMPAN PENERIMAAN PIUTANG
                ============================= */

                $penerimaan =
                    PembukuanPiutangPenerimaan::create([

                        'piutang_id' =>
                            $piutang->id,

                        'request_id' =>
                            $requestId,

                        'request_hash' =>
                            $requestHash,

                        'tanggal_penerimaan' =>
                            $data['tanggal_penerimaan'],

                        'nominal_penerimaan' =>
                            $nominalPenerimaan,

                        'nomor_referensi' =>
                            $nomorReferensi,

                        'keterangan' =>
                            $keterangan,

                        'user_id' =>
                            $userId,

                    ]);


                /* =============================
                   HITUNG HASIL PENERIMAAN
                ============================= */

                $this->catatJurnalPiutang($piutang, $penerimaan, (int) $data['akun_terima_id'], $pengguna);
                $totalPenerimaanSesudah = bcadd(

                    $totalPenerimaanSebelum,

                    $nominalPenerimaan,

                    2

                );


                $sisaPiutangSesudah = bcsub(

                    $nominalPiutang,

                    $totalPenerimaanSesudah,

                    2

                );


                $statusPelunasan =

                    bccomp(
                        $sisaPiutangSesudah,
                        '0',
                        2
                    ) === 0

                        ? 'lunas'

                        : 'dibayar_sebagian';


                /* =============================
                   SNAPSHOT SESUDAH PENERIMAAN
                ============================= */

                $dataSesudah = array_merge(

                    $piutang->getAttributes(),

                    [

                        'total_penerimaan' =>
                            $totalPenerimaanSesudah,

                        'sisa_piutang' =>
                            $sisaPiutangSesudah,

                        'status_pelunasan' =>
                            $statusPelunasan,

                        'penerimaan_baru' =>
                            $penerimaan->getAttributes(),

                    ]

                );


                /* =============================
                   SIMPAN RIWAYAT AKTIVITAS
                ============================= */

                PembukuanPiutangRiwayat::create([

                    'piutang_id' =>
                        $piutang->id,

                    'jenis_aktivitas' =>
                        'penerimaan',

                    'data_sebelum' =>
                        $dataSebelum,

                    'data_sesudah' =>
                        $dataSesudah,

                    'alasan' =>
                        null,

                    'user_id' =>
                        $userId,

                    'nama_pengguna' =>
                        $pengguna->name,

                    'created_at' =>
                        now(),

                ]);


                return 'berhasil';

            }, 5);

        } catch (UniqueConstraintViolationException $exception) {


            /* =================================
               VERIFIKASI REQUEST PARALEL
            ================================= */

            $penerimaanLama =
                PembukuanPiutangPenerimaan::query()

                    ->where(
                        'request_id',
                        $requestId
                    )

                    ->first();


            if (!$penerimaanLama) {

                throw $exception;

            }


            $this->verifikasiRequestPenerimaanPiutang(

                $penerimaanLama,

                (int) $piutangId,

                $requestHash,

                $userId

            );


            $hasil = 'sudah_tercatat';

        }


        /* =====================================
           05. REDIRECT DETAIL PIUTANG
        ===================================== */

        return redirect()

            ->route(

                'pembukuan.data.piutang.show',

                ['piutangId' => $piutangId]

            )

            ->with(

                'success',

                $hasil === 'sudah_tercatat'

                    ? 'Penerimaan piutang sudah tercatat sebelumnya. Tidak ada penerimaan ganda.'

                    : 'Penerimaan piutang berhasil dicatat.'

            );

    }


    /* =========================================
       VERIFIKASI REQUEST PENERIMAAN PIUTANG
    ========================================= */

    private function verifikasiRequestPenerimaanPiutang(

        PembukuanPiutangPenerimaan $penerimaan,

        int $piutangId,

        string $requestHash,

        int $userId

    ): PembukuanPiutangPenerimaan
    {

        /* =====================================
           VALIDASI IDENTITAS REQUEST
        ===================================== */

        if (

            (int) $penerimaan->piutang_id
                !== $piutangId

            || (int) $penerimaan->user_id
                !== $userId

            || !is_string(
                $penerimaan->request_hash
            )

            || !hash_equals(

                $penerimaan->request_hash,

                $requestHash

            )

        ) {

            throw ValidationException::withMessages([

                'request_id' =>

                    'Identitas permintaan sudah digunakan untuk penerimaan piutang yang berbeda.',

            ]);

        }


        /* =====================================
           REQUEST PENERIMAAN VALID
        ===================================== */

        return $penerimaan;

    }





    /* =========================================
       GENERATE VERSI DATA PIUTANG
    ========================================= */

    private function generateVersiDataPiutang(
        PembukuanPiutang $piutang
    ): string
    {
        $atribut = $piutang->getAttributes();

        unset(
            $atribut['total_penerimaan'],
            $atribut['sisa_piutang'],
            $atribut['status_pelunasan'],
            $atribut['is_jatuh_tempo']
        );

        ksort($atribut);

        return hash(

            'sha256',

            json_encode(

                [
                    'data_piutang' => $atribut,

                    'riwayat_terakhir' => $piutang
                        ->riwayat()
                        ->max('id'),

                    'penerimaan_terakhir' => $piutang
                        ->penerimaan()
                        ->max('id'),

                ],

                JSON_THROW_ON_ERROR

            )

        );
    }
    /* =========================================
       VERIFIKASI REQUEST DATA PIUTANG
    ========================================= */

    private function verifikasiRequestPiutang(
        PembukuanPiutang $piutang,
        string $requestHash,
        int $userId
    ): PembukuanPiutang
    {
        if (

            (int) $piutang->user_id !== $userId

            || $piutang->sumber_pencatatan !== 'manual'

            || !is_string($piutang->request_hash)

            || !hash_equals(
                $piutang->request_hash,
                $requestHash
            )

        ) {

            throw ValidationException::withMessages([

                'request_id' =>
                    'Identitas permintaan sudah digunakan untuk data piutang yang berbeda.',

            ]);

        }

        return $piutang;
    }
    private function generateNomorPiutang(
        string $tanggalPiutang
    ): string
    {
        /* =========================================
           01. PASTIKAN DALAM TRANSAKSI DATABASE
        ========================================= */

        if (DB::transactionLevel() < 1) {

            throw new \LogicException(
                'Penomoran piutang harus dijalankan dalam transaksi database.'
            );
        }


        /* =========================================
           02. PERIODE PENOMORAN
        ========================================= */

        $tanggal = Carbon::createFromFormat(
            'Y-m-d',
            $tanggalPiutang
        );

        $tahun = (int) $tanggal->year;

        $bulan = (int) $tanggal->month;


        /* =========================================
           03. BULAN ROMAWI
        ========================================= */

        $bulanRomawi = [
            1  => 'I',
            2  => 'II',
            3  => 'III',
            4  => 'IV',
            5  => 'V',
            6  => 'VI',
            7  => 'VII',
            8  => 'VIII',
            9  => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];


        /* =========================================
           04. SIAPKAN NOMOR URUT PERIODE
        ========================================= */

        DB::table('nomor_urut_piutang')

            ->insertOrIgnore([

                'tahun' => $tahun,

                'bulan' => $bulan,

                'nomor_terakhir' => 0,

                'created_at' => now(),

                'updated_at' => now(),

            ]);


        /* =========================================
           05. KUNCI BARIS NOMOR URUT
        ========================================= */

        $nomorUrut = DB::table('nomor_urut_piutang')

            ->where('tahun', $tahun)

            ->where('bulan', $bulan)

            ->lockForUpdate()

            ->first();


        if (!$nomorUrut) {

            throw new \RuntimeException(
                'Nomor urut piutang tidak dapat disiapkan.'
            );
        }


        /* =========================================
           06. TAMBAHKAN NOMOR URUT
        ========================================= */

        $nomorBerikutnya =
            (int) $nomorUrut->nomor_terakhir + 1;


        /* =========================================
           07. SIMPAN NOMOR URUT TERAKHIR
        ========================================= */

        DB::table('nomor_urut_piutang')

            ->where('id', $nomorUrut->id)

            ->update([

                'nomor_terakhir' =>
                    $nomorBerikutnya,

                'updated_at' =>
                    now(),

            ]);


        /* =========================================
           08. FORMAT NOMOR PIUTANG
        ========================================= */

        return sprintf(

            '%03d/PTG/%s/%04d',

            $nomorBerikutnya,

            $bulanRomawi[$bulan],

            $tahun

        );
    }

    private function jurnalAwalPiutang($piutang): bool
    {
        return \App\Models\PembukuanTransaksi::where('sumber_kunci', 'piutang:'.$piutang->id.':buat')->where('status','aktif')->exists();
    }

    private function catatJurnalPiutang($piutang, $terima, int $akunId, $pengguna): void
    {
        $akun = PembukuanAkun::whereKey($akunId)->lockForUpdate()->first();
        $kasBank = $akun && in_array((string)$akun->kode_akun, ['1110','1120'], true);
        if (!$akun || !$akun->is_active || !$akun->is_posting ||
            ($terima ? !$kasBank : (!$kasBank && ($piutang->employee_id || $akun->kelompok_akun !== 'pendapatan')))) {
            throw ValidationException::withMessages([$terima ? 'akun_terima_id' : 'akun_lawan_id' => 'Akun lawan tidak sesuai atau tidak aktif.']);
        }
        $nominal = (string) ($terima ? $terima->nominal_penerimaan : $piutang->nominal_piutang);
        app(\App\Services\PembukuanJurnalService::class)->catat([
            'request_id' => (string) \Illuminate\Support\Str::uuid(),
            'jenis_transaksi' => 'penyesuaian',
            'tanggal_transaksi' => ($terima ? $terima->tanggal_penerimaan : $piutang->tanggal_piutang)->format('Y-m-d'),
            'nama_pihak' => $piutang->nama_debitur,
            'uraian' => ($terima ? 'Penerimaan piutang ' : 'Pencatatan piutang ').$piutang->nomor_piutang,
            'nomor_referensi' => $piutang->nomor_piutang,
        ], [
            ['akun_id' => $terima ? $akunId : $piutang->akun_id, 'debit' => $nominal, 'kredit' => '0'],
            ['akun_id' => $terima ? $piutang->akun_id : $akunId, 'debit' => '0', 'kredit' => $nominal],
        ], $pengguna, [
            'sumber_modul' => $terima ? 'piutang_penerimaan' : 'piutang',
            'sumber_id' => $terima ? $terima->id : $piutang->id,
            'sumber_kunci' => $terima ? 'piutang:'.$piutang->id.':terima:'.$terima->id : 'piutang:'.$piutang->id.':buat',
        ]);
    }
}
