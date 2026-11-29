<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TandaTerima;
use App\Models\TandaTerimaDokumen;
use App\Models\MasterDokumen;
use App\Models\OrderPekerjaan;
use Illuminate\Support\Str;
use App\Models\TandaTerimaRiwayat;
use App\Models\NomorUrutTandaTerima;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\SerahTerimaDokumen;

class TandaTerimaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
{
    /* =========================================
       FILTER DASHBOARD
    ========================================= */

    $bulanSekarang = now()->month;
    $tahunSekarang = now()->year;

    $daftarBulan = [
        'semua' => 'Semua Bulan',
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $bulan = $request->query(
        'bulan',
        (string) $bulanSekarang
    );

    $tahun = $request->query(
        'tahun',
        (string) $tahunSekarang
    );

    $pencarian = $request->query('cari', '');

    /* =========================================
       VALIDASI FILTER
    ========================================= */

    if (
        !is_string($bulan) ||
        !array_key_exists($bulan, $daftarBulan)
    ) {
        $bulan = (string) $bulanSekarang;
    }

    if (
        !is_string($tahun) ||
        (
            $tahun !== 'semua' &&
            !preg_match('/^[0-9]{4}$/D', $tahun)
        )
    ) {
        $tahun = (string) $tahunSekarang;
    }

    $pencarian = is_string($pencarian)
        ? mb_substr(trim($pencarian), 0, 150)
        : '';

    /* =========================================
       DAFTAR TAHUN
    ========================================= */

    $daftarTahun = TandaTerima::query()
        ->selectRaw(
            'YEAR(tanggal_tanda_terima) as tahun'
        )
        ->distinct()
        ->pluck('tahun')
        ->push($tahunSekarang)
        ->unique()
        ->sortDesc()
        ->values();

    $daftarTahun->prepend('semua');

    if (!$daftarTahun->contains($tahun)) {
        $tahun = (string) $tahunSekarang;
    }

    
/* =========================================
   STATISTIK DASHBOARD
========================================= */

$totalTandaTerima = TandaTerima::query()
    ->count();

/* =========================================
   REKAP PENYERAHAN DOKUMEN AKTIF
========================================= */

$rekapPenyerahan = DB::table(
    'serah_terima_dokumen as std'
)
    ->join(
        'serah_terima as st',
        'st.id',
        '=',
        'std.serah_terima_id'
    )
    ->whereNull('std.deleted_at')
    ->whereNull('st.deleted_at')
    ->where('std.sumber_dokumen', 'tanda_terima')
    ->whereNotNull('std.tanda_terima_dokumen_id')
    ->groupBy('std.tanda_terima_dokumen_id')
    ->selectRaw(
        'std.tanda_terima_dokumen_id,
         SUM(std.jumlah) as jumlah_diserahkan'
    );

/* =========================================
   STATISTIK PENGUASAAN DOKUMEN
========================================= */

$statistikDokumen = DB::table(
    'tanda_terima_dokumen as ttd'
)
    ->join(
        'tanda_terima as tt',
        'tt.id',
        '=',
        'ttd.tanda_terima_id'
    )
    ->leftJoinSub(
        $rekapPenyerahan,
        'rekap',
        function ($join) {
            $join->on(
                'rekap.tanda_terima_dokumen_id',
                '=',
                'ttd.id'
            );
        }
    )
    ->whereNull('ttd.deleted_at')
    ->whereNull('tt.deleted_at')
    ->selectRaw('
        COUNT(ttd.id) as total_diterima,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(
                    rekap.jumlah_diserahkan, 0
                ) < ttd.jumlah
                THEN 1
                ELSE 0
            END
        ), 0) as total_dalam_penguasaan,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(
                    rekap.jumlah_diserahkan, 0
                ) >= ttd.jumlah
                THEN 1
                ELSE 0
            END
        ), 0) as total_diserahkan
    ')
    ->first();

/* =========================================
   NILAI STATISTIK DASHBOARD
========================================= */

$totalDokumenDiterima =
    (int) $statistikDokumen->total_diterima;

$totalDokumenDalamPenguasaan =
    (int) $statistikDokumen->total_dalam_penguasaan;

$totalDokumenDiserahkan =
    (int) $statistikDokumen->total_diserahkan;


    /* =========================================
   QUERY DAFTAR TANDA TERIMA
========================================= */

$queryTandaTerima = TandaTerima::query()
    ->with([
        'orderPekerjaan:id,nomor_order',
        'dokumen'
    ])
    ->withCount('dokumen');

    /* =========================================
       FILTER BULAN
    ========================================= */

    if ($bulan !== 'semua') {
        $queryTandaTerima->whereMonth(
            'tanggal_tanda_terima',
            (int) $bulan
        );
    }

    /* =========================================
       FILTER TAHUN
    ========================================= */

    if ($tahun !== 'semua') {
        $queryTandaTerima->whereYear(
            'tanggal_tanda_terima',
            (int) $tahun
        );
    }

    /* =========================================
       PENCARIAN
    ========================================= */

    if ($pencarian !== '') {

        $kataKunci = '%' . $pencarian . '%';

        $queryTandaTerima->where(
            function ($query) use ($kataKunci) {

                $query->where(
                    'nomor_tanda_terima',
                    'like',
                    $kataKunci
                )

                ->orWhere(
                    'nama_klien',
                    'like',
                    $kataKunci
                )

                ->orWhereHas(
                    'orderPekerjaan',
                    function ($queryOrder) use ($kataKunci) {

                        $queryOrder->where(
                            'nomor_order',
                            'like',
                            $kataKunci
                        );
                    }
                );
            }
        );
    }

    /* =========================================
       URUTAN DAN PAGINATION
    ========================================= */

    $daftarTandaTerima = $queryTandaTerima
        ->orderByDesc('tanggal_tanda_terima')
        ->orderByDesc('id')
        ->paginate(15)
        ->appends([
            'bulan' => $bulan,
            'tahun' => $tahun,
            'cari' => $pencarian,
        ]);
/* =========================================
   VERSI DATA TANDA TERIMA
========================================= */

$versiDataTandaTerima = [];

foreach ($daftarTandaTerima as $tandaTerima) {

    /*
     * Ambil atribut asli Tanda Terima.
     */

    $atributTandaTerima =
        $tandaTerima->getAttributes();


    /*
     * Keluarkan atribut tambahan
     * yang berasal dari withCount().
     */

    unset(
        $atributTandaTerima['dokumen_count']
    );


    /*
     * Bentuk snapshot rincian dokumen aktif.
     */

    $atributDokumen = $tandaTerima->dokumen
        ->map(function ($dokumen) {

            return $dokumen->getAttributes();

        })
        ->values()
        ->all();


    /*
     * Bentuk versi data SHA-256
     * dengan struktur yang sama
     * seperti method destroy().
     */

    $versiDataTandaTerima[$tandaTerima->id] = hash(

        'sha256',

        json_encode(

            [
                'tanda_terima' => $atributTandaTerima,

                'dokumen' => $atributDokumen,
            ],

            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR

        )

    );

}
    /* =========================================
   TAMPILKAN DASHBOARD
========================================= */

return view('order.tanda-terima.index', compact(
    'totalTandaTerima',
    'totalDokumenDiterima',
    'totalDokumenDalamPenguasaan',
    'totalDokumenDiserahkan',
    'daftarTandaTerima',
    'daftarBulan',
    'daftarTahun',
    'bulan',
    'tahun',
    'pencarian',
    'versiDataTandaTerima'
));
}


    /*
    |--------------------------------------------------------------------------
    | FORM BUAT TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    
public function create(Request $request)
{
    /* =========================================
       01. PENGGUNA AKTIF
    ========================================= */

    $user = $request->user();

    abort_unless($user, 403);


    /* =========================================
       02. INFORMASI TANDA TERIMA
    ========================================= */

    $tanggalTandaTerima = now()->toDateString();

    $requestId = (string) Str::uuid();

    $diterimaOleh = $user->name;


    /* =========================================
       03. DAFTAR ORDER PEKERJAAN
    ========================================= */

    $daftarOrder = OrderPekerjaan::query()

        ->select([
            'id',
            'nomor_order',
            'tanggal_order',
            'sumber_klien',
            'jenis_klien',
            'klien_id',
            'nama_klien',
            'kontak_klien',
            'alamat_klien',
            'status',
        ])

        ->orderByDesc('tanggal_order')

        ->orderByDesc('id')

        ->get();


    /* =========================================
       04. PILIHAN JENIS KLIEN
    ========================================= */

    $daftarJenisKlien = [

        'perorangan' => 'Perorangan',

        'badan_hukum' => 'Badan Hukum',

    ];


    /* =========================================
       05. PILIHAN JENIS DOKUMEN
    ========================================= */

    $daftarJenisDokumen = [

        'asli' => 'Asli',

        'fotokopi' => 'Fotokopi',

        'legalisir' => 'Legalisir',

        'salinan' => 'Salinan',

        'lainnya' => 'Lainnya',

    ];


    /* =========================================
       06. PILIHAN SATUAN DOKUMEN
    ========================================= */

    $daftarSatuanDokumen = [
    'lembar' => 'Lembar',
    'berkas' => 'Berkas',
    'buah' => 'Buah',
];


    /* =========================================
       07. TAMPILKAN FORMULIR
    ========================================= */

    return view('order.tanda-terima.create', compact(

        'tanggalTandaTerima',

        'requestId',

        'diterimaOleh',

        'daftarOrder',

        'daftarJenisKlien',

        'daftarJenisDokumen',

        'daftarSatuanDokumen'

    ));

}



    /*
    |--------------------------------------------------------------------------
    | SIMPAN TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    
public function store(Request $request)
{
    /* =========================================
       01. PENGGUNA AKTIF
    ========================================= */

    $user = $request->user();

    abort_unless($user, 403);


    /* =========================================
       02. DECODE RINCIAN DOKUMEN
    ========================================= */

    $dataDokumen = $request->input('dokumen');

    if (is_string($dataDokumen)) {

        $dataDokumen = json_decode(
            $dataDokumen,
            true
        );

    }

    $request->merge([
        'dokumen' => $dataDokumen,
    ]);


    /* =========================================
       03. VALIDASI DATA TANDA TERIMA
    ========================================= */

    $validated = $request->validate([

        'request_id' => [
            'required',
            'uuid',
        ],

        'tanggal_tanda_terima' => [
            'required',
            'date_format:Y-m-d',
        ],

        'sumber_penerimaan' => [
            'required',
            'in:dengan_order,tanpa_order',
        ],

        'sumber_klien' => [
            'required',
            'in:order,terdaftar,manual',
        ],

        'order_pekerjaan_id' => [
            'nullable',
            'required_if:sumber_klien,order',
            'integer',
            'min:1',
        ],

        'jenis_klien' => [
            'nullable',
            'required_if:sumber_klien,terdaftar,manual',
            'in:perorangan,badan_hukum',
        ],

        'klien_id' => [
            'nullable',
            'required_if:sumber_klien,terdaftar',
            'integer',
            'min:1',
        ],

        'nama_klien' => [
            'nullable',
            'required_if:sumber_klien,manual',
            'string',
            'max:255',
        ],

        'kontak_klien' => [
            'nullable',
            'string',
            'max:255',
        ],

        'alamat_klien' => [
            'nullable',
            'string',
            'max:5000',
        ],

        'diserahkan_oleh' => [
            'required',
            'string',
            'max:255',
        ],

        'diterima_oleh' => [
            'required',
            'string',
            'max:255',
        ],

        'keterangan' => [
            'nullable',
            'string',
            'max:10000',
        ],

        'dokumen' => [
            'required',
            'array',
            'min:1',
            'max:500',
        ],

        'dokumen.*' => [
            'required',
            'array',
        ],

        'dokumen.*.master_dokumen_id' => [
    'required',
    'integer',
    'min:1',
    'exists:master_dokumen,id',
],

'dokumen.*.nomor_dokumen' => [
    'nullable',
    'string',
    'max:255',
],

        'dokumen.*.atas_nama' => [
            'nullable',
            'string',
            'max:255',
        ],

        'dokumen.*.jenis_dokumen' => [
            'required',
            'in:asli,fotokopi,legalisir,salinan,lainnya',
        ],

        'dokumen.*.jumlah' => [
            'required',
            'integer',
            'min:1',
            'max:999999',
        ],

        'dokumen.*.satuan' => [
    'required',
    'in:lembar,berkas,buah',
],

        'dokumen.*.keterangan' => [
            'nullable',
            'string',
            'max:5000',
        ],

    ], [

        'request_id.required' =>
            'Identitas permintaan penyimpanan tidak tersedia.',

        'request_id.uuid' =>
            'Identitas permintaan penyimpanan tidak valid.',

        'tanggal_tanda_terima.required' =>
            'Tanggal Tanda Terima wajib diisi.',

        'tanggal_tanda_terima.date_format' =>
            'Format tanggal Tanda Terima tidak valid.',

        'order_pekerjaan_id.required_if' =>
            'Order Pekerjaan wajib dipilih.',

        'jenis_klien.required_if' =>
            'Jenis Klien wajib dipilih.',

        'klien_id.required_if' =>
            'Klien Terdaftar wajib dipilih.',

        'nama_klien.required_if' =>
            'Nama Klien wajib diisi.',

        'diserahkan_oleh.required' =>
            'Nama pihak yang menyerahkan dokumen wajib diisi.',

        'diterima_oleh.required' =>
            'Nama petugas penerima dokumen wajib diisi.',

        'dokumen.required' =>
            'Minimal satu item dokumen wajib ditambahkan.',

        'dokumen.min' =>
            'Minimal satu item dokumen wajib ditambahkan.',

        'dokumen.max' =>
            'Maksimal 500 item dokumen dalam satu Tanda Terima.',

        'dokumen.*.master_dokumen_id.required' =>
    'Nama dokumen wajib dipilih dari Master Dokumen.',

'dokumen.*.master_dokumen_id.integer' =>
    'Referensi Master Dokumen tidak valid.',

'dokumen.*.master_dokumen_id.min' =>
    'Referensi Master Dokumen tidak valid.',

'dokumen.*.master_dokumen_id.exists' =>
    'Master Dokumen yang dipilih tidak ditemukan.',

'dokumen.*.satuan.in' =>
    'Satuan dokumen harus Lembar, Berkas, atau Buah.',

        'dokumen.*.jenis_dokumen.required' =>
            'Jenis dokumen wajib dipilih.',

        'dokumen.*.jumlah.integer' =>
            'Jumlah dokumen harus berupa bilangan bulat.',

        'dokumen.*.jumlah.min' =>
            'Jumlah dokumen minimal 1.',

        'dokumen.*.satuan.required' =>
            'Satuan dokumen wajib dipilih.',

    ]);


    /* =========================================
       04. VALIDASI KONSISTENSI SUMBER KLIEN
    ========================================= */

    $denganOrder =
        $validated['sumber_penerimaan']
        === 'dengan_order';

    $sumberOrder =
        $validated['sumber_klien']
        === 'order';

    if ($denganOrder !== $sumberOrder) {

        throw ValidationException::withMessages([

            'sumber_klien' =>
                'Sumber penerimaan dan sumber Klien tidak sesuai.',

        ]);

    }

    if (
        !$denganOrder &&
        !empty($validated['order_pekerjaan_id'])
    ) {

        throw ValidationException::withMessages([

            'order_pekerjaan_id' =>
                'Tanda Terima tanpa Order tidak boleh memiliki referensi Order.',

        ]);

    }

    if (
        $validated['sumber_klien'] !== 'terdaftar' &&
        !empty($validated['klien_id'])
    ) {

        throw ValidationException::withMessages([

            'klien_id' =>
                'Referensi Klien tidak sesuai dengan sumber penerimaan.',

        ]);

    }


    /* =========================================
       05. NORMALISASI DATA
    ========================================= */

    $tanggal = Carbon::createFromFormat(
        '!Y-m-d',
        $validated['tanggal_tanda_terima']
    );

    $tahun = (int) $tanggal->format('Y');

    $bulan = (int) $tanggal->format('n');

    $requestId = strtolower(
        $validated['request_id']
    );


    /* =========================================
   06. NORMALISASI RINCIAN DOKUMEN
========================================= */

