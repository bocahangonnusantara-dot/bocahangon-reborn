<?php

namespace App\Http\Controllers;

use App\Models\PembukuanAkun;
use App\Models\PembukuanAkunRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;


class PembukuanAkunPengeluaranController extends Controller
{
    /* =========================================
       DASHBOARD DAN DAFTAR AKUN PENGELUARAN
    ========================================= */

    public function index(Request $request)
    {
        abort_unless($request->user(), 403);

        $request->validate([

            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'status' => [
                'nullable',
                'in:aktif,nonaktif',
            ],

            'posting' => [
                'nullable',
                'in:posting,nonposting',
            ],

        ]);


        // PARAMETER PENCARIAN DAN FILTER

        $pencarian = trim(
            (string) $request->input('search', '')
        );

        $status = $request->input('status') ?? '';

        $posting = $request->input('posting') ?? '';


        // QUERY DASAR MASTER AKUN PENGELUARAN

        $queryDasar = PembukuanAkun::query()
            ->where('kelompok_akun', 'beban')
            ->where('jenis_akun', 'pengeluaran');


        // STATISTIK AKUN PENGELUARAN

        $statistik = [

            'total_akun' => (clone $queryDasar)
                ->count(),

            'akun_aktif' => (clone $queryDasar)
                ->where('is_active', true)
                ->count(),

            'akun_posting' => (clone $queryDasar)
                ->where('is_active', true)
                ->where('is_posting', true)
                ->count(),

            'akun_nonaktif' => (clone $queryDasar)
                ->where('is_active', false)
                ->count(),

        ];


        // DAFTAR AKUN PENGELUARAN

        $query = (clone $queryDasar)
            ->with('induk:id,kode_akun,nama_akun');


        // PENCARIAN

        if ($pencarian !== '') {

            $query->where(function ($item) use ($pencarian) {

                $item->where(
                    'kode_akun',
                    'like',
                    '%' . $pencarian . '%'
                )->orWhere(
                    'nama_akun',
                    'like',
                    '%' . $pencarian . '%'
                );

            });

        }


        // FILTER STATUS

        if ($status === 'aktif') {

            $query->where('is_active', true);

        } elseif ($status === 'nonaktif') {

            $query->where('is_active', false);

        }


        // FILTER JENIS AKUN

        if ($posting === 'posting') {

            $query->where('is_posting', true);

        } elseif ($posting === 'nonposting') {

            $query->where('is_posting', false);

        }


        // PAGINATION

        $daftarAkun = $query
            ->orderBy('kode_akun')
            ->paginate(15)
            ->withQueryString();


        // TAMPILKAN DASHBOARD

        return view(
            'pembukuan.akun.pengeluaran.index',
            compact(
                'statistik',
                'daftarAkun',
                'pencarian',
                'status',
                'posting'
            )
        );
    }


    /* =========================================
       FORM TAMBAH AKUN PENGELUARAN
    ========================================= */

    public function create(Request $request)
    {
        abort_unless($request->user(), 403);

        $daftarInduk = PembukuanAkun::query()
            ->where('kelompok_akun', 'beban')
            ->where('jenis_akun', 'pengeluaran')
            ->where('is_active', true)
            ->where('is_posting', false)
            ->orderBy('kode_akun')
            ->get([
                'id',
                'kode_akun',
                'nama_akun',
            ]);

        return view(
            'pembukuan.akun.pengeluaran.create',
            compact('daftarInduk')
        );
    }


    /* =========================================
       SIMPAN AKUN PENGELUARAN
    ========================================= */

