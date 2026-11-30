<?php

namespace App\Http\Controllers;

use App\Models\PembukuanAkun;
use App\Models\PembukuanAkunRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;


class PembukuanAkunPemasukanController extends Controller
{
    /* =========================================
       DASHBOARD DAN DAFTAR AKUN PEMASUKAN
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


        // QUERY DASAR MASTER AKUN PEMASUKAN

        $queryDasar = PembukuanAkun::query()
            ->where('kelompok_akun', 'pendapatan')
            ->where('jenis_akun', 'pemasukan');


        // STATISTIK AKUN PEMASUKAN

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


        // DAFTAR AKUN PEMASUKAN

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
            'pembukuan.akun.pemasukan.index',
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
       FORM TAMBAH AKUN PEMASUKAN
    ========================================= */

    public function create(Request $request)
    {
        abort_unless($request->user(), 403);

        $daftarInduk = PembukuanAkun::query()
            ->where('kelompok_akun', 'pendapatan')
            ->where('jenis_akun', 'pemasukan')
            ->where('is_active', true)
            ->where('is_posting', false)
            ->orderBy('kode_akun')
            ->get([
                'id',
                'kode_akun',
                'nama_akun',
            ]);

        return view(
            'pembukuan.akun.pemasukan.create',
            compact('daftarInduk')
        );
    }


    /* =========================================
       SIMPAN AKUN PEMASUKAN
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
                'regex:/^4[0-9]+$/',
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
                    ->where('kelompok_akun', 'pendapatan')
                    ->where('jenis_akun', 'pemasukan')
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
                'Kode akun pemasukan harus berupa angka dan diawali angka 4.',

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
                    ->where('kelompok_akun', 'pendapatan')
                    ->where('jenis_akun', 'pemasukan')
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


                // SIMPAN MASTER AKUN PEMASUKAN

                $akun = PembukuanAkun::create([

                    'parent_id' => $induk->id,

                    'kode_akun' => $data['kode_akun'],

                    'nama_akun' => $data['nama_akun'],

                    'kelompok_akun' => 'pendapatan',

                    'jenis_akun' => 'pemasukan',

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
            ->route('pembukuan.akun.pemasukan')
            ->with(
                'success',
                'Akun pemasukan berhasil ditambahkan.'
            );
    }
        /* =========================================
       FORM EDIT AKUN PEMASUKAN
    ========================================= */

    public function edit(Request $request, int $akunId)
    {
        abort_unless($request->user(), 403);

        $akun = PembukuanAkun::query()
            ->where('kelompok_akun', 'pendapatan')
            ->where('jenis_akun', 'pemasukan')
            ->findOrFail($akunId);


        // LINDUNGI AKUN INDUK UTAMA

        abort_if(
            $akun->parent_id === null,
            403,
            'Akun induk utama tidak dapat diubah.'
        );


        // IDENTIFIKASI AKUN PENDAPATAN UTAMA

        $akunUtama = in_array(
            (string) $akun->kode_akun,
            ['4100', '4200', '4300'],
            true
        );


        // DAFTAR MASTER AKUN PEMASUKAN

        $semuaAkun = PembukuanAkun::query()
            ->where('kelompok_akun', 'pendapatan')
            ->where('jenis_akun', 'pemasukan')
            ->orderBy('kode_akun')
            ->get();


        // IDENTIFIKASI AKUN DAN SELURUH TURUNANNYA

        $akunTerlarang = [$akun->id];

        do {

            $jumlahSebelum = count($akunTerlarang);

            foreach ($semuaAkun as $item) {

                if (
                    in_array($item->parent_id, $akunTerlarang) &&
                    !in_array($item->id, $akunTerlarang)
                ) {

                    $akunTerlarang[] = $item->id;

                }

            }

        } while (
            count($akunTerlarang) > $jumlahSebelum
        );


        // PILIHAN AKUN INDUK YANG VALID

        $daftarInduk = $semuaAkun
            ->filter(function ($item) use (
                $akunTerlarang,
                $akunUtama,
                $akun
            ) {

                if (
                    $akunUtama &&
                    (int) $item->id !== (int) $akun->parent_id
                ) {
                    return false;
                }

                return $item->is_active
                    && !$item->is_posting
                    && !in_array(
                        $item->id,
                        $akunTerlarang
                    );

            })
            ->values();


        // INFORMASI SUBAKUN

        $memilikiSubakun = $akun->anak()->exists();


        // VERSI DATA

        $versiData = $this->versiAkun($akun);


        // RIWAYAT AKTIVITAS

        $riwayat = $akun->riwayat()->get();


        // TAMPILKAN FORMULIR EDIT

        return view(
            'pembukuan.akun.pemasukan.edit',
            compact(
                'akun',
                'akunUtama',
                'daftarInduk',
                'memilikiSubakun',
                'versiData',
                'riwayat'
            )
        );
    }