$daftarDokumen = [];

foreach (
    array_values($validated['dokumen'])
    as $index => $dokumen
) {

    $daftarDokumen[] = [

        'master_dokumen_id' =>
            (int) $dokumen['master_dokumen_id'],

        'nomor_dokumen' =>
            $this->normalisasiTeksTandaTerima(
                $dokumen['nomor_dokumen'] ?? null
            ),

        'atas_nama' =>
            $this->normalisasiTeksTandaTerima(
                $dokumen['atas_nama'] ?? null
            ),

        'jenis_dokumen' =>
            $dokumen['jenis_dokumen'],

        'jumlah' =>
            (int) $dokumen['jumlah'],

        'satuan' =>
            $dokumen['satuan'],

        'keterangan' =>
            $this->normalisasiTeksTandaTerima(
                $dokumen['keterangan'] ?? null
            ),

        'urutan' =>
            $index + 1,

    ];

}
/* =========================================
   IDENTITAS ISI PERMINTAAN
========================================= */

$fingerprint = $this->buatFingerprintTandaTerima(
    $validated,
    $daftarDokumen
);

    /* =========================================
       07. DATABASE TRANSACTION
    ========================================= */

    try {

    $hasil = DB::transaction(function () use (

        $validated,
        $user,
        $tanggal,
        $tahun,
        $bulan,
        $requestId,
        $daftarDokumen,
        $fingerprint

    ) {
        /* =====================================
           KUNCI PENGGUNA UNTUK SERIALISASI
           PERMINTAAN PENYIMPANAN
        ===================================== */

        $penggunaAktif = DB::table('users')

            ->where('id', $user->id)

            ->lockForUpdate()

            ->first();

        abort_unless($penggunaAktif, 403);


        /* =====================================
           08. PEMERIKSAAN REQUEST ID
        ===================================== */

        $tandaTerimaLama = TandaTerima::withTrashed()

    ->where('request_id', $requestId)

    ->lockForUpdate()

    ->first();

        if ($tandaTerimaLama) {

            if (
                (int) $tandaTerimaLama->user_id
                !== (int) $user->id
            ) {

                throw ValidationException::withMessages([

                    'request_id' =>
                        'Identitas permintaan penyimpanan tidak valid.',

                ]);

            }

            if ($tandaTerimaLama->trashed()) {

                throw ValidationException::withMessages([

                    'request_id' =>
                        'Tanda Terima dari permintaan ini telah dihapus.',

                ]);

            }

           /* =====================================
   VERIFIKASI ISI PERMINTAAN AWAL
===================================== */

$riwayatAwal = TandaTerimaRiwayat::query()

    ->where(
        'tanda_terima_id',
        $tandaTerimaLama->id
    )

    ->where('jenis_aktivitas', 'buat')

    ->orderBy('id')

    ->first();

$fingerprintAwal =
    $riwayatAwal?->data_sesudah['request_fingerprint']
    ?? null;

if (
    !is_string($fingerprintAwal) ||
    !hash_equals(
        $fingerprintAwal,
        $fingerprint
    )
) {

    throw ValidationException::withMessages([

        'request_id' =>
            'Identitas permintaan telah digunakan untuk data yang berbeda atau tidak dapat diverifikasi.',

    ]);

}

return [

    'tanda_terima' => $tandaTerimaLama,

    'duplikat' => true,

];

        }


        /* =====================================
           09. VERIFIKASI IDENTITAS KLIEN
        ===================================== */

        $identitas = $this->ambilIdentitasKlienTandaTerima(
            $validated
        );

/* =====================================
   09A. VERIFIKASI MASTER DOKUMEN
   DAN SNAPSHOT NAMA DOKUMEN
===================================== */

$daftarMasterId = collect($daftarDokumen)
    ->pluck('master_dokumen_id')
    ->unique()
    ->sort()
    ->values()
    ->all();

$referensiMasterDokumen = MasterDokumen::query()
    ->whereIn('id', $daftarMasterId)
    ->orderBy('id')
    ->lockForUpdate()
    ->get([
        'id',
        'nama_dokumen',
    ])
    ->keyBy('id');

$daftarDokumenSnapshot = [];

foreach ($daftarDokumen as $index => $dokumen) {

    $masterDokumen = $referensiMasterDokumen->get(
        $dokumen['master_dokumen_id']
    );

    if (!$masterDokumen) {

        throw ValidationException::withMessages([

            "dokumen.{$index}.master_dokumen_id" =>
                'Master Dokumen yang dipilih tidak ditemukan.',

        ]);

    }

    $daftarDokumenSnapshot[] = array_merge(
        $dokumen,
        [
            'nama_dokumen' =>
                $masterDokumen->nama_dokumen,
        ]
    );

}
        /* =====================================
           10. PENOMORAN OTOMATIS
        ===================================== */

        $nomorTandaTerima =
            $this->buatNomorTandaTerima(
                $tahun,
                $bulan
            );


        /* =====================================
           11. SIMPAN HEADER TANDA TERIMA
        ===================================== */

        $tandaTerima = TandaTerima::create([

            'order_pekerjaan_id' =>
                $identitas['order_pekerjaan_id'],

            'request_id' =>
                $requestId,

            'nomor_tanda_terima' =>
                $nomorTandaTerima,

            'tanggal_tanda_terima' =>
                $tanggal->toDateString(),

            'sumber_klien' =>
                $identitas['sumber_klien'],

            'jenis_klien' =>
                $identitas['jenis_klien'],

            'klien_id' =>
                $identitas['klien_id'],

            'nama_klien' =>
                $identitas['nama_klien'],

            'kontak_klien' =>
                $identitas['kontak_klien'],

            'alamat_klien' =>
                $identitas['alamat_klien'],

            'diserahkan_oleh' =>
                trim($validated['diserahkan_oleh']),

            'diterima_oleh' =>
                trim($validated['diterima_oleh']),

            'keterangan' =>
                $this->normalisasiTeksTandaTerima(
                    $validated['keterangan'] ?? null
                ),

            'user_id' =>
                $user->id,

        ]);


        /* =====================================
           12. SIMPAN RINCIAN DOKUMEN
        ===================================== */

        $tandaTerima->dokumen()->createMany(
    $daftarDokumenSnapshot
);


        /* =====================================
           13. AMBIL SNAPSHOT PENYIMPANAN
        ===================================== */

        $tandaTerima->load('dokumen');

        $dataSesudah = [

    'request_fingerprint' =>
        $fingerprint,

    'tanda_terima' =>
        $tandaTerima->getAttributes(),

            'dokumen' =>
                $tandaTerima->dokumen
                    ->map(function ($dokumen) {

                        return $dokumen->getAttributes();

                    })
                    ->values()
                    ->all(),

        ];


        /* =====================================
           14. SIMPAN RIWAYAT AKTIVITAS
        ===================================== */

        TandaTerimaRiwayat::create([

            'tanda_terima_id' =>
                $tandaTerima->id,

            'jenis_aktivitas' =>
                'buat',

            'data_sebelum' =>
                null,

            'data_sesudah' =>
                $dataSesudah,

            'alasan' =>
                null,

            'user_id' =>
                $user->id,

            'nama_pengguna' =>
                $penggunaAktif->name,

            'created_at' =>
                now(),

        ]);


        /* =====================================
           15. HASIL TRANSACTION
        ===================================== */

        return [

            'tanda_terima' => $tandaTerima,

            'duplikat' => false,

        ];

        }, 5);

} catch (UniqueConstraintViolationException $exception) {

    $requestSudahDigunakan = TandaTerima::withTrashed()

        ->where('request_id', $requestId)

        ->exists();

    if ($requestSudahDigunakan) {

        throw ValidationException::withMessages([

            'request_id' =>
                'Identitas permintaan sudah digunakan. Muat ulang halaman sebelum membuat Tanda Terima baru.',

        ]);

    }

    throw $exception;

}


    /* =========================================
       16. RESPONSE PENYIMPANAN
    ========================================= */

    $tandaTerima = $hasil['tanda_terima'];

    $pesan = $hasil['duplikat']

        ? 'Tanda Terima sudah tersimpan sebelumnya.'

        : 'Tanda Terima berhasil disimpan.';

    return response()->json([

        'success' => true,

        'message' => $pesan,

        'duplikat' => $hasil['duplikat'],

        'data' => [

            'id' =>
                $tandaTerima->id,

            'nomor_tanda_terima' =>
                $tandaTerima->nomor_tanda_terima,

        ],

        'redirect' => route(

            'order.tanda-terima.show',

            $tandaTerima->id

        ),

    ], $hasil['duplikat'] ? 200 : 201);

}



    /*
    |--------------------------------------------------------------------------
    | DETAIL TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    
public function show(int $tandaTerimaId)
{
    /* =========================================
       01. AMBIL DATA TANDA TERIMA
    ========================================= */

    $tandaTerima = TandaTerima::query()

        ->with([

            'orderPekerjaan:id,nomor_order',

            'dokumen',

            'pengguna:id,name',

            'riwayat',

        ])

        ->findOrFail($tandaTerimaId);


    /* =========================================
       02. JUMLAH ITEM DOKUMEN
    ========================================= */

    $totalItemDokumen =
        $tandaTerima->dokumen->count();

