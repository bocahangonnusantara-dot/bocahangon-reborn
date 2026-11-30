<?php

namespace App\Http\Controllers;

use App\Models\PembukuanAkun;
use App\Models\PembukuanAset;
use App\Models\PembukuanAsetRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;
use App\Models\PembukuanAsetPelepasan;

class PembukuanAsetController extends Controller
{
        /* =========================================
       DASHBOARD DAN DAFTAR ASET
    ========================================= */

    public function index(Request $request)
    {
        abort_unless($request->user(), 403);


        // REFERENSI KELOMPOK ASET

        $daftarKelompok = [
            'kas' => 'Kas',
            'bank' => 'Bank',
            'setara_kas' => 'Setara Kas',
            'investasi' => 'Investasi',
            'tanah_bangunan' => 'Tanah dan Bangunan',
            'kendaraan' => 'Kendaraan',
            'peralatan' => 'Peralatan dan Inventaris',
            'lainnya' => 'Aset Lainnya',
        ];


        // REFERENSI PERUNTUKAN

        $daftarPeruntukan = [
            'usaha' => 'Aset Usaha',
            'pribadi' => 'Harta Pribadi',
        ];


        // VALIDASI FILTER

        $filter = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],
            'kelompok' => [
                'nullable',
                'in:' . implode(',', array_keys($daftarKelompok)),
            ],
            'peruntukan' => [
                'nullable',
                'in:' . implode(',', array_keys($daftarPeruntukan)),
            ],
            'status' => [
    'nullable',
    'in:aktif,dilepas,semua',
],
        ]);

        $pencarian = trim($filter['search'] ?? '');

        $kelompok = $filter['kelompok'] ?? '';

        $peruntukan = $filter['peruntukan'] ?? '';

$status = $filter['status'] ?? 'aktif';
        // STATISTIK ASET AKTIF
        // BERDASARKAN NILAI PEROLEHAN NON KAS/BANK

        $queryStatistik = PembukuanAset::query()
            ->where('status', 'aktif')
            ->whereNotIn('kelompok_aset', [
                'kas',
                'bank',
                'setara_kas',
            ]);

        $statistik = [

            'total_aset' => (clone $queryStatistik)
                ->sum('nilai_perolehan'),

            'saldo_kas_bank' => null,

            'total_aset_usaha' => (clone $queryStatistik)
                ->where('peruntukan', 'usaha')
                ->sum('nilai_perolehan'),

            'total_harta_pribadi' => (clone $queryStatistik)
                ->where('peruntukan', 'pribadi')
                ->sum('nilai_perolehan'),

        ];


        

        // QUERY DAFTAR ASET

$query = PembukuanAset::query()
    ->with([
        'akun:id,kode_akun,nama_akun',
    ]);


// FILTER STATUS ASET

if ($status !== 'semua') {

    $query->where('status', $status);

}

        // PENCARIAN KODE DAN NAMA ASET

        if ($pencarian !== '') {

            $query->where(function ($q) use ($pencarian) {

                $q->where(
                    'kode_aset',
                    'like',
                    '%' . $pencarian . '%'
                )->orWhere(
                    'nama_aset',
                    'like',
                    '%' . $pencarian . '%'
                );

            });

        }


        // FILTER KELOMPOK

        if ($kelompok !== '') {

            $query->where(
                'kelompok_aset',
                $kelompok
            );

        }


        // FILTER PERUNTUKAN

        if ($peruntukan !== '') {

            $query->where(
                'peruntukan',
                $peruntukan
            );

        }
// TOTAL NILAI ASET NONKAS BERDASARKAN FILTER

$totalNilaiAset = (clone $query)
    ->whereNotIn('kelompok_aset', [
        'kas',
        'bank',
        'setara_kas',
    ])
    ->sum('nilai_perolehan');

        // PAGINATION

        $daftarAset = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

// VERSI DATA UNTUK PENGAMANAN PENGHAPUSAN