    /* =========================================
       UPDATE AKUN PEMASUKAN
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
                'regex:/^4[0-9]+$/',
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
                    ->where('kelompok_akun', 'pendapatan')
                    ->where('jenis_akun', 'pemasukan')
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

            'kode_akun.unique' =>
                'Kode akun sudah digunakan.',

            'kode_akun.regex' =>
                'Kode akun pemasukan harus diawali angka 4.',

            'nama_akun.required' =>
                'Nama akun wajib diisi.',

            'parent_id.required' =>
                'Akun induk wajib dipilih.',

            'parent_id.exists' =>
                'Akun induk tidak memenuhi ketentuan.',

            'alasan.required' =>
                'Alasan perubahan wajib diisi.',

            'versi_data.required' =>
                'Versi data tidak tersedia. Muat ulang halaman.',

        ]);


        // TRANSAKSI PENYIMPANAN

        try {

            DB::transaction(function () use (
                $data,
                $request,
                $akunId
            ) {

                // KUNCI HIERARKI MASTER AKUN PEMASUKAN

                $semuaAkun = PembukuanAkun::query()
                    ->where('kelompok_akun', 'pendapatan')
                    ->where('jenis_akun', 'pemasukan')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');


                // AMBIL AKUN YANG AKAN DIUBAH

                $akun = $semuaAkun->get($akunId);

                abort_unless($akun, 404);


                // LINDUNGI AKUN INDUK UTAMA

                abort_if(
                    $akun->parent_id === null,
                    403,
                    'Akun induk utama tidak dapat diubah.'
                );


                // PERIKSA VERSI DATA

                if (!hash_equals(
                    $this->versiAkun($akun),
                    $data['versi_data']
                )) {

                    throw ValidationException::withMessages([

                        'versi_data' =>
                            'Data akun telah berubah. '
                            . 'Muat ulang halaman sebelum melanjutkan.',

                    ]);

                }


                // IDENTIFIKASI AKUN PENDAPATAN UTAMA

                $akunUtama = in_array(
                    (string) $akun->kode_akun,
                    ['4100', '4200', '4300'],
                    true
                );


                // LINDUNGI STRUKTUR AKUN PENDAPATAN UTAMA

                if ($akunUtama) {

                    $kesalahan = [];

                    if (
                        (string) $data['kode_akun'] !==
                        (string) $akun->kode_akun
                    ) {

                        $kesalahan['kode_akun'] =
                            'Kode akun pendapatan utama tidak dapat diubah.';

                    }

                    if (
                        (int) $data['parent_id'] !==
                        (int) $akun->parent_id
                    ) {

                        $kesalahan['parent_id'] =
                            'Akun induk pendapatan utama tidak dapat diubah.';

                    }

                    if ($data['saldo_normal'] !== 'kredit') {

                        $kesalahan['saldo_normal'] =
                            'Saldo normal akun pendapatan utama harus Kredit.';

                    }

                    if (!(bool) $data['is_posting']) {

                        $kesalahan['is_posting'] =
                            'Akun pendapatan utama harus berupa akun Posting.';

                    }

                    if (!empty($kesalahan)) {

                        throw ValidationException::withMessages(
                            $kesalahan
                        );

                    }

                }


                // VALIDASI AKUN INDUK

                $induk = $semuaAkun->get(
                    (int) $data['parent_id']
                );

                if (
                    !$induk ||
                    !$induk->is_active ||
                    $induk->is_posting
                ) {

                    throw ValidationException::withMessages([

                        'parent_id' =>
                            'Akun induk tidak tersedia.',

                    ]);

                }


                // CEGAH HIERARKI MELINGKAR

                $idDiperiksa = $induk->id;

                $sudahDiperiksa = [];

                while ($idDiperiksa !== null) {

                    if (
                        (int) $idDiperiksa === (int) $akun->id ||
                        in_array(
                            $idDiperiksa,
                            $sudahDiperiksa
                        )
                    ) {

                        throw ValidationException::withMessages([

                            'parent_id' =>
                                'Akun induk tidak boleh menunjuk '
                                . 'dirinya sendiri atau turunannya.',

                        ]);

                    }

                    $sudahDiperiksa[] = $idDiperiksa;

                    $akunDiperiksa = $semuaAkun->get(
                        $idDiperiksa
                    );

                    if (!$akunDiperiksa) {

                        throw ValidationException::withMessages([

                            'parent_id' =>
                                'Hierarki akun induk tidak valid.',

                        ]);

                    }

                    if (!$akunDiperiksa->is_active) {

                        throw ValidationException::withMessages([

                            'parent_id' =>
                                'Hierarki akun induk memiliki akun nonaktif.',

                        ]);

                    }

                    $idDiperiksa = $akunDiperiksa->parent_id;

                }


                // CEGAH AKUN INDUK MENJADI POSTING

                if (
                    (bool) $data['is_posting'] &&
                    $akun->anak()->exists()
                ) {

                    throw ValidationException::withMessages([

                        'is_posting' =>
                            'Akun yang memiliki subakun '
                            . 'tidak dapat menjadi akun posting.',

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


                // SNAPSHOT SEBELUM PERUBAHAN

                $dataSebelum = $akun->getAttributes();


                // PERBARUI DATA AKUN

                $akun->fill([

                    'kode_akun' => $data['kode_akun'],

                    'nama_akun' => $data['nama_akun'],

                    'parent_id' => $induk->id,

                    'saldo_normal' => $data['saldo_normal'],

                    'is_posting' => (bool) $data['is_posting'],

                    'keterangan' => $data['keterangan'] ?? null,

                ]);


                // CEGAH PENYIMPANAN TANPA PERUBAHAN

                if (!$akun->isDirty()) {

                    throw ValidationException::withMessages([

                        'perubahan' =>
                            'Tidak terdapat perubahan data akun.',

                    ]);

                }


                // SIMPAN PERUBAHAN

                $akun->save();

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
            ->route('pembukuan.akun.pemasukan')
            ->with(
                'success',
                'Perubahan akun pemasukan berhasil disimpan.'
            );
    }


    /* =========================================
       PERUBAHAN STATUS AKUN PEMASUKAN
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

            // KUNCI HIERARKI MASTER AKUN PEMASUKAN

            $semuaAkun = PembukuanAkun::query()
                ->where('kelompok_akun', 'pendapatan')
                ->where('jenis_akun', 'pemasukan')
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');


            // AMBIL AKUN

            $akun = $semuaAkun->get($akunId);

            abort_unless($akun, 404);


            // IDENTIFIKASI AKUN BAKU PEMASUKAN

            $akunBaku = in_array(
                (string) $akun->kode_akun,
                ['4000', '4100', '4200', '4300'],
                true
            );


            // LINDUNGI AKUN BAKU DAN AKUN INDUK UTAMA

            abort_if(
                !$statusBaru &&
                (
                    $akunBaku ||
                    $akun->parent_id === null
                ),
                403,
                'Akun baku pemasukan tidak dapat dinonaktifkan.'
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
                ? 'Akun pemasukan berhasil diaktifkan.'
                : 'Akun pemasukan berhasil dinonaktifkan.',

            'data' => $hasil,

            'redirect' => route('pembukuan.akun.pemasukan'),

        ]);
    }




        /* =========================================
       PENGAMANAN VERSI DATA AKUN PEMASUKAN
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