/* =========================================
   02A. STATUS PENGUASAAN DOKUMEN
========================================= */

$dataPenyerahan = DB::table('serah_terima_dokumen as std')

    ->join(
        'serah_terima as st',
        'st.id',
        '=',
        'std.serah_terima_id'
    )

    ->whereIn(
        'std.tanda_terima_dokumen_id',
        $tandaTerima->dokumen->pluck('id')
    )

    ->where('std.sumber_dokumen', 'tanda_terima')

    ->whereNull('std.deleted_at')

    ->whereNull('st.deleted_at')

    ->select([
        'std.tanda_terima_dokumen_id',
        'std.jumlah',
        'st.id as serah_terima_id',
        'st.nomor_serah_terima',
    ])

    ->orderBy('st.id')

    ->get()

    ->groupBy('tanda_terima_dokumen_id');


$statusPenguasaanDokumen = [];

foreach ($tandaTerima->dokumen as $dokumen) {

    $penyerahan = $dataPenyerahan->get(
        $dokumen->id,
        collect()
    );

    $jumlahDiterima = (int) $dokumen->jumlah;

    $jumlahDiserahkan = (int) $penyerahan->sum('jumlah');

    $sisaDokumen = $jumlahDiterima - $jumlahDiserahkan;

    $status = match (true) {

        $sisaDokumen < 0 => 'tidak_valid',

        $jumlahDiserahkan === 0 => 'dalam_penguasaan',

        $sisaDokumen === 0 => 'sudah_diserahkan',

        default => 'sebagian_diserahkan',

    };

    $statusPenguasaanDokumen[$dokumen->id] = [

        'jumlah_diterima' => $jumlahDiterima,

        'jumlah_diserahkan' => $jumlahDiserahkan,

        'sisa_dokumen' => $sisaDokumen,

        'status' => $status,

        'referensi' => $penyerahan
            ->unique('serah_terima_id')
            ->values(),

    ];

}
    /* =========================================
       03. LABEL SUMBER KLIEN
    ========================================= */

    $labelSumberKlien = match (
        $tandaTerima->sumber_klien
    ) {

        'order' =>
            'Order Pekerjaan',

        'terdaftar' =>
            'Klien Terdaftar',

        'manual' =>
            'Input Manual',

        default =>
            '-',

    };


    /* =========================================
       04. LABEL JENIS KLIEN
    ========================================= */

    $labelJenisKlien = match (
        $tandaTerima->jenis_klien
    ) {

        'perorangan' =>
            'Perorangan',

        'badan_hukum' =>
            'Badan Hukum',

        default =>
            '-',

    };
/* =========================================
   05. PENGOLAHAN RINCIAN RIWAYAT AKTIVITAS
========================================= */

$rincianRiwayat = [];

foreach ($tandaTerima->riwayat as $riwayat) {

    if ($riwayat->jenis_aktivitas !== 'edit') {

        continue;

    }

    $rincianRiwayat[$riwayat->id] =
        $this->olahRincianRiwayatTandaTerima(
            $riwayat
        );

}

    /* =========================================
   06. TAMPILKAN HALAMAN DETAIL
========================================= */

return view(

    'order.tanda-terima.show',

    compact(

        'tandaTerima',

        'totalItemDokumen',

        'labelSumberKlien',

        'labelJenisKlien',

        'rincianRiwayat',

        'statusPenguasaanDokumen'

    )

);
}


/*
|--------------------------------------------------------------------------
| FORM EDIT TANDA TERIMA
|--------------------------------------------------------------------------
*/

public function edit(
    Request $request,
    int $tandaTerimaId
) {
    /* =========================================
       01. PENGGUNA AKTIF
    ========================================= */

    $user = $request->user();

    abort_unless($user, 403);


    /* =========================================
       02. AMBIL DATA TANDA TERIMA
    ========================================= */

    $tandaTerima = TandaTerima::query()

        ->with([
            'orderPekerjaan',
            'dokumen',
        ])

        ->findOrFail($tandaTerimaId);


    /* =========================================
       03. INFORMASI TANDA TERIMA
    ========================================= */

    $tanggalTandaTerima =
        $tandaTerima->tanggal_tanda_terima
            ->format('Y-m-d');

    $nomorTandaTerima =
        $tandaTerima->nomor_tanda_terima;

    $diterimaOleh =
        $tandaTerima->diterima_oleh;


    /* =========================================
       04. BATAS TANGGAL PERUBAHAN
    ========================================= */

    $tanggalAwal =
        $tandaTerima->tanggal_tanda_terima->copy();

    $tanggalMinimum =
        $tanggalAwal->copy()
            ->startOfMonth()
            ->toDateString();

    $tanggalMaksimum =
        $tanggalAwal->copy()
            ->endOfMonth()
            ->toDateString();


    /* =========================================
       05. DAFTAR ORDER PEKERJAAN
    ========================================= */

    $daftarOrder = OrderPekerjaan::query()

        ->select([
            'id',
            'nomor_order',
            'tanggal_order',
            'sumber_klien',
            'jenis_klien',
            'klien_id',
            'nama_klien',
            'kontak_klien',
            'alamat_klien',
            'status',
        ])

        ->orderByDesc('tanggal_order')

        ->orderByDesc('id')

        ->get();


    /* =========================================
       06. PERTAHANKAN REFERENSI ORDER EXISTING
    ========================================= */

    if (
        $tandaTerima->orderPekerjaan &&
        !$daftarOrder->contains(
            'id',
            $tandaTerima->order_pekerjaan_id
        )
    ) {

        $daftarOrder->prepend(
            $tandaTerima->orderPekerjaan
        );

    }


    /* =========================================
       07. PILIHAN JENIS KLIEN
    ========================================= */

    $daftarJenisKlien = [

        'perorangan' => 'Perorangan',

        'badan_hukum' => 'Badan Hukum',

    ];


    /* =========================================
       08. PILIHAN JENIS DOKUMEN
    ========================================= */

    $daftarJenisDokumen = [

        'asli' => 'Asli',

        'fotokopi' => 'Fotokopi',

        'legalisir' => 'Legalisir',

        'salinan' => 'Salinan',

        'lainnya' => 'Lainnya',

    ];


    /* =========================================
       09. PILIHAN SATUAN DOKUMEN
    ========================================= */

    $daftarSatuanDokumen = [

        'lembar' => 'Lembar',

        'berkas' => 'Berkas',

        'buah' => 'Buah',

    ];


    /* =========================================
       10. DATA RINCIAN DOKUMEN EXISTING
    ========================================= */

    $daftarDokumen = $tandaTerima->dokumen

        ->map(function ($dokumen) {

            return [

                'id' =>
                    (int) $dokumen->id,

                'master_dokumen_id' =>
                    $dokumen->master_dokumen_id !== null
                        ? (int) $dokumen->master_dokumen_id
                        : null,

                'nama_dokumen' =>
                    $dokumen->nama_dokumen,

                'nomor_dokumen' =>
                    $dokumen->nomor_dokumen ?? '',

                'atas_nama' =>
                    $dokumen->atas_nama ?? '',

                'jenis_dokumen' =>
                    $dokumen->jenis_dokumen,

                'jumlah' =>
                    (int) $dokumen->jumlah,

                'satuan' =>
                    $dokumen->satuan,

                'keterangan' =>
                    $dokumen->keterangan ?? '',

                'urutan' =>
                    (int) $dokumen->urutan,

            ];

        })

        ->values()

        ->all();


    /* =========================================
       11. VERSI DATA TANDA TERIMA
    ========================================= */

    $versiData = hash(

        'sha256',

        json_encode(

            [

                'tanda_terima' =>
                    $tandaTerima->getAttributes(),

                'dokumen' =>
                    $tandaTerima->dokumen
                        ->map(function ($dokumen) {

                            return $dokumen->getAttributes();

                        })
                        ->values()
                        ->all(),

            ],

            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR

        )

    );


    /* =========================================
       12. DATA AWAL FORMULIR EDIT
    ========================================= */

    $dataAwal = [

        'id' =>
            (int) $tandaTerima->id,

        'nomor_tanda_terima' =>
            $nomorTandaTerima,

        'tanggal_tanda_terima' =>
            $tanggalTandaTerima,

        'sumber_penerimaan' =>
            $tandaTerima->order_pekerjaan_id
                ? 'dengan_order'
                : 'tanpa_order',

        'order_pekerjaan_id' =>
            $tandaTerima->order_pekerjaan_id,

        'sumber_klien' =>
            $tandaTerima->sumber_klien,

        'jenis_klien' =>
            $tandaTerima->jenis_klien,

        'klien_id' =>
            $tandaTerima->klien_id,

        'nama_klien' =>
            $tandaTerima->nama_klien,

        'kontak_klien' =>
            $tandaTerima->kontak_klien ?? '',

        'alamat_klien' =>
            $tandaTerima->alamat_klien ?? '',

        'diserahkan_oleh' =>
            $tandaTerima->diserahkan_oleh,

        'diterima_oleh' =>
            $tandaTerima->diterima_oleh,

        'keterangan' =>
            $tandaTerima->keterangan ?? '',

        'dokumen' =>
            $daftarDokumen,

    ];


    /* =========================================
       13. TAMPILKAN FORMULIR EDIT
    ========================================= */

    return view(

        'order.tanda-terima.edit',

        compact(

            'tandaTerima',

            'nomorTandaTerima',

            'tanggalTandaTerima',

            'tanggalMinimum',

            'tanggalMaksimum',

            'diterimaOleh',

            'daftarOrder',

            'daftarJenisKlien',

            'daftarJenisDokumen',

            'daftarSatuanDokumen',

            'daftarDokumen',

            'versiData',

            'dataAwal'

        )

    );

}

    /*
    |--------------------------------------------------------------------------
    | UPDATE TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    public function update(
    Request $request,
    int $tandaTerimaId
) {

    /* =========================================
       01. IDENTITAS PENGGUNA
    ========================================= */

    $pengguna = $request->user();

    abort_unless($pengguna, 403);


    /* =========================================
       02. NORMALISASI FORMAT REQUEST DOKUMEN
    ========================================= */

    if (is_string($request->input('dokumen'))) {

        $request->merge([

            'dokumen' => json_decode(
                $request->input('dokumen'),
                true
            ),

        ]);

    }


    /* =========================================
       03. VALIDASI REQUEST
    ========================================= */

    $validated = $request->validate([

        'versi_data' => [
            'required',
            'string',
            'regex:/^[a-f0-9]{64}$/i',
        ],

        'alasan' => [
            'required',
            'string',
            'max:5000',
        ],


        // DATA UTAMA TANDA TERIMA

        'tanggal_tanda_terima' => [
            'required',
            'date_format:Y-m-d',
        ],

        'sumber_penerimaan' => [
            'required',
            'in:dengan_order,tanpa_order',
        ],


        // IDENTITAS KLIEN DAN ORDER

        'sumber_klien' => [
            'required',
            'in:order,terdaftar,manual',
        ],

        'order_pekerjaan_id' => [
            'nullable',
            'required_if:sumber_klien,order',
            'integer',
            'min:1',
        ],

        'jenis_klien' => [
            'nullable',
            'required_if:sumber_klien,terdaftar,manual',
            'in:perorangan,badan_hukum',
        ],

        'klien_id' => [
            'nullable',
            'required_if:sumber_klien,terdaftar',
            'integer',
            'min:1',
        ],

        'nama_klien' => [
            'nullable',
            'required_if:sumber_klien,manual',
            'string',
            'max:255',
        ],

        'kontak_klien' => [
            'nullable',
            'string',
            'max:255',
        ],

        'alamat_klien' => [
            'nullable',
            'string',
            'max:5000',
        ],


        // INFORMASI PENYERAHAN

        'diserahkan_oleh' => [
            'required',
            'string',
            'max:255',
        ],

        'diterima_oleh' => [
            'required',
            'string',
            'max:255',
        ],

        'keterangan' => [
            'nullable',
            'string',
            'max:10000',
        ],


        // RINCIAN DOKUMEN

        'dokumen' => [
            'required',
            'array',
            'min:1',
            'max:500',
        ],

        'dokumen.*' => [
            'required',
            'array',
        ],

        'dokumen.*.id' => [
            'nullable',
            'integer',
            'min:1',
            'distinct',
        ],

        'dokumen.*.master_dokumen_id' => [
            'required',
            'integer',
            'min:1',
            'exists:master_dokumen,id',
        ],

        'dokumen.*.nomor_dokumen' => [
            'nullable',
            'string',
            'max:255',
        ],

        'dokumen.*.atas_nama' => [
            'nullable',
            'string',
            'max:255',
        ],

        'dokumen.*.jenis_dokumen' => [
            'required',
            'in:asli,fotokopi,legalisir,salinan,lainnya',
        ],

        'dokumen.*.jumlah' => [
            'required',
            'integer',
            'min:1',
            'max:999999',
        ],

        'dokumen.*.satuan' => [
            'required',
            'in:lembar,berkas,buah',
        ],

        'dokumen.*.keterangan' => [
            'nullable',
            'string',
            'max:5000',
        ],

    ]);