foreach ($daftarAset as $aset) {

    $aset->setAttribute(
        'versi_data',
        $this->versiAset($aset)
    );

}
// REFERENSI STATUS ASET

$daftarStatus = [
    'aktif' => 'Aktif',
    'dilepas' => 'Dilepas',
    'semua' => 'Semua Status',
];
        // TAMPILKAN HALAMAN DAFTAR ASET

        return view(
    'pembukuan.akun.aset.index',
    compact(
        'statistik',
        'daftarAset',
        'daftarKelompok',
        'daftarPeruntukan',
        'daftarStatus',
        'pencarian',
        'kelompok',
        'peruntukan',
        'status',
        'totalNilaiAset'
    )

);
    }
    /* =========================================
   DETAIL ASET
========================================= */

public function show(Request $request, int $asetId)
{
    abort_unless($request->user(), 403);

    $aset = PembukuanAset::query()
    ->with([
        'akun',
        'pengguna:id,name',
        'riwayat',
        'pelepasan',
    ])
    ->findOrFail($asetId);

    $daftarKelompok = [
        'kas' => 'Kas',
        'bank' => 'Bank',
        'setara_kas' => 'Setara Kas',
        'investasi' => 'Investasi',
        'tanah_bangunan' => 'Tanah dan Bangunan',
        'kendaraan' => 'Kendaraan',
        'peralatan' => 'Peralatan dan Inventaris',
        'lainnya' => 'Aset Lainnya',
    ];

    $daftarPeruntukan = [
        'usaha' => 'Aset Usaha',
        'pribadi' => 'Harta Pribadi',
    ];
    // REFERENSI STATUS ASET

$daftarStatus = [
    'aktif' => 'Aktif',
    'dilepas' => 'Dilepas',
];
    return view(
        'pembukuan.akun.aset.show',
        compact(
            'aset',
            'daftarKelompok',
            'daftarPeruntukan',
            'daftarStatus'
        )
    );
}
    /* =========================================
       FORM TAMBAH ASET
    ========================================= */

    public function create(Request $request)
    {
        abort_unless($request->user(), 403);

        // PEMETAAN AKUN DAN KELOMPOK ASET

        $kelompokAset = [
            '1110' => 'kas',
            '1120' => 'bank',
            '1200' => 'setara_kas',
            '1300' => 'investasi',
            '1410' => 'tanah_bangunan',
            '1420' => 'tanah_bangunan',
            '1500' => 'kendaraan',
            '1600' => 'peralatan',
            '1700' => 'lainnya',
        ];


        // DAFTAR AKUN ASET AKTIF

        $daftarAkun = PembukuanAkun::query()
            ->where('kelompok_akun', 'aset')
            ->where('jenis_akun', 'aset')
            ->where('is_active', true)
            ->where('is_posting', true)
            ->whereIn(
                'kode_akun',
                array_keys($kelompokAset)
            )
            ->orderBy('kode_akun')
            ->get([
                'id',
                'kode_akun',
                'nama_akun',
            ]);


        // PERUNTUKAN ASET

        $daftarPeruntukan = [
            'usaha' => 'Aset Usaha',
            'pribadi' => 'Harta Pribadi',
        ];


        // BATAS TANGGAL DAN TAHUN

        $tanggalHariIni = now()->toDateString();

        $tahunSekarang = now()->year;


        // TAMPILKAN FORMULIR

        return view(
            'pembukuan.akun.aset.create',
            compact(
                'daftarAkun',
                'kelompokAset',
                'daftarPeruntukan',
                'tanggalHariIni',
                'tahunSekarang'
            )
        );
    }
    /* =========================================
   SIMPAN ASET
========================================= */

