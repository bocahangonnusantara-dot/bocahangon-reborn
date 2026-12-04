<?php

namespace App\Http\Controllers;

use App\Models\PembukuanAkun;
use App\Models\PembukuanHutang;
use App\Models\PembukuanHutangPembayaran;
use App\Models\PembukuanHutangRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

class PembukuanDataHutangController extends Controller
{
    /* =========================================
       DASHBOARD DATA HUTANG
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
           AGREGASI PEMBAYARAN HUTANG
        ========================================= */

        $queryPembayaran = PembukuanHutangPembayaran::query()
            ->select('hutang_id')
            ->selectRaw(
                'SUM(nominal_pembayaran) AS total_pembayaran'
            )
            ->groupBy('hutang_id');


        /* =========================================
           QUERY DASAR DATA HUTANG
        ========================================= */

        $queryDasar = PembukuanHutang::query()

            ->leftJoinSub(
                $queryPembayaran,
                'pembayaran_hutang',
                function ($join) {
                    $join->on(
                        'pembukuan_hutang.id',
                        '=',
                        'pembayaran_hutang.hutang_id'
                    );
                }
            );


        $rumusPembayaran =
            'COALESCE(pembayaran_hutang.total_pembayaran, 0)';

        $rumusSisaHutang =
            "pembukuan_hutang.nominal_hutang - {$rumusPembayaran}";


        /* =========================================
           STATISTIK DATA HUTANG
        ========================================= */

        $ringkasan = (clone $queryDasar)

            ->selectRaw(
                'COALESCE(SUM(pembukuan_hutang.nominal_hutang), 0)
                AS total_hutang'
            )

            ->selectRaw(
                "COALESCE(SUM({$rumusPembayaran}), 0)
                AS total_pembayaran"
            )

            ->selectRaw(
                "COALESCE(SUM({$rumusSisaHutang}), 0)
                AS sisa_hutang"
            )