/* =========================================
   04. VALIDASI KONSISTENSI SUMBER PENERIMAAN
========================================= */

$denganOrder =
    $validated['sumber_penerimaan'] === 'dengan_order';

$sumberKlien =
    $validated['sumber_klien'];

if ($denganOrder !== ($sumberKlien === 'order')) {

    throw ValidationException::withMessages([

        'sumber_klien' =>
            'Sumber Klien tidak sesuai dengan sumber penerimaan Tanda Terima.',

    ]);

}

if (
    !$denganOrder &&
    !empty($validated['order_pekerjaan_id'])
) {

    throw ValidationException::withMessages([

        'order_pekerjaan_id' =>
            'Order Pekerjaan tidak boleh diisi apabila penerimaan dilakukan tanpa Order.',

    ]);

}

if (
    $sumberKlien !== 'terdaftar' &&
    !empty($validated['klien_id'])
) {

    throw ValidationException::withMessages([

        'klien_id' =>
            'ID Klien hanya boleh diisi apabila menggunakan Klien terdaftar.',

    ]);

}
/* =========================================
   05. NORMALISASI DATA UTAMA
========================================= */

$tanggalTandaTerima = Carbon::createFromFormat(
    '!Y-m-d',
    $validated['tanggal_tanda_terima']
);

$versiData = strtolower(
    trim($validated['versi_data'])
);

$alasan = trim($validated['alasan']);

if ($alasan === '') {

    throw ValidationException::withMessages([

        'alasan' =>
            'Alasan perubahan Tanda Terima wajib diisi.',

    ]);

}

$diserahkanOleh = trim(
    $validated['diserahkan_oleh']
);

$diterimaOleh = trim(
    $validated['diterima_oleh']
);

$keterangan = $this->normalisasiTeksTandaTerima(
    $validated['keterangan'] ?? null
);

if ($diserahkanOleh === '') {

    throw ValidationException::withMessages([

        'diserahkan_oleh' =>
            'Nama pihak yang menyerahkan dokumen wajib diisi.',

    ]);

}

if ($diterimaOleh === '') {

    throw ValidationException::withMessages([

        'diterima_oleh' =>
            'Nama pihak yang menerima dokumen wajib diisi.',

    ]);

}
/* =========================================
   06. NORMALISASI RINCIAN DOKUMEN
========================================= */

$daftarDokumen = [];

foreach (
    array_values($validated['dokumen'])
    as $index => $dokumen
) {

    $daftarDokumen[] = [

        'id' => isset($dokumen['id'])
            ? (int) $dokumen['id']
            : null,

        'master_dokumen_id' =>
            (int) $dokumen['master_dokumen_id'],

        'nomor_dokumen' =>
            $this->normalisasiTeksTandaTerima(
                $dokumen['nomor_dokumen'] ?? null
            ),

        'atas_nama' =>
            $this->normalisasiTeksTandaTerima(
                $dokumen['atas_nama'] ?? null
            ),

        'jenis_dokumen' =>
            $dokumen['jenis_dokumen'],

        'jumlah' =>
            (int) $dokumen['jumlah'],

        'satuan' =>
            $dokumen['satuan'],

        'keterangan' =>
            $this->normalisasiTeksTandaTerima(
                $dokumen['keterangan'] ?? null
            ),

        'urutan' =>
            $index + 1,

    ];

}
    /* =========================================
   07. DATABASE TRANSACTION
========================================= */