public function store(Request $request)
{
    $pengguna = $request->user();

    abort_unless($pengguna, 403);


    // NORMALISASI DATA

    $dataNormalisasi = [];

    foreach ([
        'kode_aset',
        'nama_aset',
        'nomor_identitas',
        'lokasi',
        'keterangan',
    ] as $field) {

        $nilai = $request->input($field);

        if (is_string($nilai)) {

            $nilai = trim($nilai);

            $dataNormalisasi[$field] =
                $nilai === '' ? null : $nilai;

        }

    }

    $request->merge($dataNormalisasi);


    // NORMALISASI NILAI PEROLEHAN

    $nilaiPerolehan = $request->input(
        'nilai_perolehan'
    );

    if (
        is_string($nilaiPerolehan) &&
        $nilaiPerolehan !== ''
    ) {

        if (!preg_match(
            '/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)(?:,[0-9]{1,2})?$/D',
            $nilaiPerolehan
        )) {

            throw ValidationException::withMessages([
                'nilai_perolehan' =>
                    'Format nilai perolehan tidak valid.',
            ]);

        }

        $request->merge([
            'nilai_perolehan' => str_replace(
                ',',
                '.',
                str_replace('.', '', $nilaiPerolehan)
            ),
        ]);

    }


    // VALIDASI DATA

    $data = $request->validate([

        'kode_aset' => [
            'required',
            'string',
            'max:50',
            'unique:pembukuan_aset,kode_aset',
        ],

        'nama_aset' => [
            'required',
            'string',
            'max:255',
        ],

        'akun_id' => [
            'required',
            'integer',
            'min:1',
        ],

        'peruntukan' => [
            'required',
            'in:usaha,pribadi',
        ],

        'tanggal_perolehan' => [
            'nullable',
            'date_format:Y-m-d',
            'after_or_equal:1000-01-01',
            'before_or_equal:' . now()->toDateString(),
        ],

        'tahun_perolehan' => [
            'nullable',
            'integer',
            'min:1',
            'max:' . now()->year,
        ],

        'nilai_perolehan' => [
            'nullable',
            'regex:/^[0-9]{1,18}(?:\.[0-9]{1,2})?$/D',
        ],

        'nomor_identitas' => [
            'nullable',
            'string',
            'max:255',
        ],

        'lokasi' => [
            'nullable',
            'string',
            'max:5000',
        ],

        'keterangan' => [
            'nullable',
            'string',
            'max:5000',
        ],

    ]);


    // SINKRONISASI TAHUN PEROLEHAN

    if (!empty($data['tanggal_perolehan'])) {

        $tahunTanggal = (int) substr(
            $data['tanggal_perolehan'],
            0,
            4
        );

        if (
            !empty($data['tahun_perolehan']) &&
            (int) $data['tahun_perolehan'] !== $tahunTanggal
        ) {

            throw ValidationException::withMessages([
                'tahun_perolehan' =>
                    'Tahun perolehan tidak sesuai dengan tanggal perolehan.',
            ]);

        }

        $data['tahun_perolehan'] = $tahunTanggal;

    }


    // PEMETAAN KELOMPOK ASET

    $kelompokAset = [

        '1110' => 'kas',
        '1120' => 'bank',
        '1200' => 'setara_kas',
        '1300' => 'investasi',
        '1410' => 'tanah_bangunan',
        '1420' => 'tanah_bangunan',
        '1500' => 'kendaraan',
        '1600' => 'peralatan',
        '1700' => 'lainnya',

    ];


    // TRANSAKSI DATABASE

    try {

        $aset = DB::transaction(function () use (
            $data,
            $pengguna,
            $kelompokAset
        ) {

            // VALIDASI MASTER AKUN

            $akun = PembukuanAkun::query()
                ->where('id', $data['akun_id'])
                ->where('kelompok_akun', 'aset')
                ->where('jenis_akun', 'aset')
                ->where('is_active', true)
                ->where('is_posting', true)
                ->whereIn(
                    'kode_akun',
                    array_keys($kelompokAset)
                )
                ->lockForUpdate()
                ->first();

            if (!$akun) {

                throw ValidationException::withMessages([
                    'akun_id' =>
                        'Akun aset tidak tersedia atau tidak aktif.',
                ]);

            }


            // SIMPAN DATA ASET

            $aset = PembukuanAset::create([

                'akun_id' => $akun->id,

                'kode_aset' => $data['kode_aset'],

                'nama_aset' => $data['nama_aset'],

                'kelompok_aset' =>
                    $kelompokAset[$akun->kode_akun],

                'peruntukan' => $data['peruntukan'],

                'tanggal_perolehan' =>
                    $data['tanggal_perolehan'] ?? null,

                'tahun_perolehan' =>
                    $data['tahun_perolehan'] ?? null,

                'nilai_perolehan' =>
                    $data['nilai_perolehan'] ?? null,

                'nomor_identitas' =>
                    $data['nomor_identitas'] ?? null,

                'lokasi' =>
                    $data['lokasi'] ?? null,

                'keterangan' =>
                    $data['keterangan'] ?? null,

                'status' => 'aktif',

                'user_id' => $pengguna->id,

            ]);

            $aset->refresh();


            // SIMPAN RIWAYAT PENDAFTARAN

            PembukuanAsetRiwayat::create([

                'aset_id' => $aset->id,

                'jenis_aktivitas' => 'buat',

                'data_sebelum' => null,

                'data_sesudah' =>
                    $aset->getAttributes(),

                'alasan' => null,

                'user_id' => $pengguna->id,

                'nama_pengguna' => $pengguna->name,

                'created_at' => now(),

            ]);

            return $aset;

        }, 5);

    } catch (UniqueConstraintViolationException $exception) {

        if (
            PembukuanAset::withTrashed()
                ->where('kode_aset', $data['kode_aset'])
                ->exists()
        ) {

            throw ValidationException::withMessages([
                'kode_aset' =>
                    'Kode aset sudah digunakan.',
            ]);

        }

        throw $exception;

    }


    // RESPONSE PENYIMPANAN

    return response()->json([

        'success' => true,

        'message' => 'Aset berhasil disimpan.',

        'data' => [

            'id' => $aset->id,

            'kode_aset' => $aset->kode_aset,

            'nama_aset' => $aset->nama_aset,

        ],

        'redirect' => route(
            'pembukuan.akun.aset'
        ),

    ], 201);

}

    private function versiAset(PembukuanAset $aset): string
    {
        return hash('sha256', json_encode([
            $aset->getAttributes(),
            $aset->riwayat()->max('id'),
        ], JSON_THROW_ON_ERROR));
    }

    public function edit(Request $request, int $asetId)
    {
        abort_unless($request->user(), 403);
        $aset = PembukuanAset::query()->where('status', 'aktif')->findOrFail($asetId);
        $data = $this->create($request)->getData();
        $data['aset'] = $aset;
        $data['versiData'] = $this->versiAset($aset);
        return view('pembukuan.akun.aset.edit', $data);
    }

    public function update(Request $request, int $asetId)
{
    $pengguna = $request->user();

    abort_unless($pengguna, 403);


    // NORMALISASI DATA

    $dataNormalisasi = [];

    foreach ([
        'kode_aset',
        'nama_aset',
        'nomor_identitas',
        'lokasi',
        'keterangan',
    ] as $field) {

        $nilai = $request->input($field);

        if (is_string($nilai)) {

            $nilai = trim($nilai);

            $dataNormalisasi[$field] =
                $nilai === '' ? null : $nilai;

        }

    }

    $request->merge($dataNormalisasi);


    // NORMALISASI NILAI PEROLEHAN

    $nilaiPerolehan = $request->input(
        'nilai_perolehan'
    );

    if (
        is_string($nilaiPerolehan) &&
        $nilaiPerolehan !== ''
    ) {

        if (!preg_match(
            '/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)(?:,[0-9]{1,2})?$/D',
            $nilaiPerolehan
        )) {

            throw ValidationException::withMessages([
                'nilai_perolehan' =>
                    'Format nilai perolehan tidak valid.',
            ]);

        }

        $request->merge([
            'nilai_perolehan' => str_replace(
                ',',
                '.',
                str_replace('.', '', $nilaiPerolehan)
            ),
        ]);

    }


    // VALIDASI DATA

    $request->merge(['alasan' => is_string($request->input('alasan')) ? trim($request->input('alasan')) : $request->input('alasan')]);
    $data = $request->validate([
        'alasan' => ['required', 'string', 'max:5000'],
        'versi_data' => ['required', 'regex:/^[a-f0-9]{64}$/D'],

        'kode_aset' => [
            'required',
            'string',
            'max:50',
            \Illuminate\Validation\Rule::unique('pembukuan_aset', 'kode_aset')->ignore($asetId),
        ],

        'nama_aset' => [
            'required',
            'string',
            'max:255',
        ],

        'akun_id' => [
            'required',
            'integer',
            'min:1',
        ],

        'peruntukan' => [
            'required',
            'in:usaha,pribadi',
        ],

        'tanggal_perolehan' => [
            'nullable',
            'date_format:Y-m-d',
            'after_or_equal:1000-01-01',
            'before_or_equal:' . now()->toDateString(),
        ],

        'tahun_perolehan' => [
            'nullable',
            'integer',
            'min:1',
            'max:' . now()->year,
        ],

        'nilai_perolehan' => [
            'nullable',
            'regex:/^[0-9]{1,18}(?:\.[0-9]{1,2})?$/D',
        ],

        'nomor_identitas' => [
            'nullable',
            'string',
            'max:255',
        ],

        'lokasi' => [
            'nullable',
            'string',
            'max:5000',
        ],

        'keterangan' => [
            'nullable',
            'string',
            'max:5000',
        ],

    ]);


    // SINKRONISASI TAHUN PEROLEHAN

    if (!empty($data['tanggal_perolehan'])) {

        $tahunTanggal = (int) substr(
            $data['tanggal_perolehan'],
            0,
            4
        );

        if (
            !empty($data['tahun_perolehan']) &&
            (int) $data['tahun_perolehan'] !== $tahunTanggal
        ) {

            throw ValidationException::withMessages([
                'tahun_perolehan' =>
                    'Tahun perolehan tidak sesuai dengan tanggal perolehan.',
            ]);

        }

        $data['tahun_perolehan'] = $tahunTanggal;

    }


    // PEMETAAN KELOMPOK ASET

    $kelompokAset = [

        '1110' => 'kas',
        '1120' => 'bank',
        '1200' => 'setara_kas',
        '1300' => 'investasi',
        '1410' => 'tanah_bangunan',
        '1420' => 'tanah_bangunan',
        '1500' => 'kendaraan',
        '1600' => 'peralatan',
        '1700' => 'lainnya',

    ];


    // TRANSAKSI DATABASE

    try {

        $aset = DB::transaction(function () use (
            $data,
            $pengguna,
            $kelompokAset, $asetId
        ) {

            $aset = PembukuanAset::query()->lockForUpdate()->findOrFail($asetId);
            abort_if($aset->status !== 'aktif' || !hash_equals($this->versiAset($aset), $data['versi_data']), 409, 'Data aset telah berubah. Muat ulang halaman.');
            $sebelum = $aset->getAttributes();
            // VALIDASI MASTER AKUN

            $akun = PembukuanAkun::query()
                ->where('id', $data['akun_id'])
                ->where('kelompok_akun', 'aset')
                ->where('jenis_akun', 'aset')
                ->where('is_active', true)
                ->where('is_posting', true)
                ->whereIn(
                    'kode_akun',
                    array_keys($kelompokAset)
                )
                ->lockForUpdate()
                ->first();

            if (!$akun) {

                throw ValidationException::withMessages([
                    'akun_id' =>
                        'Akun aset tidak tersedia atau tidak aktif.',
                ]);

            }


            // SIMPAN DATA ASET

            $aset->fill([

                'akun_id' => $akun->id,

                'kode_aset' => $data['kode_aset'],

                'nama_aset' => $data['nama_aset'],

                'kelompok_aset' =>
                    $kelompokAset[$akun->kode_akun],

                'peruntukan' => $data['peruntukan'],

                'tanggal_perolehan' =>
                    $data['tanggal_perolehan'] ?? null,

                'tahun_perolehan' =>
                    $data['tahun_perolehan'] ?? null,

                'nilai_perolehan' =>
                    $data['nilai_perolehan'] ?? null,

                'nomor_identitas' =>
                    $data['nomor_identitas'] ?? null,

                'lokasi' =>
                    $data['lokasi'] ?? null,

                'keterangan' =>
                    $data['keterangan'] ?? null,


            ]);

            if (!$aset->isDirty()) {
                throw ValidationException::withMessages(['nama_aset' => 'Tidak ada perubahan data aset.']);
            }
            $aset->save();
            $aset->refresh();


            // SIMPAN RIWAYAT PENDAFTARAN

            PembukuanAsetRiwayat::create([

                'aset_id' => $aset->id,

                'jenis_aktivitas' => 'edit',

                'data_sebelum' => $sebelum,

                'data_sesudah' =>
                    $aset->getAttributes(),

                'alasan' => $data['alasan'],

                'user_id' => $pengguna->id,

                'nama_pengguna' => $pengguna->name,

                'created_at' => now(),

            ]);

            return $aset;

        }, 5);

    } catch (UniqueConstraintViolationException $exception) {

        if (
            PembukuanAset::withTrashed()
                ->where('kode_aset', $data['kode_aset'])->where('id', '<>', $asetId)
                ->exists()
        ) {

            throw ValidationException::withMessages([
                'kode_aset' =>
                    'Kode aset sudah digunakan.',
            ]);

        }

        throw $exception;

    }


    // RESPONSE PENYIMPANAN

    return response()->json([

        'success' => true,

        'message' => 'Perubahan aset berhasil disimpan.',

        'data' => [

            'id' => $aset->id,

            'kode_aset' => $aset->kode_aset,

            'nama_aset' => $aset->nama_aset,

        ],

        'redirect' => route(
            'pembukuan.akun.aset'
        ),

    ], 200);

}
/* =========================================
   HAPUS ASET
========================================= */