            ->selectRaw(
                "COALESCE(SUM(
                    CASE
                        WHEN pembukuan_hutang.tanggal_jatuh_tempo < ?
                        AND ({$rumusSisaHutang}) > 0
                        THEN ({$rumusSisaHutang})
                        ELSE 0
                    END
                ), 0) AS hutang_jatuh_tempo",
                [$hariIni]
            )

            ->first();


        $statistik = [
            'total_hutang' => $ringkasan->total_hutang,
            'total_pembayaran' => $ringkasan->total_pembayaran,
            'sisa_hutang' => $ringkasan->sisa_hutang,
            'hutang_jatuh_tempo' => $ringkasan->hutang_jatuh_tempo,
        ];
        /* =========================================
           PERSENTASE PELUNASAN HUTANG
        ========================================= */

        $statistik['persentase_pelunasan'] =
            $statistik['total_hutang'] > 0

                ? round(
                    (
                        $statistik['total_pembayaran']
                        / $statistik['total_hutang']
                    ) * 100,
                    2
                )

                : 0;


        /* =========================================
           JUMLAH HUTANG LEWAT JATUH TEMPO
        ========================================= */

        $statistik['jumlah_lewat_jatuh_tempo'] =
            (clone $queryDasar)

                ->where(
                    'pembukuan_hutang.tanggal_jatuh_tempo',
                    '<',
                    $hariIni
                )

                ->whereRaw(
                    "({$rumusSisaHutang}) > 0"
                )

                ->count('pembukuan_hutang.id');


        /* =========================================
           HUTANG JATUH TEMPO 7 HARI
        ========================================= */

        $batasJatuhTempo = now()
            ->addDays(6)
            ->toDateString();


        $ringkasanJatuhTempo = (clone $queryDasar)

            ->whereBetween(
                'pembukuan_hutang.tanggal_jatuh_tempo',
                [
                    $hariIni,
                    $batasJatuhTempo,
                ]
            )

            ->whereRaw(
                "({$rumusSisaHutang}) > 0"
            )

            ->selectRaw(
                "COALESCE(
                    SUM({$rumusSisaHutang}),
                    0
                ) AS total"
            )

            ->selectRaw(
                'COUNT(pembukuan_hutang.id) AS jumlah'
            )

            ->first();


        $statistik['jatuh_tempo_7_hari'] =
            $ringkasanJatuhTempo->total;

        $statistik['jumlah_jatuh_tempo_7_hari'] =
            $ringkasanJatuhTempo->jumlah;


        /* =========================================
           KOMPOSISI SISA HUTANG BERDASARKAN AKUN
        ========================================= */

        $komposisiHutang = (clone $queryDasar)

            ->join(
                'pembukuan_akun as akun',
                'pembukuan_hutang.akun_id',
                '=',
                'akun.id'
            )

            ->whereRaw(
                "({$rumusSisaHutang}) > 0"
            )

            ->select([
                'akun.id as akun_id',
                'akun.kode_akun',
                'akun.nama_akun',
            ])

            ->selectRaw(
                "SUM({$rumusSisaHutang}) AS sisa_hutang"
            )

            ->selectRaw(
                'COUNT(pembukuan_hutang.id) AS jumlah_hutang'
            )

            ->groupBy(
                'akun.id',
                'akun.kode_akun',
                'akun.nama_akun'
            )

            ->orderByDesc('sisa_hutang')

            ->orderBy('akun.kode_akun')

            ->get();


        foreach ($komposisiHutang as $komposisi) {

            $komposisi->persentase =
                $statistik['sisa_hutang'] > 0

                    ? round(
                        (
                            $komposisi->sisa_hutang
                            / $statistik['sisa_hutang']
                        ) * 100,
                        2
                    )

                    : 0;
        }

        /* =========================================
           REFERENSI MASTER AKUN HUTANG
        ========================================= */

        $daftarAkun = PembukuanAkun::query()

            ->where('kelompok_akun', 'kewajiban')

            ->where('jenis_akun', 'hutang')

            ->where('is_posting', true)

            ->orderBy('kode_akun')

            ->get([
                'id',
                'kode_akun',
                'nama_akun',
                'is_active',
            ]);


        /* =========================================
           QUERY DAFTAR DATA HUTANG
        ========================================= */

        $query = (clone $queryDasar)

            ->select('pembukuan_hutang.*')

            ->selectRaw(
                "{$rumusPembayaran} AS total_pembayaran"
            )

            ->selectRaw(
                "({$rumusSisaHutang}) AS sisa_hutang"
            )

            ->selectRaw(
                "CASE
                    WHEN ({$rumusSisaHutang}) <= 0
                        THEN 'lunas'

                    WHEN {$rumusPembayaran} > 0
                        THEN 'dibayar_sebagian'

                    ELSE 'belum_dibayar'
                END AS status_pelunasan"
            )

            ->selectRaw(
                "CASE
                    WHEN pembukuan_hutang.tanggal_jatuh_tempo < ?
                    AND ({$rumusSisaHutang}) > 0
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
                        'pembukuan_hutang.nomor_hutang',
                        'like',
                        "%{$pencarian}%"
                    )

                    ->orWhere(
                        'pembukuan_hutang.nama_kreditur',
                        'like',
                        "%{$pencarian}%"
                    )

                    ->orWhere(
                        'pembukuan_hutang.uraian',
                        'like',
                        "%{$pencarian}%"
                    )

                    ->orWhere(
                        'pembukuan_hutang.nomor_referensi',
                        'like',
                        "%{$pencarian}%"
                    );

            });
        }


        /* =========================================
           FILTER AKUN HUTANG
        ========================================= */

        if ($akunId) {

            $query->where(
                'pembukuan_hutang.akun_id',
                $akunId
            );
        }


        /* =========================================
           FILTER STATUS PELUNASAN
        ========================================= */

        if ($status === 'belum_dibayar') {

            $query->whereRaw(
                "{$rumusPembayaran} = 0"
            );

            $query->whereRaw(
                "({$rumusSisaHutang}) > 0"
            );
        }


        if ($status === 'dibayar_sebagian') {

            $query->whereRaw(
                "{$rumusPembayaran} > 0"
            );

            $query->whereRaw(
                "({$rumusSisaHutang}) > 0"
            );
        }


        if ($status === 'lunas') {

            $query->whereRaw(
                "({$rumusSisaHutang}) <= 0"
            );
        }


        /* =========================================
           FILTER JATUH TEMPO
        ========================================= */

        if ($jatuhTempo === 'lewat') {

            $query->where(
                'pembukuan_hutang.tanggal_jatuh_tempo',
                '<',
                $hariIni
            );

            $query->whereRaw(
                "({$rumusSisaHutang}) > 0"
            );
        }


        if ($jatuhTempo === 'belum_lewat') {

            $query->where(
                'pembukuan_hutang.tanggal_jatuh_tempo',
                '>=',
                $hariIni
            );

            $query->whereRaw(
                "({$rumusSisaHutang}) > 0"
            );
        }


        if ($jatuhTempo === 'tanpa_jatuh_tempo') {

            $query->whereNull(
                'pembukuan_hutang.tanggal_jatuh_tempo'
            );

            $query->whereRaw(
                "({$rumusSisaHutang}) > 0"
            );
        }


        /* =========================================
           PAGINATION
        ========================================= */

        $daftarHutang = $query

            ->orderByDesc(
                'pembukuan_hutang.tanggal_hutang'
            )

            ->orderByDesc(
                'pembukuan_hutang.id'
            )

            ->paginate(15)

            ->withQueryString();


        /* =========================================
           TAMPILKAN DASHBOARD
        ========================================= */

                return view(
            'pembukuan.data.hutang.index',
            compact(
                'statistik',
                'komposisiHutang',
                'daftarAkun',
                'daftarHutang',
                'pencarian',
                'akunId',
                'status',
                'jatuhTempo'
            )
        );
    }
        /* =========================================
       FORM TAMBAH DATA HUTANG
    ========================================= */

    public function create()
    {
        abort_unless(auth()->check(), 403);

        $daftarAkun = PembukuanAkun::query()

            ->where('kelompok_akun', 'kewajiban')

            ->where('jenis_akun', 'hutang')

            ->where('is_posting', true)

            ->where('is_active', true)

            ->orderBy('kode_akun')

            ->get([
                'id',
                'kode_akun',
                'nama_akun',
            ]);

        return view(
            'pembukuan.data.hutang.create',
            compact('daftarAkun')
        );
    }
        /* =========================================
       SIMPAN DATA HUTANG
    ========================================= */

    public function store(Request $request)
    {
        abort_unless(auth()->check(), 403);

        $pengguna = $request->user();


        /* =========================================
           01. NORMALISASI INPUT
        ========================================= */

        foreach ([
            'nama_kreditur',
            'kontak_kreditur',
            'alamat_kreditur',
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
           02. VALIDASI DATA HUTANG
        ========================================= */

        $data = $request->validate([
            'akun_lawan_id' => 'required|integer|min:1',
            'request_id' => [
            'required',
            'uuid',
        ],

            'akun_id' => [
    'required',
    'integer',
    'min:1',
],
            'tanggal_hutang' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:1900-01-01',
                'before_or_equal:9999-12-31',
            ],

            'nama_kreditur' => [
                'required',
                'string',
                'max:255',
            ],

            'kontak_kreditur' => [
                'nullable',
                'string',
                'max:100',
            ],

            'alamat_kreditur' => [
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
                'after_or_equal:tanggal_hutang',
                'before_or_equal:9999-12-31',
            ],

            'nominal_hutang' => [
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
    'Akun hutang wajib dipilih.',

            'akun_id.exists' =>
                'Akun hutang tidak tersedia atau sudah tidak aktif.',

            'tanggal_hutang.required' =>
                'Tanggal hutang wajib diisi.',

            'tanggal_hutang.date_format' =>
                'Format tanggal hutang tidak valid.',

            'nama_kreditur.required' =>
                'Nama kreditur wajib diisi.',

            'nama_kreditur.max' =>
                'Nama kreditur maksimal 255 karakter.',

            'uraian.required' =>
                'Uraian hutang wajib diisi.',

            'tanggal_jatuh_tempo.after_or_equal' =>
                'Tanggal jatuh tempo tidak boleh mendahului tanggal hutang.',

            'tanggal_jatuh_tempo.date_format' =>
                'Format tanggal jatuh tempo tidak valid.',

            'nominal_hutang.required' =>
                'Nominal hutang wajib diisi.',

            'nominal_hutang.regex' =>
                'Format atau batas nominal hutang tidak valid.',

            'nominal_hutang.numeric' =>
                'Nominal hutang harus berupa angka.',

            'nominal_hutang.min' =>
                'Nominal hutang harus lebih besar dari nol.',

        ]);


      /* =========================================
           02A. IDENTITAS PERMINTAAN PENYIMPANAN
        ========================================= */

        $data['request_id'] =
            strtolower($data['request_id']);


        // Normalisasi nominal tanpa konversi float.

        $bagianNominal = explode(
            '.',
            (string) $data['nominal_hutang'],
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

        $data['nominal_hutang'] =
            $nominalUtuh . '.' . $nominalDesimal;


        /* =========================================
           02B. SNAPSHOT PERMINTAAN AWAL
        ========================================= */

        $snapshotPermintaan = [

            'user_id' => (int) $pengguna->id,

            'akun_id' => (int) $data['akun_id'],
            'akun_lawan_id' => (int) $data['akun_lawan_id'],

            'tanggal_hutang' =>
                $data['tanggal_hutang'],

            'nama_kreditur' =>
                $data['nama_kreditur'],

            'kontak_kreditur' =>
                $data['kontak_kreditur'] ?? null,

            'alamat_kreditur' =>
                $data['alamat_kreditur'] ?? null,

            'uraian' =>
                $data['uraian'],

            'nomor_referensi' =>
                $data['nomor_referensi'] ?? null,

            'tanggal_jatuh_tempo' =>
                $data['tanggal_jatuh_tempo'] ?? null,

            'nominal_hutang' =>
                $data['nominal_hutang'],

            'keterangan' =>
                $data['keterangan'] ?? null,

        ];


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

            $hutang = DB::transaction(

                function () use (
                    $data,
                    $pengguna,
                    $requestHash,
                    &$pengirimanUlang
                ) {

                    $pengirimanUlang = false;
                    PembukuanAkun::orderBy('id')->lockForUpdate()->firstOrFail();

                    /* =====================================
                       03A. CEK PERMINTAAN SEBELUMNYA
                    ===================================== */

                    $hutangExisting =
                        PembukuanHutang::query()

                            ->where(
                                'request_id',
                                $data['request_id']
                            )

                            ->first();


                    if ($hutangExisting) {

                        $pengirimanUlang = true;

                        return $this->verifikasiRequestHutang(
                            $hutangExisting,
                            $requestHash,
                            (int) $pengguna->id
                        );

                    }


                /* =====================================
                   04. KUNCI DAN VALIDASI ULANG AKUN
                ===================================== */

                $akun = PembukuanAkun::query()

                    ->where('id', $data['akun_id'])

                    ->where('kelompok_akun', 'kewajiban')

                    ->where('jenis_akun', 'hutang')

                    ->where('is_posting', true)

                    ->where('is_active', true)

                    ->lockForUpdate()

                    ->first();


                if (!$akun) {

                    throw ValidationException::withMessages([
                        'akun_id' =>
                            'Akun hutang sudah tidak tersedia atau tidak aktif.',
                    ]);
                }


                /* =====================================
                   05. GENERATE NOMOR HUTANG
                ===================================== */

                $nomorHutang = $this->generateNomorHutang(
                    $data['tanggal_hutang']
                );


                /* =====================================
                   06. SIMPAN DATA HUTANG
                ===================================== */

                                $hutang = PembukuanHutang::create([

                    'nomor_hutang' => $nomorHutang,

                    'request_id' => $data['request_id'],

                    'request_hash' => $requestHash,

                    'sumber_pencatatan' => 'manual',

                    'sumber_modul' => null,

                    'sumber_id' => null,

                    'sumber_kunci' => null,

                    'akun_id' => $akun->id,

                    'tanggal_hutang' =>
                        $data['tanggal_hutang'],

                    'nama_kreditur' =>
                        $data['nama_kreditur'],

                    'kontak_kreditur' =>
                        $data['kontak_kreditur'] ?? null,

                    'alamat_kreditur' =>
                        $data['alamat_kreditur'] ?? null,

                    'uraian' =>
                        $data['uraian'],

                    'nomor_referensi' =>
                        $data['nomor_referensi'] ?? null,

                    'tanggal_jatuh_tempo' =>
                        $data['tanggal_jatuh_tempo'] ?? null,

                    'nominal_hutang' =>
                        $data['nominal_hutang'],

                    'keterangan' =>
                        $data['keterangan'] ?? null,

                    'user_id' =>
                        $pengguna->id,

                ]);

                $hutang->refresh();


                /* =====================================
                   07. SIMPAN RIWAYAT AKTIVITAS
                ===================================== */

                PembukuanHutangRiwayat::create([

                    'hutang_id' => $hutang->id,

                    'jenis_aktivitas' => 'buat',

                    'data_sebelum' => null,

                    'data_sesudah' =>
                        $hutang->getAttributes(),

                    'alasan' => null,

                    'user_id' =>
                        $pengguna->id,

                    'nama_pengguna' =>
                        $pengguna->name,

                    'created_at' => now(),

                ]);

                               $this->catatJurnalHutang($hutang, null, (int) $data['akun_lawan_id'], $pengguna);
                               return $hutang;

            },
            5
        );

        } catch (UniqueConstraintViolationException $exception) {

            $hutangExisting = PembukuanHutang::query()

                ->where(
                    'request_id',
                    $data['request_id']
                )

                ->first();


            if (!$hutangExisting) {

                throw $exception;

            }


            $hutang = $this->verifikasiRequestHutang(
                $hutangExisting,
                $requestHash,
                (int) $pengguna->id
            );


            $pengirimanUlang = true;

        }


                /* =========================================
           08. REDIRECT DASHBOARD
        ========================================= */

        return redirect()

            ->route('pembukuan.data.hutang')

            ->with(
                'success',

                $pengirimanUlang

                    ? 'Data hutang ' .
                        $hutang->nomor_hutang .
                        ' sudah tersimpan sebelumnya. Tidak ada pencatatan ganda.'

                    : 'Data hutang ' .
                        $hutang->nomor_hutang .
                        ' berhasil disimpan.'
            );
    }
        /* =========================================
       VERIFIKASI REQUEST HUTANG
    ========================================= */

        /* =========================================
       DETAIL DATA HUTANG
    ========================================= */

    public function show($hutangId)
    {
        abort_unless(auth()->check(), 403);

        $hariIni = now()->toDateString();

        $rumusPembayaran = '
            COALESCE(
                (
                    SELECT SUM(nominal_pembayaran)
                    FROM pembukuan_hutang_pembayaran
                    WHERE pembukuan_hutang_pembayaran.hutang_id
                        = pembukuan_hutang.id
                ),
                0
            )
        ';

        $rumusSisaHutang = "
            pembukuan_hutang.nominal_hutang
            - ({$rumusPembayaran})
        ";

        $hutang = PembukuanHutang::query()

            ->with([
                'akun',
                'pengguna',
                'pembayaran',
                'riwayat',
            ])

            ->select('pembukuan_hutang.*')

            ->selectRaw("
                {$rumusPembayaran}
                AS total_pembayaran
            ")

            ->selectRaw("
                {$rumusSisaHutang}
                AS sisa_hutang
            ")

            ->selectRaw("
                CASE

                    WHEN ({$rumusSisaHutang}) <= 0
                        THEN 'lunas'

                    WHEN ({$rumusPembayaran}) > 0
                        THEN 'dibayar_sebagian'

                    ELSE 'belum_dibayar'

                END AS status_pelunasan
            ")

            ->selectRaw("
                CASE

                    WHEN tanggal_jatuh_tempo IS NOT NULL

                        AND tanggal_jatuh_tempo < ?

                        AND ({$rumusSisaHutang}) > 0

                    THEN 1

                    ELSE 0

                END AS is_jatuh_tempo
            ", [$hariIni])

            ->findOrFail($hutangId);


        /* =====================================
           PERSENTASE PELUNASAN
        ===================================== */

        $persentasePelunasan = 0;

        if ((float) $hutang->nominal_hutang > 0) {

            $persentasePelunasan = round(

                (
                    (float) $hutang->total_pembayaran
                    /
                    (float) $hutang->nominal_hutang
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

            'pembukuan.data.hutang.show',

            compact(
                'hutang',
                'persentasePelunasan'
            )

        );
    }
        /* =========================================
       GENERATE NOMOR HUTANG
    ========================================= */
        /* =========================================
       FORM EDIT DATA HUTANG
    ========================================= */

    public function edit($hutangId)
    {
        abort_unless(auth()->check(), 403);

        $hutang = PembukuanHutang::query()

            ->with([
                'akun',
                'pengguna',
            ])

            ->withSum(
                'pembayaran as total_pembayaran',
                'nominal_pembayaran'
            )

            ->findOrFail($hutangId);


        /* =====================================
           VALIDASI SUMBER PENCATATAN
        ===================================== */

        abort_unless(

            $hutang->sumber_pencatatan === 'manual',

            403,

            'Data hutang otomatis harus diubah melalui modul sumbernya.'

        );


        /* =====================================
           PEMERIKSAAN PEMBAYARAN
        ===================================== */

        $sudahAdaPembayaran = $hutang
            ->pembayaran()
            ->exists();


        /* =====================================
           DAFTAR AKUN HUTANG
        ===================================== */

        $daftarAkun = PembukuanAkun::query()

            ->where('kelompok_akun', 'kewajiban')

            ->where('jenis_akun', 'hutang')

            ->where('is_posting', true)

            ->where(function ($query) use ($hutang) {

                $query

                    ->where('is_active', true)

                    ->orWhere('id', $hutang->akun_id);

            })

            ->orderBy('kode_akun')

            ->get([
                'id',
                'kode_akun',
                'nama_akun',
                'is_active',
            ]);


        /* =====================================
           VERSI DATA HUTANG
        ===================================== */

        $versiData = $this->generateVersiDataHutang(
            $hutang
        );


        /* =====================================
           TAMPILKAN FORM EDIT
        ===================================== */

        return view(

            'pembukuan.data.hutang.edit',

            compact(
                'hutang',
                'daftarAkun',
                'sudahAdaPembayaran',
                'versiData'
            )

        );
    }


    /* =========================================
       UPDATE DATA HUTANG
    ========================================= */

    public function update(Request $request, $hutangId)
    {
        abort_unless(auth()->check(), 403);

        $pengguna = $request->user();


        /* =========================================
           01. NORMALISASI INPUT
        ========================================= */

        foreach ([
            'nama_kreditur',
            'kontak_kreditur',
            'alamat_kreditur',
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

            'nama_kreditur' => [
                'required',
                'string',
                'max:255',
            ],

            'kontak_kreditur' => [
                'nullable',
                'string',
                'max:100',
            ],

            'alamat_kreditur' => [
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

            'nominal_hutang' => [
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

            'nomor_hutang' => [
                'prohibited',
            ],

            'tanggal_hutang' => [
                'prohibited',
            ],

        ], [

            'versi_data.required' =>
                'Versi data hutang wajib tersedia.',

            'versi_data.regex' =>
                'Versi data hutang tidak valid.',

            'akun_id.required' =>
                'Akun hutang wajib dipilih.',

            'nama_kreditur.required' =>
                'Nama kreditur wajib diisi.',

            'uraian.required' =>
                'Uraian hutang wajib diisi.',

            'tanggal_jatuh_tempo.date_format' =>
                'Format tanggal jatuh tempo tidak valid.',

            'nominal_hutang.required' =>
                'Nominal hutang wajib diisi.',

            'nominal_hutang.regex' =>
                'Format atau batas nominal hutang tidak valid.',

            'nominal_hutang.min' =>
                'Nominal hutang harus lebih besar dari nol.',

            'alasan.required' =>
                'Alasan perubahan wajib diisi.',

            'alasan.max' =>
                'Alasan perubahan maksimal 5000 karakter.',

            'nomor_hutang.prohibited' =>
                'Nomor hutang tidak dapat diubah.',

            'tanggal_hutang.prohibited' =>
                'Tanggal hutang tidak dapat diubah.',

        ]);


        /* =========================================
           03. NORMALISASI NOMINAL HUTANG
        ========================================= */

        // Normalisasi tanpa konversi float.

        $bagianNominal = explode(
            '.',
            (string) $data['nominal_hutang'],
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

        $data['nominal_hutang'] =
            $nominalUtuh . '.' . $nominalDesimal;


        /* =========================================
           04. TRANSAKSI DATABASE
        ========================================= */

        $hutang = DB::transaction(

            function () use (
                $data,
                $hutangId,
                $pengguna
            ) {


                /* =====================================
                   04A. KUNCI DATA HUTANG
                ===================================== */

                $hutang = PembukuanHutang::query()

                    ->lockForUpdate()

                    ->findOrFail($hutangId);


                /* =====================================
                   04B. VALIDASI SUMBER PENCATATAN
                ===================================== */

                abort_unless(

                    $hutang->sumber_pencatatan === 'manual',

                    403,

                    'Data hutang otomatis harus diubah melalui modul sumbernya.'

                );


                /* =====================================
                   04C. VERIFIKASI VERSI DATA
                ===================================== */

                $versiDataSaatIni =
                    $this->generateVersiDataHutang(
                        $hutang
                    );

                if (!hash_equals(
                    $versiDataSaatIni,
                    $data['versi_data']
                )) {

                    throw ValidationException::withMessages([

                        'versi_data' =>
                            'Data hutang telah berubah sejak formulir dibuka. Muat ulang halaman sebelum melakukan perubahan kembali.',

                    ]);

                }


                /* =====================================
                   04D. VALIDASI TANGGAL JATUH TEMPO
                ===================================== */

                $tanggalHutang =
                    $hutang->tanggal_hutang->format('Y-m-d');

                $tanggalJatuhTempo =
                    $data['tanggal_jatuh_tempo'] ?? null;

                if (
                    $tanggalJatuhTempo !== null

                    && $tanggalJatuhTempo < $tanggalHutang
                ) {

                    throw ValidationException::withMessages([

                        'tanggal_jatuh_tempo' =>
                            'Tanggal jatuh tempo tidak boleh mendahului tanggal hutang.',

                    ]);

                }


                /* =====================================
                   04E. PEMERIKSAAN PEMBAYARAN
                ===================================== */

                $sudahAdaPembayaran = $hutang

                    ->pembayaran()

                    ->exists();


                /* =====================================
                   04F. PENGUNCIAN DATA KEUANGAN
                ===================================== */

                if ($sudahAdaPembayaran) {

                    $pesanValidasi = [];

                    if (
                        (int) $data['akun_id']
                        !== (int) $hutang->akun_id
                    ) {

                        $pesanValidasi['akun_id'] =
                            'Akun hutang tidak dapat diubah karena sudah terdapat pembayaran.';

                    }

                    if (
                        $data['nominal_hutang']
                        !== (string) $hutang->nominal_hutang
                    ) {

                        $pesanValidasi['nominal_hutang'] =
                            'Nominal hutang tidak dapat diubah karena sudah terdapat pembayaran.';

                    }

                    if (!empty($pesanValidasi)) {

                        throw ValidationException::withMessages(
                            $pesanValidasi
                        );

                    }

                }


                /* =====================================
                   04G. VALIDASI MASTER AKUN HUTANG
                ===================================== */

                if ($this->jurnalAwalHutang($hutang) && (
                    (int) $data['akun_id'] !== (int) $hutang->akun_id ||
                    bccomp((string) $data['nominal_hutang'], (string) $hutang->nominal_hutang, 2) !== 0
                )) {
                    throw ValidationException::withMessages(['nominal_hutang' => 'Akun dan nominal hutang berjurnal hanya dapat dikoreksi melalui mekanisme koreksi jurnal.']);
                }
                $akunBerubah =
                    (int) $data['akun_id']
                    !== (int) $hutang->akun_id;

                if ($akunBerubah) {

                    $akun = PembukuanAkun::query()

                        ->where('id', $data['akun_id'])

                        ->where('kelompok_akun', 'kewajiban')

                        ->where('jenis_akun', 'hutang')

                        ->where('is_posting', true)

                        ->where('is_active', true)

                        ->lockForUpdate()

                        ->first();

                    if (!$akun) {

                        throw ValidationException::withMessages([

                            'akun_id' =>
                                'Akun hutang tidak tersedia atau sudah tidak aktif.',

                        ]);

                    }

                }


                /* =====================================
                   05. SNAPSHOT DATA SEBELUM PERUBAHAN
                ===================================== */

                $dataSebelum =
                    $hutang->getAttributes();


                /* =====================================
                   06. SIAPKAN DATA PERUBAHAN
                ===================================== */

                $hutang->fill([

                    'akun_id' =>
                        (int) $data['akun_id'],

                    'nama_kreditur' =>
                        $data['nama_kreditur'],

                    'kontak_kreditur' =>
                        $data['kontak_kreditur'] ?? null,

                    'alamat_kreditur' =>
                        $data['alamat_kreditur'] ?? null,

                    'uraian' =>
                        $data['uraian'],

                    'nomor_referensi' =>
                        $data['nomor_referensi'] ?? null,

                    'tanggal_jatuh_tempo' =>
                        $tanggalJatuhTempo,

                    'nominal_hutang' =>
                        $data['nominal_hutang'],

                    'keterangan' =>
                        $data['keterangan'] ?? null,

                ]);


                /* =====================================
                   07. PASTIKAN ADA PERUBAHAN DATA
                ===================================== */

                if (!$hutang->isDirty()) {

                    throw ValidationException::withMessages([

                        'alasan' =>
                            'Tidak terdapat perubahan pada Data Hutang.',

                    ]);

                }


                /* =====================================
                   08. SIMPAN PERUBAHAN DATA HUTANG
                ===================================== */

                $hutang->save();

                $hutang->refresh();


                /* =====================================
                   09. SNAPSHOT DATA SESUDAH PERUBAHAN
                ===================================== */

                $dataSesudah =
                    $hutang->getAttributes();


                /* =====================================
                   10. SIMPAN RIWAYAT PERUBAHAN
                ===================================== */

                PembukuanHutangRiwayat::create([

                    'hutang_id' =>
                        $hutang->id,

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


                return $hutang;

            },

            5

        );


        /* =========================================
           11. REDIRECT HALAMAN DETAIL HUTANG
        ========================================= */

        return redirect()

            ->route(
                'pembukuan.data.hutang.show',
                ['hutangId' => $hutang->id]
            )

            ->with(

                'success',

                'Perubahan Data Hutang ' .
                $hutang->nomor_hutang .
                ' berhasil disimpan.'

            );

    }



    /* =========================================
       FORM CATAT PEMBAYARAN HUTANG
    ========================================= */

    public function createPembayaran($hutangId)
    {
        abort_unless(auth()->check(), 403);


        /* =====================================
           01. AMBIL DATA HUTANG
        ===================================== */

        $hasil = DB::transaction(function () use ($hutangId) {

            $hutang = PembukuanHutang::query()

                ->lockForUpdate()

                ->findOrFail($hutangId);


            $hutang->load([
                'akun',
                'pengguna',
            ]);


            /* =================================
               HITUNG TOTAL PEMBAYARAN
            ================================= */

            $totalPembayaran = bcadd(

                (string) $hutang
                    ->pembayaran()
                    ->sum('nominal_pembayaran'),

                '0',

                2

            );


            /* =================================
               HITUNG SISA HUTANG
            ================================= */

            $sisaHutang = bcsub(

                (string) $hutang->nominal_hutang,

                $totalPembayaran,

                2

            );


            /* =================================
               STATUS PELUNASAN
            ================================= */

            $hutang->total_pembayaran =
                $totalPembayaran;

            $hutang->sisa_hutang =
                $sisaHutang;

            $hutang->status_pelunasan =

                bccomp($sisaHutang, '0', 2) <= 0

                    ? 'lunas'

                    : (
                        bccomp($totalPembayaran, '0', 2) > 0

                            ? 'dibayar_sebagian'

                            : 'belum_dibayar'
                    );


            /* =================================
               GENERATE VERSI DATA
            ================================= */

            return [

                'hutang' => $hutang,

                'versiData' =>
                    $this->generateVersiDataHutang(
                        $hutang
                    ),

            ];

        }, 5);


        $hutang = $hasil['hutang'];

        $versiData = $hasil['versiData'];


        /* =====================================
           02. VALIDASI SISA HUTANG
        ===================================== */

        if (

            bccomp(
                (string) $hutang->sisa_hutang,
                '0',
                2
            ) <= 0

        ) {

            return redirect()

                ->route(

                    'pembukuan.data.hutang.show',

                    ['hutangId' => $hutang->id]

                )

                ->withErrors([

                    'pembayaran' =>
                        'Hutang ini sudah lunas dan tidak dapat menerima pembayaran baru.',

                ]);

        }


        /* =====================================
           03. IDENTITAS REQUEST PEMBAYARAN
        ===================================== */

        $requestId = (string) Str::uuid();

        $tanggalPembayaran = now()->toDateString();


        /* =====================================
           04. TAMPILKAN FORM PEMBAYARAN
        ===================================== */

        return view(

            'pembukuan.data.hutang.pembayaran',

            compact(

                'hutang',

                'versiData',

                'requestId',

                'tanggalPembayaran'

            )

        );

    }


    /* =========================================
       SIMPAN PEMBAYARAN HUTANG
    ========================================= */

    public function storePembayaran(
        Request $request,
        $hutangId
    )
    {
        abort_unless(auth()->check(), 403);

        $pengguna = auth()->user();

        $userId = (int) $pengguna->id;


        /* =====================================
           01. VALIDASI INPUT
        ===================================== */

        $data = $request->validate([
            'akun_bayar_id' => 'required|integer|min:1',

            'request_id' => [
                'required',
                'uuid',
            ],

            'versi_data' => [
                'required',
                'string',
                'regex:/^[a-f0-9]{64}$/',
            ],

            'tanggal_pembayaran' => [
                'required',
                'date_format:Y-m-d',
            ],

            'nominal_pembayaran' => [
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

        $nominalPembayaran = bcadd(
            $data['nominal_pembayaran'],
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
            bccomp($nominalPembayaran, '0', 2) <= 0
        ) {

            throw ValidationException::withMessages([

                'nominal_pembayaran' =>
                    'Nominal pembayaran harus lebih besar dari nol.',

            ]);

        }


        /* =====================================
           03. GENERATE REQUEST HASH
        ===================================== */

        $requestHash = hash(

            'sha256',

            json_encode([

                'hutang_id' => (int) $hutangId,
                'akun_bayar_id' => (int) $data['akun_bayar_id'],

                'user_id' => $userId,

                'tanggal_pembayaran' =>
                    $data['tanggal_pembayaran'],

                'nominal_pembayaran' =>
                    $nominalPembayaran,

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

                $hutangId,
                $data,
                $requestId,
                $requestHash,
                $nominalPembayaran,
                $nomorReferensi,
                $keterangan,
                $pengguna,
                $userId

            ) {


                /* =============================
                   KUNCI DATA INDUK HUTANG
                ============================= */

                PembukuanAkun::orderBy('id')->lockForUpdate()->firstOrFail();
                $hutang = PembukuanHutang::query()

                    ->lockForUpdate()

                    ->findOrFail($hutangId);


                /* =============================
                   CEGAH PEMBAYARAN GANDA
                ============================= */

                $pembayaranLama =
                    PembukuanHutangPembayaran::query()

                        ->where(
                            'request_id',
                            $requestId
                        )

                        ->first();


                if ($pembayaranLama) {

                    $this->verifikasiRequestPembayaranHutang(

                        $pembayaranLama,

                        (int) $hutangId,

                        $requestHash,

                        $userId

                    );

                    return 'sudah_tercatat';

                }

                if (!$this->jurnalAwalHutang($hutang)) {
                    throw ValidationException::withMessages(['akun_bayar_id' => 'Hutang lama belum direkonsiliasi dengan jurnal pusat.']);
                }


                /* =============================
                   VALIDASI VERSI DATA
                ============================= */

                $versiDataAktual =
                    $this->generateVersiDataHutang(
                        $hutang
                    );


                if (
                    !hash_equals(
                        $versiDataAktual,
                        $data['versi_data']
                    )
                ) {

                    throw ValidationException::withMessages([

                        'versi_data' =>
                            'Data hutang telah berubah. Muat ulang formulir sebelum mencatat pembayaran.',

                    ]);

                }


                /* =============================
                   VALIDASI TANGGAL PEMBAYARAN
                ============================= */

                $tanggalHutang =
                    $hutang->tanggal_hutang
                        ->format('Y-m-d');


                if (
                    $data['tanggal_pembayaran']
                        < $tanggalHutang
                ) {

                    throw ValidationException::withMessages([

                        'tanggal_pembayaran' =>
                            'Tanggal pembayaran tidak boleh sebelum tanggal hutang.',

                    ]);

                }


                if (
                    $data['tanggal_pembayaran']
                        > now()->toDateString()
                ) {

                    throw ValidationException::withMessages([

                        'tanggal_pembayaran' =>
                            'Tanggal pembayaran tidak boleh melebihi tanggal hari ini.',

                    ]);

                }


                /* =============================
                   HITUNG SISA HUTANG
                ============================= */

                $nominalHutang = bcadd(

                    (string) $hutang->nominal_hutang,

                    '0',

                    2

                );


                $totalPembayaranSebelum = bcadd(

                    (string) $hutang

                        ->pembayaran()

                        ->sum('nominal_pembayaran'),

                    '0',

                    2

                );


                $sisaHutangSebelum = bcsub(

                    $nominalHutang,

                    $totalPembayaranSebelum,

                    2

                );


                /* =============================
                   VALIDASI SISA HUTANG
                ============================= */

                if (
                    bccomp(
                        $sisaHutangSebelum,
                        '0',
                        2
                    ) <= 0
                ) {

                    throw ValidationException::withMessages([

                        'nominal_pembayaran' =>
                            'Hutang ini sudah lunas.',

                    ]);

                }


                if (
                    bccomp(
                        $nominalPembayaran,
                        $sisaHutangSebelum,
                        2
                    ) > 0
                ) {

                    throw ValidationException::withMessages([

                        'nominal_pembayaran' =>
                            'Nominal pembayaran melebihi sisa hutang.',

                    ]);

                }


                /* =============================
                   SNAPSHOT SEBELUM PEMBAYARAN
                ============================= */

                $dataSebelum = array_merge(

                    $hutang->getAttributes(),

                    [

                        'total_pembayaran' =>
                            $totalPembayaranSebelum,

                        'sisa_hutang' =>
                            $sisaHutangSebelum,

                        'status_pelunasan' =>

                            bccomp(
                                $totalPembayaranSebelum,
                                '0',
                                2
                            ) > 0

                                ? 'dibayar_sebagian'

                                : 'belum_dibayar',

                    ]

                );


                /* =============================
                   SIMPAN PEMBAYARAN HUTANG
                ============================= */

                $pembayaran =
                    PembukuanHutangPembayaran::create([

                        'hutang_id' =>
                            $hutang->id,

                        'request_id' =>
                            $requestId,

                        'request_hash' =>
                            $requestHash,

                        'tanggal_pembayaran' =>
                            $data['tanggal_pembayaran'],

                        'nominal_pembayaran' =>
                            $nominalPembayaran,

                        'nomor_referensi' =>
                            $nomorReferensi,

                        'keterangan' =>
                            $keterangan,

                        'user_id' =>
                            $userId,

                    ]);


                /* =============================
                   HITUNG HASIL PEMBAYARAN
                ============================= */

                $this->catatJurnalHutang($hutang, $pembayaran, (int) $data['akun_bayar_id'], $pengguna);
                $totalPembayaranSesudah = bcadd(

                    $totalPembayaranSebelum,

                    $nominalPembayaran,

                    2

                );


                $sisaHutangSesudah = bcsub(

                    $nominalHutang,

                    $totalPembayaranSesudah,

                    2

                );


                $statusPelunasan =

                    bccomp(
                        $sisaHutangSesudah,
                        '0',
                        2
                    ) === 0

                        ? 'lunas'

                        : 'dibayar_sebagian';


                /* =============================
                   SNAPSHOT SESUDAH PEMBAYARAN
                ============================= */

                $dataSesudah = array_merge(

                    $hutang->getAttributes(),

                    [

                        'total_pembayaran' =>
                            $totalPembayaranSesudah,

                        'sisa_hutang' =>
                            $sisaHutangSesudah,

                        'status_pelunasan' =>
                            $statusPelunasan,

                        'pembayaran_baru' =>
                            $pembayaran->getAttributes(),

                    ]

                );


                /* =============================
                   SIMPAN RIWAYAT AKTIVITAS
                ============================= */

                PembukuanHutangRiwayat::create([

                    'hutang_id' =>
                        $hutang->id,

                    'jenis_aktivitas' =>
                        'pembayaran',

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

            $pembayaranLama =
                PembukuanHutangPembayaran::query()

                    ->where(
                        'request_id',
                        $requestId
                    )

                    ->first();


            if (!$pembayaranLama) {

                throw $exception;

            }


            $this->verifikasiRequestPembayaranHutang(

                $pembayaranLama,

                (int) $hutangId,

                $requestHash,

                $userId

            );


            $hasil = 'sudah_tercatat';

        }


        /* =====================================
           05. REDIRECT DETAIL HUTANG
        ===================================== */

        return redirect()

            ->route(

                'pembukuan.data.hutang.show',

                ['hutangId' => $hutangId]

            )

            ->with(

                'success',

                $hasil === 'sudah_tercatat'

                    ? 'Pembayaran hutang sudah tercatat sebelumnya. Tidak ada pembayaran ganda.'

                    : 'Pembayaran hutang berhasil dicatat.'

            );

    }


    /* =========================================
       VERIFIKASI REQUEST PEMBAYARAN HUTANG
    ========================================= */

    private function verifikasiRequestPembayaranHutang(

        PembukuanHutangPembayaran $pembayaran,

        int $hutangId,

        string $requestHash,

        int $userId

    ): PembukuanHutangPembayaran
    {

        /* =====================================
           VALIDASI IDENTITAS REQUEST
        ===================================== */

        if (

            (int) $pembayaran->hutang_id
                !== $hutangId

            || (int) $pembayaran->user_id
                !== $userId

            || !is_string(
                $pembayaran->request_hash
            )

            || !hash_equals(

                $pembayaran->request_hash,

                $requestHash

            )

        ) {

            throw ValidationException::withMessages([

                'request_id' =>

                    'Identitas permintaan sudah digunakan untuk pembayaran hutang yang berbeda.',

            ]);

        }


        /* =====================================
           REQUEST PEMBAYARAN VALID
        ===================================== */

        return $pembayaran;

    }





    /* =========================================
       GENERATE VERSI DATA HUTANG
    ========================================= */

    private function generateVersiDataHutang(
        PembukuanHutang $hutang
    ): string
    {
        $atribut = $hutang->getAttributes();

        unset(
            $atribut['total_pembayaran'],
            $atribut['sisa_hutang'],
            $atribut['status_pelunasan'],
            $atribut['is_jatuh_tempo']
        );

        ksort($atribut);

        return hash(

            'sha256',

            json_encode(

                [
                    'data_hutang' => $atribut,

                    'riwayat_terakhir' => $hutang
                        ->riwayat()
                        ->max('id'),

                    'pembayaran_terakhir' => $hutang
                        ->pembayaran()
                        ->max('id'),

                ],

                JSON_THROW_ON_ERROR

            )

        );
    }
    /* =========================================
       VERIFIKASI REQUEST DATA HUTANG
    ========================================= */

    private function verifikasiRequestHutang(
        PembukuanHutang $hutang,
        string $requestHash,
        int $userId
    ): PembukuanHutang
    {
        if (

            (int) $hutang->user_id !== $userId

            || $hutang->sumber_pencatatan !== 'manual'

            || !is_string($hutang->request_hash)

            || !hash_equals(
                $hutang->request_hash,
                $requestHash
            )

        ) {

            throw ValidationException::withMessages([

                'request_id' =>
                    'Identitas permintaan sudah digunakan untuk data hutang yang berbeda.',

            ]);

        }

        return $hutang;
    }
    private function generateNomorHutang(
        string $tanggalHutang
    ): string
    {
        /* =========================================
           01. PASTIKAN DALAM TRANSAKSI DATABASE
        ========================================= */

        if (DB::transactionLevel() < 1) {

            throw new \LogicException(
                'Penomoran hutang harus dijalankan dalam transaksi database.'
            );
        }


        /* =========================================
           02. PERIODE PENOMORAN
        ========================================= */

        $tanggal = Carbon::createFromFormat(
            'Y-m-d',
            $tanggalHutang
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

        DB::table('nomor_urut_hutang')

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

        $nomorUrut = DB::table('nomor_urut_hutang')

            ->where('tahun', $tahun)

            ->where('bulan', $bulan)

            ->lockForUpdate()

            ->first();


        if (!$nomorUrut) {

            throw new \RuntimeException(
                'Nomor urut hutang tidak dapat disiapkan.'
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

        DB::table('nomor_urut_hutang')

            ->where('id', $nomorUrut->id)

            ->update([

                'nomor_terakhir' =>
                    $nomorBerikutnya,

                'updated_at' =>
                    now(),

            ]);


        /* =========================================
           08. FORMAT NOMOR HUTANG
        ========================================= */

        return sprintf(

            '%03d/HTG/%s/%04d',

            $nomorBerikutnya,

            $bulanRomawi[$bulan],

            $tahun

        );
    }
    private function jurnalAwalHutang($hutang): bool
    {
        return \App\Models\PembukuanTransaksi::where('sumber_kunci', 'hutang:'.$hutang->id.':buat')->where('status','aktif')->exists();
    }

    private function catatJurnalHutang($hutang, $bayar, int $akunId, $pengguna): void
    {
        $akun = PembukuanAkun::whereKey($akunId)->lockForUpdate()->first();
        if (!$akun || !$akun->is_active || !$akun->is_posting ||
            ($bayar ? !in_array((string)$akun->kode_akun, ['1110','1120'], true) : !in_array($akun->kelompok_akun, ['aset','beban'], true))) {
            throw ValidationException::withMessages([$bayar ? 'akun_bayar_id' : 'akun_lawan_id' => 'Akun lawan tidak sesuai atau tidak aktif.']);
        }
        $nominal = (string) ($bayar ? $bayar->nominal_pembayaran : $hutang->nominal_hutang);
        app(\App\Services\PembukuanJurnalService::class)->catat([
            'request_id' => (string) \Illuminate\Support\Str::uuid(),
            'jenis_transaksi' => 'penyesuaian',
            'tanggal_transaksi' => ($bayar ? $bayar->tanggal_pembayaran : $hutang->tanggal_hutang)->format('Y-m-d'),
            'nama_pihak' => $hutang->nama_kreditur,
            'uraian' => ($bayar ? 'Pembayaran hutang ' : 'Pencatatan hutang ').$hutang->nomor_hutang,
            'nomor_referensi' => $hutang->nomor_hutang,
        ], [
            ['akun_id' => $bayar ? $hutang->akun_id : $akunId, 'debit' => $nominal, 'kredit' => '0'],
            ['akun_id' => $bayar ? $akunId : $hutang->akun_id, 'debit' => '0', 'kredit' => $nominal],
        ], $pengguna, [
            'sumber_modul' => $bayar ? 'hutang_pembayaran' : 'hutang',
            'sumber_id' => $bayar ? $bayar->id : $hutang->id,
            'sumber_kunci' => $bayar ? 'hutang:'.$hutang->id.':bayar:'.$bayar->id : 'hutang:'.$hutang->id.':buat',
        ]);
    }
}