$hasil = DB::transaction(function () use (

    $tandaTerimaId,
    $pengguna,
    $validated,
    $denganOrder,
    $sumberKlien,
    $tanggalTandaTerima,
    $versiData,
    $alasan,
    $diserahkanOleh,
    $diterimaOleh,
    $keterangan,
    $daftarDokumen

) {
/* =========================================
   08. LOCK DATA EXISTING
========================================= */

$tandaTerima = TandaTerima::query()

    ->whereKey($tandaTerimaId)

    ->lockForUpdate()

    ->firstOrFail();


$daftarDokumenExisting = $tandaTerima

    ->dokumen()

    ->lockForUpdate()

    ->get();


$tandaTerima->setRelation(
    'dokumen',
    $daftarDokumenExisting
);
$tandaTerima->setRelation(
    'dokumen',
    $daftarDokumenExisting
);

/* =========================================
   PENGAMANAN RELASI SERAH TERIMA
========================================= */

$this->pastikanBelumDiserahkan($tandaTerimaId);

/* =========================================
   09. VERIFIKASI VERSI DATA
========================================= */

$versiDataExisting = hash(
    'sha256',

    json_encode([

        'tanda_terima' =>
            $tandaTerima->getAttributes(),

        'dokumen' =>
            $tandaTerima->dokumen

                ->map(function ($dokumen) {

                    return $dokumen->getAttributes();

                })

                ->values()

                ->all(),

    ],

        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_THROW_ON_ERROR

    )

);


if (!hash_equals(
    $versiDataExisting,
    $versiData
)) {

    abort(
        409,
        'Data Tanda Terima telah berubah sejak formulir dibuka.'
    );

}
/* =========================================
   10. VALIDASI PERIODE TANGGAL
========================================= */

$tanggalExisting =
    $tandaTerima->tanggal_tanda_terima;


if (

    (int) $tanggalTandaTerima->year !==
    (int) $tanggalExisting->year

    ||

    (int) $tanggalTandaTerima->month !==
    (int) $tanggalExisting->month

) {

    throw ValidationException::withMessages([

        'tanggal_tanda_terima' =>
            'Tanggal Tanda Terima harus berada dalam bulan dan tahun penomoran yang sama.',

    ]);

}
/* =========================================
   11. SNAPSHOT DATA SEBELUM PERUBAHAN
========================================= */

$dataSebelum = [

    'tanda_terima' =>
        $tandaTerima->getAttributes(),

    'dokumen' =>
        $daftarDokumenExisting

            ->map(function ($dokumen) {

                return $dokumen->getAttributes();

            })

            ->values()

            ->all(),

];
/* =========================================
   12. VALIDASI KEPEMILIKAN ID DOKUMEN
========================================= */

$dokumenExistingById =
    $daftarDokumenExisting->keyBy('id');


$idDokumenDipertahankan = [];


foreach ($daftarDokumen as $index => $dokumen) {

    if ($dokumen['id'] === null) {

        continue;

    }


    if (!$dokumenExistingById->has($dokumen['id'])) {

        throw ValidationException::withMessages([

            'dokumen.' . $index . '.id' =>
                'ID dokumen tidak ditemukan atau bukan milik Tanda Terima ini.',

        ]);

    }


    if (in_array(
        $dokumen['id'],
        $idDokumenDipertahankan,
        true
    )) {

        throw ValidationException::withMessages([

            'dokumen.' . $index . '.id' =>
                'ID dokumen tidak boleh digunakan lebih dari satu kali.',

        ]);

    }


    $idDokumenDipertahankan[] =
        $dokumen['id'];

}/* =========================================
   13. VALIDASI REFERENSI MASTER DOKUMEN
========================================= */

$daftarMasterDokumenId = collect($daftarDokumen)

    ->pluck('master_dokumen_id')

    ->unique()

    ->sort()

    ->values()

    ->all();


$masterDokumenById = MasterDokumen::query()

    ->whereIn('id', $daftarMasterDokumenId)

    ->orderBy('id')

    ->lockForUpdate()

    ->get([
        'id',
        'nama_dokumen',
    ])

    ->keyBy('id');


foreach ($daftarDokumen as $index => $dokumen) {

    if (!$masterDokumenById->has(
        $dokumen['master_dokumen_id']
    )) {

        throw ValidationException::withMessages([

            'dokumen.' . $index . '.master_dokumen_id' =>
                'Referensi Master Dokumen tidak ditemukan.',

        ]);

    }

}
/* =========================================
   14. PENENTUAN SNAPSHOT NAMA DOKUMEN
========================================= */

foreach ($daftarDokumen as $index => $dokumen) {

    $dokumenExisting = $dokumen['id'] !== null

        ? $dokumenExistingById->get($dokumen['id'])

        : null;


    $masterDokumenSama =

        $dokumenExisting !== null

        &&

        (int) $dokumenExisting->master_dokumen_id ===
        $dokumen['master_dokumen_id'];


    if ($masterDokumenSama) {

        $daftarDokumen[$index]['nama_dokumen'] =
            $dokumenExisting->nama_dokumen;

    } else {

        $daftarDokumen[$index]['nama_dokumen'] =
            $masterDokumenById

                ->get($dokumen['master_dokumen_id'])

                ->nama_dokumen;

    }

}
/* =========================================
   15. IDENTIFIKASI PERUBAHAN SUMBER KLIEN
========================================= */

$sumberKlienSama =
    $tandaTerima->sumber_klien === $sumberKlien;


$orderSama =

    $sumberKlienSama

    &&

    $sumberKlien === 'order'

    &&

    (int) $tandaTerima->order_pekerjaan_id ===
    (int) ($validated['order_pekerjaan_id'] ?? 0);


$klienTerdaftarSama =

    $sumberKlienSama

    &&

    $sumberKlien === 'terdaftar'

    &&

    $tandaTerima->jenis_klien ===
    ($validated['jenis_klien'] ?? null)

    &&

    (int) $tandaTerima->klien_id ===
    (int) ($validated['klien_id'] ?? 0);


$pertahankanIdentitasKlien =
    $orderSama || $klienTerdaftarSama;
    /* =========================================
   16. PENENTUAN SNAPSHOT IDENTITAS KLIEN
========================================= */

if ($pertahankanIdentitasKlien) {

    $identitasKlien = [

        'order_pekerjaan_id' =>
            $tandaTerima->order_pekerjaan_id,

        'sumber_klien' =>
            $tandaTerima->sumber_klien,

        'jenis_klien' =>
            $tandaTerima->jenis_klien,

        'klien_id' =>
            $tandaTerima->klien_id,

        'nama_klien' =>
            $tandaTerima->nama_klien,

        'kontak_klien' =>
            $tandaTerima->kontak_klien,

        'alamat_klien' =>
            $tandaTerima->alamat_klien,

    ];

} else {

    $identitasKlien =
        $this->ambilIdentitasKlienTandaTerima(
            $validated
        );

}


if (blank($identitasKlien['nama_klien'])) {

    throw ValidationException::withMessages([

        'nama_klien' =>
            'Identitas nama Klien Tanda Terima belum lengkap.',

    ]);

}
/* =========================================
   17. PERSIAPAN DATA UTAMA UPDATE
========================================= */

$dataUpdate = array_merge(

    $identitasKlien,

    [

        'tanggal_tanda_terima' =>
            $tanggalTandaTerima->toDateString(),

        'diserahkan_oleh' =>
            $diserahkanOleh,

        'diterima_oleh' =>
            $diterimaOleh,

        'keterangan' =>
            $keterangan,

    ]

);
/* =========================================
   18. DETEKSI PERUBAHAN DATA UTAMA
========================================= */

$dataUtamaBerubah = false;


$kolomId = [

    'order_pekerjaan_id',

    'klien_id',

];


foreach ($dataUpdate as $kolom => $nilaiBaru) {

    $nilaiExisting = $tandaTerima->{$kolom};


    if ($kolom === 'tanggal_tanda_terima') {

        $nilaiExisting =
            $tandaTerima

                ->tanggal_tanda_terima

                ->toDateString();

    } elseif (in_array($kolom, $kolomId, true)) {

        $nilaiExisting = $nilaiExisting === null

            ? null

            : (int) $nilaiExisting;


        $nilaiBaru = $nilaiBaru === null

            ? null

            : (int) $nilaiBaru;

    } else {

        $nilaiExisting =
            $this->normalisasiTeksTandaTerima(
                $nilaiExisting
            );


        $nilaiBaru =
            $this->normalisasiTeksTandaTerima(
                $nilaiBaru
            );

    }


    if ($nilaiExisting !== $nilaiBaru) {

        $dataUtamaBerubah = true;

        break;

    }

}
/* =========================================
   19. DETEKSI PERUBAHAN RINCIAN DOKUMEN
========================================= */

$dokumenBerubah =

    $daftarDokumenExisting->count() !==
    count($daftarDokumen);


$kolomPembandingDokumen = [

    'master_dokumen_id',

    'nama_dokumen',

    'nomor_dokumen',

    'atas_nama',

    'jenis_dokumen',

    'jumlah',

    'satuan',

    'keterangan',

    'urutan',

];


$kolomNumerikDokumen = [

    'master_dokumen_id',

    'jumlah',

    'urutan',

];


if (!$dokumenBerubah) {

    foreach ($daftarDokumen as $dokumen) {

        if ($dokumen['id'] === null) {

            $dokumenBerubah = true;

            break;

        }


        $dokumenExisting =
            $dokumenExistingById->get(
                $dokumen['id']
            );


        foreach (
            $kolomPembandingDokumen
            as $kolom
        ) {

            $nilaiExisting =
                $dokumenExisting->{$kolom};


            $nilaiBaru =
                $dokumen[$kolom];


            if (in_array(
                $kolom,
                $kolomNumerikDokumen,
                true
            )) {

                $nilaiExisting = $nilaiExisting === null

                    ? null

                    : (int) $nilaiExisting;


                $nilaiBaru = $nilaiBaru === null

                    ? null

                    : (int) $nilaiBaru;

            } else {

                $nilaiExisting =
                    $this->normalisasiTeksTandaTerima(
                        $nilaiExisting
                    );


                $nilaiBaru =
                    $this->normalisasiTeksTandaTerima(
                        $nilaiBaru
                    );

            }


            if ($nilaiExisting !== $nilaiBaru) {

                $dokumenBerubah = true;

                break 2;

            }

        }

    }

}
/* =========================================
   20. PENOLAKAN UPDATE TANPA PERUBAHAN
========================================= */

if (!$dataUtamaBerubah && !$dokumenBerubah) {

    throw ValidationException::withMessages([

        'perubahan' =>
            'Belum terdapat perubahan data Tanda Terima.',

    ]);

}
/* =========================================
   21. UPDATE DATA UTAMA TANDA TERIMA
========================================= */

if ($dataUtamaBerubah) {

    $tandaTerima->fill($dataUpdate);

    if (!$tandaTerima->save()) {

        throw new \RuntimeException(
            'Gagal memperbarui data utama Tanda Terima.'
        );

    }

} elseif ($dokumenBerubah) {

    if (!$tandaTerima->touch()) {

        throw new \RuntimeException(
            'Gagal memperbarui waktu perubahan Tanda Terima.'
        );

    }

}
/* =========================================
   22. UPDATE DAN TAMBAH RINCIAN DOKUMEN
========================================= */

if ($dokumenBerubah) {

    foreach ($daftarDokumen as $dokumen) {

        $dataRincianDokumen = [

            'master_dokumen_id' =>
                $dokumen['master_dokumen_id'],

            'nama_dokumen' =>
                $dokumen['nama_dokumen'],

            'nomor_dokumen' =>
                $dokumen['nomor_dokumen'],

            'atas_nama' =>
                $dokumen['atas_nama'],

            'jenis_dokumen' =>
                $dokumen['jenis_dokumen'],

            'jumlah' =>
                $dokumen['jumlah'],

            'satuan' =>
                $dokumen['satuan'],

            'keterangan' =>
                $dokumen['keterangan'],

            'urutan' =>
                $dokumen['urutan'],

        ];


        /* =====================================
           DOKUMEN EXISTING
        ===================================== */

        if ($dokumen['id'] !== null) {

            $dokumenExisting =
                $dokumenExistingById->get(
                    $dokumen['id']
                );


            $dokumenExisting->fill(
                $dataRincianDokumen
            );


            if ($dokumenExisting->isDirty()) {

                if (!$dokumenExisting->save()) {

                    throw new \RuntimeException(
                        'Gagal memperbarui rincian dokumen Tanda Terima.'
                    );

                }

            }

        } else {

            /* =================================
               DOKUMEN BARU
            ================================= */

            $dokumenBaru =
                $tandaTerima->dokumen()->make(
                    $dataRincianDokumen
                );


            if (!$dokumenBaru->save()) {

                throw new \RuntimeException(
                    'Gagal menambahkan rincian dokumen Tanda Terima.'
                );

            }

        }

    }

}
/* =========================================
   23. SOFT DELETE RINCIAN DOKUMEN
========================================= */

if ($dokumenBerubah) {

    foreach ($daftarDokumenExisting as $dokumenExisting) {

        if (in_array(

            (int) $dokumenExisting->id,

            $idDokumenDipertahankan,

            true

        )) {

            continue;

        }


        if (!$dokumenExisting->delete()) {

            throw new \RuntimeException(
                'Gagal menghapus rincian dokumen Tanda Terima.'
            );

        }

    }

}
/* =========================================
   24. MUAT ULANG DATA TANDA TERIMA
========================================= */

$tandaTerima->refresh();

$tandaTerima->load('dokumen');
/* =========================================
   25. SNAPSHOT DATA SESUDAH PERUBAHAN
========================================= */

$dataSesudah = [

    'tanda_terima' =>
        $tandaTerima->getAttributes(),

    'dokumen' =>
        $tandaTerima->dokumen

            ->map(function ($dokumen) {

                return $dokumen->getAttributes();

            })

            ->values()

            ->all(),

];
/* =========================================
   26. PENCATATAN RIWAYAT AKTIVITAS EDIT
========================================= */

$riwayat = new TandaTerimaRiwayat();


$riwayat->fill([

    'tanda_terima_id' =>
        $tandaTerima->id,

    'jenis_aktivitas' =>
        'edit',

    'data_sebelum' =>
        $dataSebelum,

    'data_sesudah' =>
        $dataSesudah,

    'alasan' =>
        $alasan,

    'user_id' =>
        $pengguna->id,

    'nama_pengguna' =>
        $pengguna->name,

    'created_at' =>
        now(),

]);


if (!$riwayat->save()) {

    throw new \RuntimeException(
        'Gagal menyimpan riwayat perubahan Tanda Terima.'
    );

}

        /* =========================================
       27. HASIL DATABASE TRANSACTION
    ========================================= */

    return [

        'id' =>
            $tandaTerima->id,

        'nomor_tanda_terima' =>
            $tandaTerima->nomor_tanda_terima,

    ];

}, 5);
/* =========================================
   28. RESPONSE JSON UPDATE TANDA TERIMA
========================================= */