public function destroy(
    Request $request,
    int $asetId
) {
    $pengguna = $request->user();

    abort_unless($pengguna, 403);


    // NORMALISASI ALASAN

    $alasan = $request->input('alasan');

    if (is_string($alasan)) {

        $request->merge([
            'alasan' => trim($alasan),
        ]);

    }


    // VALIDASI DATA

    $data = $request->validate([

        'alasan' => [
            'required',
            'string',
            'max:5000',
        ],

        'versi_data' => [
            'required',
            'string',
            'regex:/^[a-f0-9]{64}$/D',
        ],

    ]);


    // TRANSAKSI DATABASE

    $hasil = DB::transaction(function () use (
        $asetId,
        $data,
        $pengguna
    ) {

        // KUNCI DATA ASET

        $aset = PembukuanAset::query()
            ->lockForUpdate()
            ->findOrFail($asetId);


        // VALIDASI STATUS ASET

        abort_if(
            $aset->status !== 'aktif',
            409,
            'Hanya aset aktif yang dapat dihapus.'
        );


        // VALIDASI VERSI DATA

        abort_if(
            !hash_equals(
                $this->versiAset($aset),
                $data['versi_data']
            ),
            409,
            'Data aset telah berubah. Muat ulang halaman.'
        );


        // SNAPSHOT SEBELUM PENGHAPUSAN

        $dataSebelum = $aset->getAttributes();


        // SOFT DELETE

        if (!$aset->delete()) {

            throw new \RuntimeException(
                'Penghapusan aset gagal.'
            );

        }


        // SNAPSHOT SESUDAH PENGHAPUSAN

        $dataSesudah = $aset->getAttributes();


        // SIMPAN RIWAYAT PENGHAPUSAN

        PembukuanAsetRiwayat::create([

            'aset_id' => $aset->id,

            'jenis_aktivitas' => 'hapus',

            'data_sebelum' => $dataSebelum,

            'data_sesudah' => $dataSesudah,

            'alasan' => $data['alasan'],

            'user_id' => $pengguna->id,

            'nama_pengguna' => $pengguna->name,

            'created_at' => now(),

        ]);


        // HASIL PENGHAPUSAN

        return [

            'id' => $aset->id,

            'kode_aset' => $aset->kode_aset,

            'nama_aset' => $aset->nama_aset,

        ];

    }, 5);


    // RESPONSE PENGHAPUSAN

    return response()->json([

        'success' => true,

        'message' => 'Aset berhasil dihapus.',

        'data' => $hasil,

        'redirect' => route(
            'pembukuan.akun.aset'
        ),

    ], 200);

}
/* =========================================
   PELEPASAN ASET
========================================= */