    public function store(Request $request)
    {
        abort_unless($request->user(), 403);


        // VALIDASI DATA

        $data = $request->validate([

            'kode_akun' => [
                'required',
                'string',
                'max:30',
                'regex:/^5[0-9]+$/',
                Rule::unique(
                    'pembukuan_akun',
                    'kode_akun'
                ),
            ],

            'nama_akun' => [
                'required',
                'string',
                'max:255',
            ],

            'parent_id' => [
                'required',
                'integer',
                Rule::exists('pembukuan_akun', 'id')
                    ->where('kelompok_akun', 'beban')
                    ->where('jenis_akun', 'pengeluaran')
                    ->where('is_active', true)
                    ->where('is_posting', false),
            ],

            'saldo_normal' => [
                'required',
                Rule::in(['debit', 'kredit']),
            ],

            'is_posting' => [
                'required',
                'boolean',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ], [

            'kode_akun.required' =>
                'Kode akun wajib diisi.',

            'kode_akun.regex' =>
                'Kode akun pengeluaran harus berupa angka dan diawali angka 5.',

            'kode_akun.unique' =>
                'Kode akun sudah digunakan.',

            'nama_akun.required' =>
                'Nama akun wajib diisi.',

            'parent_id.required' =>
                'Akun induk wajib dipilih.',

            'parent_id.exists' =>
                'Akun induk tidak tersedia atau tidak memenuhi ketentuan.',

            'saldo_normal.required' =>
                'Saldo normal wajib dipilih.',

            'is_posting.required' =>
                'Jenis akun wajib dipilih.',

        ]);


        // PENYIMPANAN DATABASE

        try {

            DB::transaction(function () use ($data, $request) {

                // KUNCI DAN PERIKSA AKUN INDUK

                $induk = PembukuanAkun::query()
                    ->whereKey($data['parent_id'])
                    ->where('kelompok_akun', 'beban')
                    ->where('jenis_akun', 'pengeluaran')
                    ->where('is_active', true)
                    ->where('is_posting', false)
                    ->lockForUpdate()
                    ->first();

                if (!$induk) {

                    throw ValidationException::withMessages([

                        'parent_id' =>
                            'Akun induk sudah tidak tersedia.',

                    ]);

                }


                // SIMPAN MASTER AKUN PENGELUARAN

                $akun = PembukuanAkun::create([

                    'parent_id' => $induk->id,

                    'kode_akun' => $data['kode_akun'],

                    'nama_akun' => $data['nama_akun'],

                    'kelompok_akun' => 'beban',

                    'jenis_akun' => 'pengeluaran',

                    'saldo_normal' => $data['saldo_normal'],

                    'is_posting' => (bool) $data['is_posting'],

                    'keterangan' => $data['keterangan'] ?? null,

                    'is_active' => true,

                    'user_id' => $request->user()->id,

                ]);


                // CATAT RIWAYAT PEMBUATAN AKUN

                PembukuanAkunRiwayat::create([

                    'akun_id' => $akun->id,

                    'jenis_aktivitas' => 'buat',

                    'data_sebelum' => null,

                    'data_sesudah' => $akun->getAttributes(),

                    'alasan' => null,

                    'user_id' => $request->user()->id,

                    'nama_pengguna' => $request->user()->name,

                    'created_at' => now(),

                ]);

            }, 5);

        } catch (UniqueConstraintViolationException $exception) {

            throw ValidationException::withMessages([

                'kode_akun' => 'Kode akun sudah digunakan.',

            ]);

        }


        // KEMBALI KE DASHBOARD

        return redirect()
            ->route('pembukuan.akun.pengeluaran')
            ->with(
                'success',
                'Akun pengeluaran berhasil ditambahkan.'
            );
    }

    /* =========================================
       FORM EDIT AKUN PENGELUARAN
    ========================================= */

    public function edit(Request $request, int $akunId)
    {
        abort_unless($request->user(), 403);


        // AMBIL DATA AKUN PENGELUARAN

        $akun = PembukuanAkun::query()
            ->where('kelompok_akun', 'beban')
            ->where('jenis_akun', 'pengeluaran')
            ->findOrFail($akunId);


        // LINDUNGI AKUN INDUK BAKU

        abort_if(
            $akun->parent_id === null,
            403,
            'Akun induk baku pengeluaran tidak dapat diedit.'
        );


        // AMBIL SELURUH AKUN PENGELUARAN

        $semuaAkun = PembukuanAkun::query()
            ->where('kelompok_akun', 'beban')
            ->where('jenis_akun', 'pengeluaran')
            ->orderBy('kode_akun')
            ->get();


        // CEGAH PEMILIHAN AKUN SENDIRI
        // DAN SELURUH AKUN TURUNANNYA

        $akunTerlarang = [$akun->id];

        do {

            $jumlahSebelumnya = count($akunTerlarang);

            foreach ($semuaAkun as $item) {

                if (
                    in_array(
                        $item->parent_id,
                        $akunTerlarang,
                        true
                    )
                    &&
                    !in_array(
                        $item->id,
                        $akunTerlarang,
                        true
                    )
                ) {

                    $akunTerlarang[] = $item->id;

                }

            }

        } while (
            count($akunTerlarang) > $jumlahSebelumnya
        );


        // DAFTAR AKUN INDUK YANG DAPAT DIPILIH

        $daftarInduk = $semuaAkun
            ->filter(function ($item) use ($akunTerlarang) {

                return $item->is_active
                    && !$item->is_posting
                    && !in_array(
                        $item->id,
                        $akunTerlarang,
                        true
                    );

            })
            ->values();


        // PERIKSA KEBERADAAN SUBAKUN

        $memilikiSubakun = $akun->anak()->exists();


        // VERSI DATA UNTUK PENCEGAHAN KONFLIK

        $versiData = $this->versiAkun($akun);


        // RIWAYAT AKTIVITAS

        $riwayat = $akun->riwayat()->get();


        // TAMPILKAN FORM EDIT

        return view(
            'pembukuan.akun.pengeluaran.edit',
            compact(
                'akun',
                'daftarInduk',
                'memilikiSubakun',
                'versiData',
                'riwayat'
            )
        );
    }

    /* =========================================
       SIMPAN PERUBAHAN AKUN PENGELUARAN
    ========================================= */

    public function update(Request $request, int $akunId)
    {
        abort_unless($request->user(), 403);


        // VALIDASI DATA

        $data = $request->validate([

            'kode_akun' => [
                'required',
                'string',
                'max:30',
                'regex:/^5[0-9]+$/',
                Rule::unique(
                    'pembukuan_akun',
                    'kode_akun'
                )->ignore($akunId),
            ],

            'nama_akun' => [
                'required',
                'string',
                'max:255',
            ],

            'parent_id' => [
                'required',
                'integer',
                Rule::exists('pembukuan_akun', 'id')
                    ->where('kelompok_akun', 'beban')
                    ->where('jenis_akun', 'pengeluaran')
                    ->where('is_active', true)
                    ->where('is_posting', false),
            ],

            'saldo_normal' => [
                'required',
                Rule::in(['debit', 'kredit']),
            ],

            'is_posting' => [
                'required',
                'boolean',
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

            'versi_data' => [
                'required',
                'string',
                'regex:/^[a-f0-9]{64}$/',
            ],

        ], [

            'kode_akun.required' =>
                'Kode akun wajib diisi.',

            'kode_akun.regex' =>
                'Kode akun pengeluaran harus berupa angka dan diawali angka 5.',

            'kode_akun.unique' =>
                'Kode akun sudah digunakan.',

            'nama_akun.required' =>
                'Nama akun wajib diisi.',

            'parent_id.required' =>
                'Akun induk wajib dipilih.',

            'parent_id.exists' =>
                'Akun induk tidak tersedia atau tidak memenuhi ketentuan.',

            'saldo_normal.required' =>
                'Saldo normal wajib dipilih.',

            'is_posting.required' =>
                'Jenis akun wajib dipilih.',

            'alasan.required' =>
                'Alasan perubahan wajib diisi.',

            'versi_data.required' =>
                'Versi data tidak tersedia. Silakan buka ulang halaman edit.',

            'versi_data.regex' =>
                'Versi data tidak valid. Silakan buka ulang halaman edit.',

        ]);


        // SIMPAN PERUBAHAN DALAM TRANSAKSI

        try {

            DB::transaction(function () use (
                $data,
                $request,
                $akunId
            ) {

                // KUNCI SELURUH AKUN PENGELUARAN

                $semuaAkun = PembukuanAkun::query()
                    ->where('kelompok_akun', 'beban')
                    ->where('jenis_akun', 'pengeluaran')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');


                // AMBIL AKUN YANG AKAN DIUBAH

                $akun = $semuaAkun->get($akunId);

                abort_unless($akun, 404);


                // LINDUNGI AKUN INDUK BAKU

                abort_if(
                    $akun->parent_id === null,
                    403,
                    'Akun induk baku pengeluaran tidak dapat diedit.'
                );


                // PERIKSA VERSI DATA

                if (
                    !hash_equals(
                        $this->versiAkun($akun),
                        $data['versi_data']
                    )
                ) {

                    throw ValidationException::withMessages([

                        'versi_data' =>
                            'Data akun telah berubah. Silakan buka ulang halaman edit.',

                    ]);

                }


                // PERIKSA AKUN INDUK

                $induk = $semuaAkun->get(
                    (int) $data['parent_id']
                );

                if (
                    !$induk
                    || !$induk->is_active
                    || $induk->is_posting
                ) {

                    throw ValidationException::withMessages([

                        'parent_id' =>
                            'Akun induk tidak tersedia atau tidak memenuhi ketentuan.',

                    ]);

                }


                // CEGAH HUBUNGAN AKUN MELINGKAR

                $parentId = $induk->id;

                $akunDikunjungi = [];

                while ($parentId !== null) {

                    if (
                        (int) $parentId === (int) $akun->id
                        ||
                        in_array(
                            (int) $parentId,
                            $akunDikunjungi,
                            true
                        )
                    ) {

                        throw ValidationException::withMessages([

                            'parent_id' =>
                                'Akun induk tidak boleh membentuk hubungan akun melingkar.',

                        ]);

                    }

                    $akunDikunjungi[] = (int) $parentId;

                    $parent = $semuaAkun->get(
                        (int) $parentId
                    );

                    if (
                        !$parent
                        || !$parent->is_active
                        || $parent->is_posting
                    ) {

                        throw ValidationException::withMessages([

                            'parent_id' =>
                                'Struktur akun induk tidak valid atau tidak aktif.',

                        ]);

                    }

                    $parentId = $parent->parent_id;

                }


                // PERIKSA KEBERADAAN SUBAKUN

                if (
                    (bool) $data['is_posting']
                    && $akun->anak()->exists()
                ) {

                    throw ValidationException::withMessages([

                        'is_posting' =>
                            'Akun yang memiliki subakun tidak dapat diubah menjadi Posting.',

                    ]);

                }


                // VALIDASI ALASAN PERUBAHAN

                $alasan = trim($data['alasan']);

                if ($alasan === '') {

                    throw ValidationException::withMessages([

                        'alasan' =>
                            'Alasan perubahan wajib diisi.',

                    ]);

                }


                // SIMPAN SNAPSHOT SEBELUM PERUBAHAN

                $dataSebelum = $akun->getAttributes();


                // TERAPKAN PERUBAHAN AKUN

                $akun->fill([

                    'kode_akun' => $data['kode_akun'],

                    'nama_akun' => $data['nama_akun'],

                    'parent_id' => $induk->id,

                    'saldo_normal' => $data['saldo_normal'],

                    'is_posting' => (bool) $data['is_posting'],

                    'keterangan' => $data['keterangan'] ?? null,

                ]);


                // PASTIKAN TERDAPAT PERUBAHAN

                if (!$akun->isDirty()) {

                    throw ValidationException::withMessages([

                        'nama_akun' =>
                            'Tidak terdapat perubahan data akun.',

                    ]);

                }


                // SIMPAN PERUBAHAN

                if (!$akun->save()) {

                    throw new \RuntimeException(
                        'Perubahan akun pengeluaran gagal disimpan.'
                    );

                }

                $akun->refresh();


                // CATAT RIWAYAT PERUBAHAN

                PembukuanAkunRiwayat::create([

                    'akun_id' => $akun->id,

                    'jenis_aktivitas' => 'edit',

                    'data_sebelum' => $dataSebelum,

                    'data_sesudah' => $akun->getAttributes(),

                    'alasan' => $alasan,

                    'user_id' => $request->user()->id,

                    'nama_pengguna' => $request->user()->name,

                    'created_at' => now(),

                ]);

            }, 5);

        } catch (UniqueConstraintViolationException $exception) {

            throw ValidationException::withMessages([

                'kode_akun' => 'Kode akun sudah digunakan.',

            ]);

        }


        // KEMBALI KE DASHBOARD

        return redirect()
            ->route('pembukuan.akun.pengeluaran')
            ->with(
                'success',
                'Perubahan akun pengeluaran berhasil disimpan.'
            );
    }


    
/* =========================================
   UBAH STATUS AKUN PENGELUARAN
========================================= */

public function ubahStatus(Request $request, int $akunId)
{
    abort_unless($request->user(), 403);


    // VALIDASI PERMINTAAN

    $data = $request->validate([

        'is_active' => [
            'required',
            'boolean',
        ],

        'alasan' => [
            'required',
            'string',
            'max:5000',
        ],

        'versi_data' => [
            'required',
            'string',
            'regex:/^[a-f0-9]{64}$/',
        ],

    ], [

        'is_active.required' =>
            'Status akun wajib ditentukan.',

        'is_active.boolean' =>
            'Status akun tidak valid.',

        'alasan.required' =>
            'Alasan perubahan status wajib diisi.',

        'alasan.max' =>
            'Alasan perubahan maksimal 5000 karakter.',

        'versi_data.required' =>
            'Versi data tidak tersedia. Muat ulang halaman.',

        'versi_data.regex' =>
            'Versi data tidak valid. Muat ulang halaman.',

    ]);


    // STATUS TUJUAN DAN ALASAN

    $statusBaru = (bool) $data['is_active'];

    $alasan = trim($data['alasan']);

    if ($alasan === '') {

        throw ValidationException::withMessages([

            'alasan' =>
                'Alasan perubahan status wajib diisi.',

        ]);

    }


    // TRANSAKSI PERUBAHAN STATUS

    $hasil = DB::transaction(function () use (
        $request,
        $data,
        $akunId,
        $statusBaru,
        $alasan
    ) {

        // KUNCI HIERARKI MASTER AKUN PENGELUARAN

        $semuaAkun = PembukuanAkun::query()
    ->where('kelompok_akun', 'beban')
    ->where('jenis_akun', 'pengeluaran')
    ->orderBy('id')
    ->lockForUpdate()
    ->get()
    ->keyBy('id');

        // AMBIL AKUN

        $akun = $semuaAkun->get($akunId);

        abort_unless($akun, 404);


        // LINDUNGI AKUN INDUK UTAMA

        abort_if(
    $akun->parent_id === null,
    403,
    'Status akun induk baku pengeluaran tidak dapat diubah.'
);


        // PERIKSA VERSI DATA

        abort_unless(

            hash_equals(
                $this->versiAkun($akun),
                $data['versi_data']
            ),

            409,

            'Data akun telah berubah. '
            . 'Muat ulang halaman sebelum melanjutkan.'

        );


        // CEGAH PERUBAHAN STATUS YANG SAMA

        if ($akun->is_active === $statusBaru) {

            throw ValidationException::withMessages([

                'is_active' =>
                    'Akun sudah memiliki status tersebut.',

            ]);

        }


        /* =========================================
           VALIDASI PENONAKTIFAN AKUN
        ========================================= */

        if (!$statusBaru) {

            // IDENTIFIKASI SELURUH TURUNAN AKUN

            $daftarTurunan = [$akun->id];

            do {

                $jumlahSebelum = count($daftarTurunan);

                foreach ($semuaAkun as $item) {

                    if (
                        in_array(
                            $item->parent_id,
                            $daftarTurunan
                        ) &&
                        !in_array(
                            $item->id,
                            $daftarTurunan
                        )
                    ) {

                        $daftarTurunan[] = $item->id;

                    }

                }

            } while (
                count($daftarTurunan) > $jumlahSebelum
            );


            // PERIKSA SUBAKUN AKTIF

            $memilikiSubakunAktif = $semuaAkun
                ->contains(function ($item) use (
                    $akun,
                    $daftarTurunan
                ) {

                    return $item->id !== $akun->id
                        && in_array(
                            $item->id,
                            $daftarTurunan
                        )
                        && $item->is_active;

                });


            if ($memilikiSubakunAktif) {

                throw ValidationException::withMessages([

                    'is_active' =>
                        'Akun tidak dapat dinonaktifkan '
                        . 'karena masih memiliki subakun aktif.',

                ]);

            }

        }


        /* =========================================
           VALIDASI PENGAKTIFAN KEMBALI
        ========================================= */

        if ($statusBaru) {

            $idInduk = $akun->parent_id;

            $sudahDiperiksa = [$akun->id];

            while ($idInduk !== null) {

                // CEGAH HIERARKI MELINGKAR

                if (in_array(
                    $idInduk,
                    $sudahDiperiksa
                )) {

                    throw ValidationException::withMessages([

                        'is_active' =>
                            'Hierarki akun tidak valid.',

                    ]);

                }

                $sudahDiperiksa[] = $idInduk;


                // PERIKSA AKUN INDUK

                $induk = $semuaAkun->get($idInduk);

                if (
                    !$induk ||
                    !$induk->is_active ||
                    $induk->is_posting
                ) {

                    throw ValidationException::withMessages([

                        'is_active' =>
                            'Akun tidak dapat diaktifkan '
                            . 'karena hierarki akun induk '
                            . 'tidak memenuhi ketentuan.',

                    ]);

                }

                $idInduk = $induk->parent_id;

            }

        }


        // SNAPSHOT SEBELUM PERUBAHAN

        $dataSebelum = $akun->getAttributes();


        // SIMPAN STATUS BARU

        $akun->is_active = $statusBaru;

        if (!$akun->save()) {

            throw new \RuntimeException(
                'Perubahan status akun gagal disimpan.'
            );

        }

        $akun->refresh();


        // CATAT RIWAYAT AKTIVITAS

        PembukuanAkunRiwayat::create([

            'akun_id' => $akun->id,

            'jenis_aktivitas' => $statusBaru
                ? 'aktifkan'
                : 'nonaktifkan',

            'data_sebelum' => $dataSebelum,

            'data_sesudah' => $akun->getAttributes(),

            'alasan' => $alasan,

            'user_id' => $request->user()->id,

            'nama_pengguna' => $request->user()->name,

            'created_at' => now(),

        ]);


        // HASIL PERUBAHAN STATUS

        return [

            'id' => $akun->id,

            'kode_akun' => $akun->kode_akun,

            'nama_akun' => $akun->nama_akun,

            'is_active' => $akun->is_active,

        ];

    }, 5);


    // RESPONSE BERHASIL

    return response()->json([

        'success' => true,

        'message' => $statusBaru
    ? 'Akun pengeluaran berhasil diaktifkan.'
    : 'Akun pengeluaran berhasil dinonaktifkan.',

        'data' => $hasil,

        'redirect' => route('pembukuan.akun.pengeluaran'),

    ]);
}
    /* =========================================
       IDENTIFIKASI VERSI DATA AKUN
    ========================================= */

    private function versiAkun(PembukuanAkun $akun): string
    {
        return hash(
            'sha256',
            json_encode(
                [
                    $akun->getAttributes(),
                    $akun->riwayat()->max('id'),
                ],
                JSON_THROW_ON_ERROR
            )
        );
    }


}