return response()->json([

    'success' => true,

    'message' =>
        'Perubahan Tanda Terima berhasil disimpan.',

    'data' => [

        'id' =>
            $hasil['id'],

        'nomor_tanda_terima' =>
            $hasil['nomor_tanda_terima'],

    ],

    'redirect' =>
        route(
            'order.tanda-terima.show',
            $hasil['id']
        ),

], 200);
}


    /*
    |--------------------------------------------------------------------------
    | HAPUS TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    public function destroy(
    Request $request,
    int $tandaTerimaId
) {
    /*
    |--------------------------------------------------------------------------
    | 01. IDENTIFIKASI PENGGUNA
    |--------------------------------------------------------------------------
    */

    $pengguna = $request->user();

    abort_unless($pengguna, 403);


    /*
    |--------------------------------------------------------------------------
    | 02. VALIDASI REQUEST PENGHAPUSAN
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate(
        [
            'versi_data' => [
                'required',
                'string',
                'regex:/^[a-fA-F0-9]{64}$/D',
            ],

            'alasan' => [
                'required',
                'string',
                'max:5000',
            ],
        ],
        [
            'versi_data.required' =>
                'Versi data Tanda Terima wajib tersedia.',

            'versi_data.regex' =>
                'Versi data Tanda Terima tidak valid.',

            'alasan.required' =>
                'Alasan penghapusan Tanda Terima wajib diisi.',

            'alasan.string' =>
                'Alasan penghapusan harus berupa teks.',

            'alasan.max' =>
                'Alasan penghapusan maksimal 5000 karakter.',
        ]
    );

    /*
    |--------------------------------------------------------------------------
    | 03. NORMALISASI ALASAN DAN VERSI DATA
    |--------------------------------------------------------------------------
    */

    $alasan = trim($validated['alasan']);

    $versiData = strtolower(
        trim($validated['versi_data'])
    );

    if ($alasan === '') {
        throw ValidationException::withMessages([
            'alasan' =>
                'Alasan penghapusan Tanda Terima wajib diisi.',
        ]);
    }
        /*
    |--------------------------------------------------------------------------
    | 04. DATABASE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $hasil = DB::transaction(function () use (
        $tandaTerimaId,
        $pengguna,
        $alasan,
        $versiData
    ) {

        /*
        |--------------------------------------------------------------------------
        | 05. PENGAMBILAN DAN PENGUNCIAN DATA UTAMA
        |--------------------------------------------------------------------------
        */

        $tandaTerima = TandaTerima::query()

            ->lockForUpdate()

            ->findOrFail($tandaTerimaId);


        /*
        |--------------------------------------------------------------------------
        | 06. PENGAMBILAN DAN PENGUNCIAN RINCIAN DOKUMEN
        |--------------------------------------------------------------------------
        */

        $daftarDokumen = $tandaTerima->dokumen()

            ->lockForUpdate()

            ->get();

                $tandaTerima->setRelation(
            'dokumen',
            $daftarDokumen
        );

        /*
        |--------------------------------------------------------------------------
        | PENGAMANAN RELASI SERAH TERIMA
        |--------------------------------------------------------------------------
        */

        $this->pastikanBelumDiserahkan($tandaTerimaId);

        /*
        |--------------------------------------------------------------------------
        | 07. PEMERIKSAAN VERSI DATA
        |--------------------------------------------------------------------------
        */

        $versiDataAktual = hash(
            'sha256',
            json_encode(
                [
                    'tanda_terima' =>
                        $tandaTerima->getAttributes(),

                    'dokumen' =>
                        $daftarDokumen->map(
                            function ($dokumen) {
                                return $dokumen->getAttributes();
                            }
                        )->values()->all(),
                ],
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES |
                JSON_THROW_ON_ERROR
            )
        );

        if (!hash_equals($versiDataAktual, $versiData)) {

            abort(
                409,
                'Data Tanda Terima telah berubah. '
                . 'Muat ulang halaman sebelum melakukan penghapusan.'
            );

        }
        /*
        |--------------------------------------------------------------------------
        | 08. SNAPSHOT SEBELUM PENGHAPUSAN
        |--------------------------------------------------------------------------
        */

        $dataSebelum = [
            'tanda_terima' =>
                $tandaTerima->getAttributes(),

            'dokumen' =>
                $daftarDokumen->map(
                    function ($dokumen) {
                        return $dokumen->getAttributes();
                    }
                )->values()->all(),
        ];
                /*
        |--------------------------------------------------------------------------
        | 09. SOFT DELETE RINCIAN DOKUMEN
        |--------------------------------------------------------------------------
        */

        foreach ($daftarDokumen as $dokumen) {

            if (!$dokumen->delete()) {

                throw new \RuntimeException(
                    'Gagal menghapus rincian dokumen Tanda Terima.'
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 10. SOFT DELETE DATA UTAMA TANDA TERIMA
        |--------------------------------------------------------------------------
        */

        if (!$tandaTerima->delete()) {

            throw new \RuntimeException(
                'Gagal menghapus data utama Tanda Terima.'
            );

        }
                /*
        |--------------------------------------------------------------------------
        | 11. SNAPSHOT SESUDAH PENGHAPUSAN
        |--------------------------------------------------------------------------
        */

        $dataSesudah = [
            'tanda_terima' =>
                $tandaTerima->getAttributes(),

            'dokumen' =>
                $daftarDokumen->map(
                    function ($dokumen) {
                        return $dokumen->getAttributes();
                    }
                )->values()->all(),
        ];
                /*
        |--------------------------------------------------------------------------
        | 12. PENYIMPANAN RIWAYAT PENGHAPUSAN
        |--------------------------------------------------------------------------
        */

        $riwayat = new TandaTerimaRiwayat();

        $riwayat->fill([
            'tanda_terima_id' =>
                $tandaTerima->id,

            'jenis_aktivitas' =>
                'hapus',

            'data_sebelum' =>
                $dataSebelum,

            'data_sesudah' =>
                $dataSesudah,

            'alasan' =>
                $alasan,

            'user_id' =>
                $pengguna->id,

            'nama_pengguna' =>
                $pengguna->name,

            'created_at' =>
                now(),
        ]);

        if (!$riwayat->save()) {

            throw new \RuntimeException(
                'Gagal menyimpan riwayat penghapusan Tanda Terima.'
            );

        }
                /*
        |--------------------------------------------------------------------------
        | 13. PENGEMBALIAN HASIL TRANSAKSI
        |--------------------------------------------------------------------------
        */

        return [
            'id' =>
                $tandaTerima->id,

            'nomor_tanda_terima' =>
                $tandaTerima->nomor_tanda_terima,
        ];

    }, 5);


    /*
    |--------------------------------------------------------------------------
    | 14. RESPONSE JSON
    |--------------------------------------------------------------------------
    */

    return response()->json([
        'success' => true,

        'message' =>
            'Tanda Terima berhasil dihapus.',

        'data' => [
            'id' =>
                $hasil['id'],

            'nomor_tanda_terima' =>
                $hasil['nomor_tanda_terima'],
        ],

        'redirect' =>
            route('order.tanda-terima'),

    ], 200);
}


    /*
    |--------------------------------------------------------------------------
    | PREVIEW TANDA TERIMA
    |--------------------------------------------------------------------------
    */

    public function preview(int $tandaTerimaId)
{
    // =========================================
    // 01. AMBIL DATA DOKUMEN TANDA TERIMA
    // =========================================

    $data = $this->dataDokumenTandaTerima(
        $tandaTerimaId
    );


    // =========================================
    // 02. TAMPILKAN HALAMAN PREVIEW
    // =========================================

    return view(
        'order.tanda-terima.preview',
        $data
    );
}


    /*
    |--------------------------------------------------------------------------
    | UNDUH PDF TANDA TERIMA
    |--------------------------------------------------------------------------
    */

   
public function downloadPdf(int $tandaTerimaId)
{
    // =========================================
    // 01. AMBIL DATA DOKUMEN TANDA TERIMA
    // =========================================

    $data = $this->dataDokumenTandaTerima(
        $tandaTerimaId
    );


    // =========================================
    // 02. SIAPKAN NAMA FILE PDF
    // =========================================

    $nomorFile = str_replace(
        ['/', '\\'],
        '-',
        $data['tandaTerima']->nomor_tanda_terima
    );

    $namaFile = 'Tanda-Terima-'
        . $nomorFile
        . '.pdf';


    // =========================================
    // 03. GENERATE DOKUMEN PDF
    // =========================================

    $pdf = Pdf::loadView(
        'order.tanda-terima.pdf',
        $data
    )->setPaper('a4', 'portrait');


    // =========================================
    // 04. RENDER DOKUMEN PDF
    // =========================================

    $pdf->render();


    // =========================================
    // 05. AMBIL CANVAS DOMPDF
    // =========================================

    $dompdf = $pdf->getDomPDF();

    $canvas = $dompdf->getCanvas();


    // =========================================
    // 06. TAMBAHKAN NOMOR HALAMAN
    // =========================================

    $canvas->page_script(
        function (
            $pageNumber,
            $pageCount,
            $canvas,
            $fontMetrics
        ) {
            $font = $fontMetrics->getFont(
                'Helvetica',
                'normal'
            );

            $fontSize = 8;

            $teks = 'Halaman '
                . $pageNumber
                . ' dari '
                . $pageCount;

            $lebarTeks = $fontMetrics->getTextWidth(
                $teks,
                $font,
                $fontSize
            );

            $marginKanan = 15 * 72 / 25.4;

            $posisiX = $canvas->get_width()
                - $marginKanan
                - $lebarTeks;

            $posisiY = $canvas->get_height() - 25;

            $canvas->text(
                $posisiX,
                $posisiY,
                $teks,
                $font,
                $fontSize,
                [0.39, 0.45, 0.55]
            );
        }
    );


    // =========================================
    // 07. UNDUH FILE PDF
    // =========================================

    return $pdf->download($namaFile);
}

    /* =========================================
   DATA DOKUMEN TANDA TERIMA
   PREVIEW, PDF DAN CETAK
========================================= */

private function dataDokumenTandaTerima(
    int $tandaTerimaId
): array
{
    // =========================================
    // 01. AMBIL DATA TANDA TERIMA AKTIF
    // =========================================

    $tandaTerima = TandaTerima::query()
        ->with([
            'orderPekerjaan:id,nomor_order',
            'dokumen',
        ])
        ->findOrFail($tandaTerimaId);


    // =========================================
    // 02. AMBIL PROFIL PENERBIT DOKUMEN
    // =========================================

    $profile = DB::table('notary_ppat_profiles')
        ->where('id', 1)
        ->select(
            'id',
            'nama_lengkap',
            'gelar_depan',
            'gelar_belakang',
            'alamat_kantor',
            'kantor_rt',
            'kantor_rw',
            'kantor_kode_pos',
            'telepon_kantor',
            'email_kantor',
            'kantor_regency_id',
            'notaris_regency_id',
            'ppat_regency_id'
        )
        ->first();


    // =========================================
    // 03. VALIDASI PROFIL PENERBIT
    // =========================================

    abort_if(
        !$profile
            || blank($profile->nama_lengkap)
            || blank($profile->alamat_kantor),
        422,
        'Profil penerbit Tanda Terima belum lengkap.'
    );


    // =========================================
    // 04. SUSUN NAMA NOTARIS DAN GELAR
    // =========================================

    $namaNotaris = trim(implode(' ', array_filter([
        $profile->gelar_depan,
        $profile->nama_lengkap,
        $profile->gelar_belakang,
    ])));


    // =========================================
    // 05. AMBIL WILAYAH KANTOR
    // =========================================

    $wilayahKantor = DB::table('regencies')
        ->where('id', $profile->kantor_regency_id)
        ->value('name');

    $wilayahNotaris = DB::table('regencies')
        ->where('id', $profile->notaris_regency_id)
        ->value('name');

    $wilayahPpat = DB::table('regencies')
        ->where('id', $profile->ppat_regency_id)
        ->value('name');


    // =========================================
    // 06. SIAPKAN IDENTITAS DOKUMEN
    // =========================================

    $nomorOrder = $tandaTerima
        ->orderPekerjaan
        ?->nomor_order;

    $tanggalTandaTerima = Carbon::parse(
        $tandaTerima->tanggal_tanda_terima
    )->locale('id')->translatedFormat('d F Y');


    // =========================================
    // 07. SIAPKAN RINCIAN DOKUMEN
    // =========================================

    $daftarDokumen = $tandaTerima->dokumen;

    $jumlahItemDokumen = $daftarDokumen->count();


    // =========================================
    // 08. KEMBALIKAN DATA DOKUMEN
    // =========================================

    return compact(
        'tandaTerima',
        'profile',
        'namaNotaris',
        'wilayahKantor',
        'wilayahNotaris',
        'wilayahPpat',
        'nomorOrder',
        'tanggalTandaTerima',
        'daftarDokumen',
        'jumlahItemDokumen'
    );
}
    /*
|--------------------------------------------------------------------------
| NORMALISASI TEKS TANDA TERIMA
|--------------------------------------------------------------------------
*/
/* =========================================
   ATRIBUT RIWAYAT DATA UTAMA TANDA TERIMA
========================================= */

private function atributRiwayatDataUtamaTandaTerima(): array
{
    return [

        'tanggal_tanda_terima' =>
            'Tanggal Tanda Terima',

        'order_pekerjaan_id' =>
            'Referensi Order Pekerjaan',

        'sumber_klien' =>
            'Sumber Klien',

        'jenis_klien' =>
            'Jenis Klien',

        'klien_id' =>
            'Referensi Klien',

        'nama_klien' =>
            'Nama Klien / Perusahaan',

        'kontak_klien' =>
            'Nomor Kontak',

        'alamat_klien' =>
            'Alamat Klien',

        'diserahkan_oleh' =>
            'Diserahkan Oleh',

        'diterima_oleh' =>
            'Diterima Oleh',

        'keterangan' =>
            'Keterangan Tanda Terima',

    ];
}