public function pelepasan(
    Request $request,
    int $asetId
) {
    $pengguna = $request->user();

    abort_unless($pengguna, 403);


    // NORMALISASI DATA

    foreach ([
        'alasan',
        'nama_penerima',
    ] as $field) {

        $nilai = $request->input($field);

        if (is_string($nilai)) {

            $request->merge([
                $field => trim($nilai) === ''
                    ? null
                    : trim($nilai),
            ]);

        }

    }


    // NORMALISASI NILAI PENJUALAN

    $nilaiPenjualan = $request->input(
        'nilai_penjualan'
    );

    if (
        $request->input('jenis_pelepasan') === 'jual' &&
        is_string($nilaiPenjualan) &&
        $nilaiPenjualan !== ''
    ) {

        if (!preg_match(
            '/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)(?:,[0-9]{1,2})?$/D',
            $nilaiPenjualan
        )) {

            throw ValidationException::withMessages([
                'nilai_penjualan' =>
                    'Format nilai penjualan tidak valid.',
            ]);

        }

        $request->merge([

            'nilai_penjualan' => str_replace(
                ',',
                '.',
                str_replace('.', '', $nilaiPenjualan)
            ),

        ]);

    }


    // VALIDASI DATA PELEPASAN

    $data = $request->validate([

        'versi_data' => [
            'required',
            'string',
            'regex:/^[a-f0-9]{64}$/D',
        ],

        'tanggal_pelepasan' => [
            'required',
            'date_format:Y-m-d',
            'after_or_equal:1000-01-01',
            'before_or_equal:' . now()->toDateString(),
        ],

        'jenis_pelepasan' => [
            'required',
            'in:jual,hibah,rusak,hilang,lainnya',
        ],

        'nilai_penjualan' => [
            'exclude_unless:jenis_pelepasan,jual',
            'required',
            'regex:/^[0-9]{1,18}(?:\.[0-9]{1,2})?$/D',
            'numeric',
            'gt:0',
        ],

        'nama_penerima' => [
            'exclude_unless:jenis_pelepasan,jual,hibah',
            'nullable',
            'string',
            'max:255',
        ],

        'alasan' => [
            'required',
            'string',
            'max:5000',
        ],

    ]);


    // TRANSAKSI DATABASE

    $hasil = DB::transaction(function () use (
        $asetId,
        $data,
        $pengguna
    ) {

        // KUNCI DATA ASET

        $aset = PembukuanAset::query()
            ->lockForUpdate()
            ->findOrFail($asetId);


        // VALIDASI STATUS

        abort_if(
            $aset->status !== 'aktif',
            409,
            'Aset sudah tidak berstatus aktif.'
        );


        // VALIDASI VERSI DATA

        abort_if(
            !hash_equals(
                $this->versiAset($aset),
                $data['versi_data']
            ),
            409,
            'Data aset telah berubah. Muat ulang halaman.'
        );


        // VALIDASI PELEPASAN SEBELUMNYA

        abort_if(
            $aset->pelepasan()->exists(),
            409,
            'Aset sudah memiliki pencatatan pelepasan.'
        );


        // VALIDASI KELOMPOK ASET

        if (in_array(
            $aset->kelompok_aset,
            ['kas', 'bank', 'setara_kas'],
            true
        )) {

            throw ValidationException::withMessages([
                'jenis_pelepasan' =>
                    'Pelepasan hanya berlaku untuk aset nonkas.',
            ]);

        }


        // VALIDASI TANGGAL PEROLEHAN

        if (
            $aset->tanggal_perolehan &&
            $data['tanggal_pelepasan'] <
                $aset->tanggal_perolehan->toDateString()
        ) {

            throw ValidationException::withMessages([
                'tanggal_pelepasan' =>
                    'Tanggal pelepasan tidak boleh mendahului tanggal perolehan.',
            ]);

        }


        // VALIDASI TAHUN PEROLEHAN

        if (
            $aset->tahun_perolehan &&
            (int) substr($data['tanggal_pelepasan'], 0, 4)
                < $aset->tahun_perolehan
        ) {

            throw ValidationException::withMessages([
                'tanggal_pelepasan' =>
                    'Tahun pelepasan tidak boleh mendahului tahun perolehan.',
            ]);

        }


        // SNAPSHOT SEBELUM PELEPASAN

        $dataSebelum = $aset->getAttributes();


        // SIMPAN INFORMASI PELEPASAN

        $pelepasan = PembukuanAsetPelepasan::create([

            'aset_id' => $aset->id,

            'tanggal_pelepasan' =>
                $data['tanggal_pelepasan'],

            'jenis_pelepasan' =>
                $data['jenis_pelepasan'],

            'nilai_penjualan' =>
                $data['jenis_pelepasan'] === 'jual'
                    ? $data['nilai_penjualan']
                    : null,

            'nama_penerima' =>
                $data['nama_penerima'] ?? null,

            'alasan' =>
                $data['alasan'],

            'user_id' =>
                $pengguna->id,

            'nama_pengguna' =>
                $pengguna->name,

        ]);


        // PERUBAHAN STATUS ASET

        $aset->status = 'dilepas';

        if (!$aset->save()) {

            throw new \RuntimeException(
                'Perubahan status aset gagal.'
            );

        }

        $aset->refresh();

        $pelepasan->refresh();


        // SNAPSHOT SESUDAH PELEPASAN

        $dataSesudah = $aset->getAttributes();

        $dataSesudah['pelepasan'] =
            $pelepasan->getAttributes();


        // SIMPAN RIWAYAT PELEPASAN

        PembukuanAsetRiwayat::create([

            'aset_id' => $aset->id,

            'jenis_aktivitas' => 'lepas',

            'data_sebelum' => $dataSebelum,

            'data_sesudah' => $dataSesudah,

            'alasan' => $data['alasan'],

            'user_id' => $pengguna->id,

            'nama_pengguna' => $pengguna->name,

            'created_at' => now(),

        ]);


        // HASIL PELEPASAN

        return [

            'id' => $aset->id,

            'kode_aset' => $aset->kode_aset,

            'nama_aset' => $aset->nama_aset,

            'status' => $aset->status,

            'pelepasan_id' => $pelepasan->id,

        ];

    }, 5);


    // RESPONSE PELEPASAN

    return response()->json([

        'success' => true,

        'message' => 'Pelepasan aset berhasil disimpan.',

        'data' => $hasil,

        'redirect' => route(
            'pembukuan.akun.aset.show',
            $hasil['id']
        ),

    ], 200);

}

}