/* =========================================
   ATRIBUT RIWAYAT RINCIAN DOKUMEN
========================================= */

private function atributRiwayatDokumenTandaTerima(): array
{
    return [

        'master_dokumen_id' =>
            'Referensi Master Dokumen',

        'nama_dokumen' =>
            'Nama Dokumen',

        'nomor_dokumen' =>
            'Nomor Dokumen',

        'atas_nama' =>
            'Atas Nama',

        'jenis_dokumen' =>
            'Jenis Dokumen',

        'jumlah' =>
            'Jumlah',

        'satuan' =>
            'Satuan',

        'keterangan' =>
            'Keterangan',

        'urutan' =>
            'Urutan Dokumen',

    ];
}
/* =========================================
   NORMALISASI NILAI PEMBANDING RIWAYAT
   TANDA TERIMA
========================================= */

private function normalisasiNilaiRiwayatTandaTerima(
    string $kolom,
    mixed $nilai
): mixed
{
    /* =========================================
       01. NORMALISASI NILAI KOSONG
    ========================================= */

    if ($nilai === null) {

        return null;

    }

    if (is_string($nilai)) {

        $nilai = trim($nilai);

        if ($nilai === '') {

            return null;

        }

    }


    /* =========================================
       02. ATRIBUT NUMERIK
    ========================================= */

    $kolomNumerik = [

        'order_pekerjaan_id',

        'klien_id',

        'master_dokumen_id',

        'jumlah',

        'urutan',

    ];


    /* =========================================
       03. NORMALISASI NILAI NUMERIK
    ========================================= */

    if (in_array($kolom, $kolomNumerik, true)) {

        if (
            is_int($nilai)
            || (
                is_string($nilai)
                && preg_match('/^\d+$/D', $nilai)
            )
        ) {

            return (int) $nilai;

        }

        return $nilai;

    }


    /* =========================================
       04. NORMALISASI NILAI TEKS
    ========================================= */

    if (is_scalar($nilai)) {

        return $this->normalisasiTeksTandaTerima(
            (string) $nilai
        );

    }


    /* =========================================
       05. PERTAHANKAN NILAI LAINNYA
    ========================================= */

    return $nilai;

}
/* =========================================
   PERBANDINGAN ATRIBUT SNAPSHOT RIWAYAT
   TANDA TERIMA
========================================= */

private function bandingkanAtributRiwayatTandaTerima(
    array $dataSebelum,
    array $dataSesudah,
    array $daftarAtribut
): array
{
    /* =========================================
       01. PERSIAPAN HASIL PERBANDINGAN
    ========================================= */

    $hasilPerubahan = [];


    /* =========================================
       02. PERULANGAN ATRIBUT
    ========================================= */

    foreach ($daftarAtribut as $kolom => $label) {

        $nilaiSebelum =
            $dataSebelum[$kolom] ?? null;

        $nilaiSesudah =
            $dataSesudah[$kolom] ?? null;


        /* =====================================
           03. NORMALISASI NILAI PEMBANDING
        ===================================== */

        $pembandingSebelum =
            $this->normalisasiNilaiRiwayatTandaTerima(
                $kolom,
                $nilaiSebelum
            );

        $pembandingSesudah =
            $this->normalisasiNilaiRiwayatTandaTerima(
                $kolom,
                $nilaiSesudah
            );


        /* =====================================
           04. ABAIKAN ATRIBUT YANG TIDAK BERUBAH
        ===================================== */

        if ($pembandingSebelum === $pembandingSesudah) {

            continue;

        }


        /* =====================================
           05. CATAT ATRIBUT YANG BERUBAH
        ===================================== */

        $hasilPerubahan[] = [

            'kolom' =>
                $kolom,

            'label' =>
                $label,

            'sebelum' =>
                $nilaiSebelum,

            'sesudah' =>
                $nilaiSesudah,

        ];

    }


    /* =========================================
       06. KEMBALIKAN HASIL PERBANDINGAN
    ========================================= */

    return $hasilPerubahan;

}
/* =========================================
   PERBANDINGAN DATA UTAMA RIWAYAT
   TANDA TERIMA
========================================= */

private function bandingkanDataUtamaRiwayatTandaTerima(
    array $dataSebelum,
    array $dataSesudah
): array
{
    /* =========================================
       01. DAFTAR ATRIBUT DATA UTAMA
    ========================================= */

    $daftarAtribut =
        $this->atributRiwayatDataUtamaTandaTerima();


    /* =========================================
       02. BANDINGKAN DATA UTAMA
    ========================================= */

    $hasilPerubahan =
        $this->bandingkanAtributRiwayatTandaTerima(

            $dataSebelum,

            $dataSesudah,

            $daftarAtribut

        );


    /* =========================================
       03. KEMBALIKAN HASIL PERBANDINGAN
    ========================================= */

    return $hasilPerubahan;

}
/* =========================================
   PERBANDINGAN RINCIAN DOKUMEN RIWAYAT
   TANDA TERIMA
========================================= */

private function bandingkanDokumenRiwayatTandaTerima(
    array $dokumenSebelum,
    array $dokumenSesudah
): array
{
    /* =========================================
       01. PERSIAPAN HASIL PERBANDINGAN
    ========================================= */

    $hasilPerubahan = [

        'dokumen_diperbarui' => [],

        'dokumen_ditambahkan' => [],

        'dokumen_dihapus' => [],

    ];


    /* =========================================
       02. DAFTAR ATRIBUT DOKUMEN
    ========================================= */

    $daftarAtribut =
        $this->atributRiwayatDokumenTandaTerima();


    /* =========================================
       03. KELOMPOKKAN DOKUMEN BERDASARKAN ID
    ========================================= */

    $dokumenSebelumById =
        collect($dokumenSebelum)->keyBy('id');

    $dokumenSesudahById =
        collect($dokumenSesudah)->keyBy('id');


    /* =========================================
       04. PERIKSA DOKUMEN SESUDAH PERUBAHAN
    ========================================= */

    foreach ($dokumenSesudahById as $id => $dokumen) {

        /* =====================================
           05. DOKUMEN DITAMBAHKAN
        ===================================== */

        if (!$dokumenSebelumById->has($id)) {

            $hasilPerubahan['dokumen_ditambahkan'][] = [

                'id' =>
                    (int) $id,

                'nama_dokumen' =>
                    $dokumen['nama_dokumen'] ?? '—',

                'data' =>
                    $dokumen,

            ];

            continue;

        }


        /* =====================================
           06. AMBIL DOKUMEN SEBELUM PERUBAHAN
        ===================================== */

        $dokumenLama =
            $dokumenSebelumById->get($id);


        /* =====================================
           07. BANDINGKAN ATRIBUT DOKUMEN
        ===================================== */

        $perubahanAtribut =
            $this->bandingkanAtributRiwayatTandaTerima(

                $dokumenLama,

                $dokumen,

                $daftarAtribut

            );


        /* =====================================
           08. ABAIKAN DOKUMEN TIDAK BERUBAH
        ===================================== */

        if (empty($perubahanAtribut)) {

            continue;

        }


        /* =====================================
           09. CATAT DOKUMEN DIPERBARUI
        ===================================== */

        $hasilPerubahan['dokumen_diperbarui'][] = [

            'id' =>
                (int) $id,

            'nama_dokumen' =>
                $dokumen['nama_dokumen']
                ?? $dokumenLama['nama_dokumen']
                ?? '—',

            'sebelum' =>
                $dokumenLama,

            'sesudah' =>
                $dokumen,

            'perubahan' =>
                $perubahanAtribut,

        ];

    }


    /* =========================================
       10. PERIKSA DOKUMEN SEBELUM PERUBAHAN
    ========================================= */

    foreach ($dokumenSebelumById as $id => $dokumen) {

        if ($dokumenSesudahById->has($id)) {

            continue;

        }


        /* =====================================
           11. CATAT DOKUMEN DIHAPUS
        ===================================== */

        $hasilPerubahan['dokumen_dihapus'][] = [

            'id' =>
                (int) $id,

            'nama_dokumen' =>
                $dokumen['nama_dokumen'] ?? '—',

            'data' =>
                $dokumen,

        ];

    }


    /* =========================================
       12. KEMBALIKAN HASIL PERBANDINGAN
    ========================================= */

    return $hasilPerubahan;

}
/* =========================================
   PEMERIKSAAN STRUKTUR SNAPSHOT RIWAYAT
   TANDA TERIMA
========================================= */

private function snapshotRiwayatTandaTerimaValid(
    mixed $snapshot
): bool
{
    /* =========================================
       01. PERIKSA STRUKTUR UTAMA SNAPSHOT
    ========================================= */

    if (!is_array($snapshot)) {

        return false;

    }

    if (
        !isset($snapshot['tanda_terima'])
        || !is_array($snapshot['tanda_terima'])
        || !isset($snapshot['dokumen'])
        || !is_array($snapshot['dokumen'])
    ) {

        return false;

    }


    /* =========================================
       02. PERIKSA ATRIBUT DATA UTAMA
    ========================================= */

    $atributDataUtama =
        $this->atributRiwayatDataUtamaTandaTerima();

    foreach ($atributDataUtama as $kolom => $label) {

        if (
            !array_key_exists(
                $kolom,
                $snapshot['tanda_terima']
            )
        ) {

            return false;

        }

        $nilai = $snapshot['tanda_terima'][$kolom];

        if ($nilai !== null && !is_scalar($nilai)) {

            return false;

        }

    }


    /* =========================================
       03. PERSIAPAN PEMERIKSAAN DOKUMEN
    ========================================= */

    $atributDokumen =
        $this->atributRiwayatDokumenTandaTerima();

    $daftarIdDokumen = [];


    /* =========================================
       04. PERIKSA SETIAP RINCIAN DOKUMEN
    ========================================= */

    foreach ($snapshot['dokumen'] as $dokumen) {

        if (!is_array($dokumen)) {

            return false;

        }


        /* =====================================
           05. PERIKSA ID RINCIAN DOKUMEN
        ===================================== */

        $id = $dokumen['id'] ?? null;

        if (
            !is_int($id)
            && !is_string($id)
        ) {

            return false;

        }

        $idValid = filter_var(

            $id,

            FILTER_VALIDATE_INT,

            [
                'options' => [
                    'min_range' => 1,
                ],
            ]

        );

        if ($idValid === false) {

            return false;

        }


        /* =====================================
           06. PERIKSA DUPLIKASI ID DOKUMEN
        ===================================== */

        if (isset($daftarIdDokumen[$idValid])) {

            return false;

        }

        $daftarIdDokumen[$idValid] = true;


        /* =====================================
           07. PERIKSA ATRIBUT RINCIAN DOKUMEN
        ===================================== */

        foreach ($atributDokumen as $kolom => $label) {

            if (!array_key_exists($kolom, $dokumen)) {

                return false;

            }

            $nilai = $dokumen[$kolom];

            if ($nilai !== null && !is_scalar($nilai)) {

                return false;

            }

        }

    }


    /* =========================================
       08. SNAPSHOT DINYATAKAN VALID
    ========================================= */

    return true;

}
/* =========================================
   PENGOLAHAN RINCIAN RIWAYAT AKTIVITAS
   TANDA TERIMA
========================================= */

private function olahRincianRiwayatTandaTerima(
    TandaTerimaRiwayat $riwayat
): ?array
{
    /* =========================================
       01. PERIKSA JENIS AKTIVITAS
    ========================================= */

    if ($riwayat->jenis_aktivitas !== 'edit') {

        return null;

    }


    /* =========================================
       02. PERSIAPAN STRUKTUR HASIL
    ========================================= */

    $hasil = [

        'valid' => false,

        'pesan' => null,

        'ringkasan' => [

            'data_utama' => 0,

            'dokumen_diperbarui' => 0,

            'dokumen_ditambahkan' => 0,

            'dokumen_dihapus' => 0,

        ],

        'data_utama' => [],

        'dokumen_diperbarui' => [],

        'dokumen_ditambahkan' => [],

        'dokumen_dihapus' => [],

    ];


    /* =========================================
       03. AMBIL SNAPSHOT RIWAYAT
    ========================================= */

    $dataSebelum =
        $riwayat->data_sebelum;

    $dataSesudah =
        $riwayat->data_sesudah;


    /* =========================================
       04. PERIKSA KELENGKAPAN SNAPSHOT
    ========================================= */

    if (
        !$this->snapshotRiwayatTandaTerimaValid(
            $dataSebelum
        )
        || !$this->snapshotRiwayatTandaTerimaValid(
            $dataSesudah
        )
    ) {

        $hasil['pesan'] =
            'Rincian perubahan tidak tersedia karena '
            . 'struktur snapshot riwayat tidak lengkap '
            . 'atau tidak valid.';

        return $hasil;

    }


    /* =========================================
       05. BANDINGKAN DATA UTAMA
    ========================================= */

    $perubahanDataUtama =
        $this->bandingkanDataUtamaRiwayatTandaTerima(

            $dataSebelum['tanda_terima'],

            $dataSesudah['tanda_terima']

        );


    /* =========================================
       06. BANDINGKAN RINCIAN DOKUMEN
    ========================================= */

    $perubahanDokumen =
        $this->bandingkanDokumenRiwayatTandaTerima(

            $dataSebelum['dokumen'],

            $dataSesudah['dokumen']

        );


    /* =========================================
       07. GABUNGKAN HASIL PERBANDINGAN
    ========================================= */

    $hasil['data_utama'] =
        $perubahanDataUtama;

    $hasil['dokumen_diperbarui'] =
        $perubahanDokumen['dokumen_diperbarui'];

    $hasil['dokumen_ditambahkan'] =
        $perubahanDokumen['dokumen_ditambahkan'];

    $hasil['dokumen_dihapus'] =
        $perubahanDokumen['dokumen_dihapus'];


    /* =========================================
       08. HITUNG RINGKASAN PERUBAHAN
    ========================================= */

    $hasil['ringkasan'] = [

        'data_utama' =>
            count($hasil['data_utama']),

        'dokumen_diperbarui' =>
            count($hasil['dokumen_diperbarui']),

        'dokumen_ditambahkan' =>
            count($hasil['dokumen_ditambahkan']),

        'dokumen_dihapus' =>
            count($hasil['dokumen_dihapus']),

    ];


    /* =========================================
       09. TANDAI HASIL PERBANDINGAN VALID
    ========================================= */

    $hasil['valid'] = true;


    /* =========================================
       10. KEMBALIKAN HASIL PENGOLAHAN
    ========================================= */

    return $hasil;

}

private function normalisasiTeksTandaTerima(
    ?string $nilai
): ?string {

    if ($nilai === null) {

        return null;

    }

    $nilai = trim($nilai);

    return $nilai === ''
        ? null
        : $nilai;

}

/*
|--------------------------------------------------------------------------
| VERIFIKASI IDENTITAS KLIEN TANDA TERIMA
|--------------------------------------------------------------------------
*/

private function ambilIdentitasKlienTandaTerima(
    array $data
): array {

    $sumberKlien = $data['sumber_klien'];


    /* =========================================
       01. KLIEN DARI ORDER PEKERJAAN
    ========================================= */

    if ($sumberKlien === 'order') {

        $order = OrderPekerjaan::query()

            ->whereKey(
                $data['order_pekerjaan_id']
            )

            ->lockForUpdate()

            ->first();

        if (!$order) {

            throw ValidationException::withMessages([

                'order_pekerjaan_id' =>
                    'Order Pekerjaan tidak ditemukan atau telah dihapus.',

            ]);

        }

        if (blank($order->nama_klien)) {

            throw ValidationException::withMessages([

                'order_pekerjaan_id' =>
                    'Identitas Klien pada Order belum lengkap.',

            ]);

        }

        return [

            'order_pekerjaan_id' =>
                $order->id,

            'sumber_klien' =>
                'order',

            'jenis_klien' =>
                $order->jenis_klien,

            'klien_id' =>
                $order->klien_id,

            'nama_klien' =>
                trim($order->nama_klien),

            'kontak_klien' =>
                $this->normalisasiTeksTandaTerima(
                    $order->kontak_klien
                ),

            'alamat_klien' =>
                $this->normalisasiTeksTandaTerima(
                    $order->alamat_klien
                ),

        ];

    }


    /* =========================================
       02. KLIEN TERDAFTAR
    ========================================= */

    if ($sumberKlien === 'terdaftar') {

        $jenisKlien = $data['jenis_klien'];

        $klienId = (int) $data['klien_id'];


        /* =====================================
           GUNAKAN REFERENSI KLIEN YANG SUDAH ADA
        ===================================== */

        $requestReferensi = Request::create(

            '/referensi/klien',

            'GET',

            [
                'jenis' => $jenisKlien,
            ]

        );

        $responseReferensi = app(
            ReferensiKlienController::class
        )->index($requestReferensi);

        $daftarKlien = collect(
            $responseReferensi->getData(true)
        );

        $klien = $daftarKlien->first(

            function ($item) use ($klienId) {

                return (int) $item['id']
                    === $klienId;

            }

        );

        if (!$klien) {

            throw ValidationException::withMessages([

                'klien_id' =>
                    'Klien Terdaftar tidak ditemukan.',

            ]);

        }

        if (blank($klien['nama'] ?? null)) {

            throw ValidationException::withMessages([

                'klien_id' =>
                    'Identitas Klien Terdaftar belum lengkap.',

            ]);

        }

        return [

            'order_pekerjaan_id' =>
                null,

            'sumber_klien' =>
                'terdaftar',

            'jenis_klien' =>
                $jenisKlien,

            'klien_id' =>
                $klienId,

            'nama_klien' =>
                trim($klien['nama']),

            'kontak_klien' =>
                $this->normalisasiTeksTandaTerima(
                    $klien['kontak'] ?? null
                ),

            'alamat_klien' =>
                $this->normalisasiTeksTandaTerima(
                    $klien['alamat'] ?? null
                ),

        ];

    }


    /* =========================================
       03. KLIEN INPUT MANUAL
    ========================================= */

    return [

        'order_pekerjaan_id' =>
            null,

        'sumber_klien' =>
            'manual',

        'jenis_klien' =>
            $data['jenis_klien'] ?? null,

        'klien_id' =>
            null,

        'nama_klien' =>
            trim($data['nama_klien']),

        'kontak_klien' =>
            $this->normalisasiTeksTandaTerima(
                $data['kontak_klien'] ?? null
            ),

        'alamat_klien' =>
            $this->normalisasiTeksTandaTerima(
                $data['alamat_klien'] ?? null
            ),

    ];

}

/*
|--------------------------------------------------------------------------
| PENOMORAN OTOMATIS TANDA TERIMA
|--------------------------------------------------------------------------
*/

private function buatNomorTandaTerima(
    int $tahun,
    int $bulan
): string {

    /* =========================================
       01. DAFTAR BULAN ROMAWI
    ========================================= */

    $bulanRomawi = [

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


    /* =========================================
       02. SIAPKAN NOMOR URUT BULANAN
    ========================================= */

    DB::table('nomor_urut_tanda_terima')

        ->insertOrIgnore([

            'tahun' => $tahun,

            'bulan' => $bulan,

            'nomor_terakhir' => 0,

            'created_at' => now(),

            'updated_at' => now(),

        ]);


    /* =========================================
       03. KUNCI NOMOR URUT
    ========================================= */

    $nomorUrut = NomorUrutTandaTerima::query()

        ->where('tahun', $tahun)

        ->where('bulan', $bulan)

        ->lockForUpdate()

        ->firstOrFail();


    /* =========================================
       04. NOMOR BERIKUTNYA
    ========================================= */

    $nomorBerikutnya =
        (int) $nomorUrut->nomor_terakhir + 1;


    /* =========================================
       05. PERBARUI NOMOR URUT
    ========================================= */

    $nomorUrut->update([

        'nomor_terakhir' => $nomorBerikutnya,

    ]);


    /* =========================================
       06. FORMAT NOMOR TANDA TERIMA
    ========================================= */

    return sprintf(

        '%03d/TT/%s/%04d',

        $nomorBerikutnya,

        $bulanRomawi[$bulan],

        $tahun

    );

}

/*
|--------------------------------------------------------------------------
| FINGERPRINT PERMINTAAN TANDA TERIMA
|--------------------------------------------------------------------------
*/

private function buatFingerprintTandaTerima(
    array $data,
    array $daftarDokumen
): string {

    /* =========================================
       01. SUMBER IDENTITAS KLIEN
    ========================================= */

    $sumberKlien = $data['sumber_klien'];

    $identitas = [

        'sumber_klien' => $sumberKlien,

    ];


    /* =========================================
       02. IDENTITAS DARI ORDER PEKERJAAN
    ========================================= */

    if ($sumberKlien === 'order') {

        $identitas['order_pekerjaan_id'] =
            (int) $data['order_pekerjaan_id'];

    }


    /* =========================================
       03. IDENTITAS KLIEN TERDAFTAR
    ========================================= */

    elseif ($sumberKlien === 'terdaftar') {

        $identitas['jenis_klien'] =
            $data['jenis_klien'];

        $identitas['klien_id'] =
            (int) $data['klien_id'];

    }


    /* =========================================
       04. IDENTITAS KLIEN MANUAL
    ========================================= */

    else {

        $identitas['jenis_klien'] =
            $data['jenis_klien'] ?? null;

        $identitas['nama_klien'] =
            trim($data['nama_klien']);

        $identitas['kontak_klien'] =
            $this->normalisasiTeksTandaTerima(
                $data['kontak_klien'] ?? null
            );

        $identitas['alamat_klien'] =
            $this->normalisasiTeksTandaTerima(
                $data['alamat_klien'] ?? null
            );

    }


    /* =========================================
       05. SUSUN DATA PERMINTAAN
    ========================================= */

    $payload = [

        'tanggal_tanda_terima' =>
            $data['tanggal_tanda_terima'],

        'sumber_penerimaan' =>
            $data['sumber_penerimaan'],

        'identitas' =>
            $identitas,

        'diserahkan_oleh' =>
            trim($data['diserahkan_oleh']),

        'diterima_oleh' =>
            trim($data['diterima_oleh']),

        'keterangan' =>
            $this->normalisasiTeksTandaTerima(
                $data['keterangan'] ?? null
            ),

        'dokumen' =>
            array_values($daftarDokumen),

    ];


    /* =========================================
       06. HASIL FINGERPRINT
    ========================================= */

    return hash(

        'sha256',

        json_encode(

            $payload,

            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR

        )

    );

}
/*
|--------------------------------------------------------------------------
| PENGAMANAN RELASI SERAH TERIMA
|--------------------------------------------------------------------------
*/

private function pastikanBelumDiserahkan(
    int $tandaTerimaId
): void
{
    $sudahDiserahkan = SerahTerimaDokumen::query()

        ->whereHas('tandaTerimaDokumen', function ($query) use ($tandaTerimaId) {

            $query->where(
                'tanda_terima_id',
                $tandaTerimaId
            );

        })

        ->whereHas('serahTerima', function ($query) {

            $query->whereNull(
                'serah_terima.deleted_at'
            );

        })

        ->exists();

    abort_if(
        $sudahDiserahkan,
        409,
        'Tanda Terima tidak dapat diubah atau dihapus karena telah terhubung dengan Serah Terima.'
    );
}
}