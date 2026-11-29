<?php

namespace App\Http\Controllers;

use App\Models\MasterDokumen;
use App\Models\MasterDokumenRiwayat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

class MasterDokumenController extends Controller
{
    /* =========================================
       01. DAFTAR SATUAN DOKUMEN
    ========================================= */

    private function daftarSatuan(): array
    {
        return [
            'lembar' => 'Lembar',
            'berkas' => 'Berkas',
            'buah' => 'Buah',
        ];
    }


    /* =========================================
       02. HALAMAN DAFTAR MASTER DOKUMEN
    ========================================= */

    public function index(Request $request)
    {
        $request->validate([
            'cari' => ['nullable', 'string', 'max:255'],
        ]);

        $cari = trim((string) $request->input('cari', ''));

        $query = MasterDokumen::query();

        if ($cari !== '') {

            $query->where(function ($q) use ($cari) {

                $q->where(
                    'nama_dokumen',
                    'like',
                    '%' . $cari . '%'
                )
                ->orWhere(
                    'singkatan',
                    'like',
                    '%' . $cari . '%'
                );
            });
        }

        $daftarDokumen = $query
            ->orderBy('nama_dokumen')
            ->orderBy('id')
            ->paginate(15)
            ->appends([
                'cari' => $cari,
            ]);

        $daftarSatuan = $this->daftarSatuan();

        return view(
            'order.master-dokumen.index',
            compact(
                'daftarDokumen',
                'daftarSatuan',
                'cari'
            )
        );
    }


    /* =========================================
       03. FORM TAMBAH MASTER DOKUMEN
    ========================================= */

    public function create()
    {
        $daftarSatuan = $this->daftarSatuan();

        return view(
            'order.master-dokumen.create',
            compact('daftarSatuan')
        );
    }


    /* =========================================
       04. SIMPAN MASTER DOKUMEN
    ========================================= */

    public function store(Request $request)
    {
        $this->simpanDokumenBaru($request);

        return redirect()
            ->route('order.master-dokumen')
            ->with(
                'success',
                'Master Dokumen berhasil ditambahkan.'
            );
    }


    /* =========================================
       05. FORM EDIT MASTER DOKUMEN
    ========================================= */

    public function edit(int $masterDokumenId)
    {
        $masterDokumen = MasterDokumen::findOrFail(
            $masterDokumenId
        );

        $daftarSatuan = $this->daftarSatuan();

        return view(
            'order.master-dokumen.edit',
            compact(
                'masterDokumen',
                'daftarSatuan'
            )
        );
    }


    /* =========================================
       06. UPDATE MASTER DOKUMEN
    ========================================= */

    public function update(
        Request $request,
        int $masterDokumenId
    ) {
        $pengguna = $request->user();

        abort_unless($pengguna, 403);

        $validated = $this->validasiDokumen(
            $request,
            $masterDokumenId
        );

        try {

            $adaPerubahan = DB::transaction(function () use (
                $masterDokumenId,
                $validated,
                $pengguna
            ) {

                $masterDokumen = MasterDokumen::query()
                    ->whereKey($masterDokumenId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $dataSebelum = $masterDokumen->getAttributes();

                $masterDokumen->fill([
                    'nama_dokumen' => $validated['nama_dokumen'],
                    'singkatan' => $validated['singkatan'] ?? null,
                    'satuan_default' => $validated['satuan_default'],
                ]);

                // TIDAK ADA PERUBAHAN DATA

                if (!$masterDokumen->isDirty()) {
                    return false;
                }

                $masterDokumen->save();

                $this->catatRiwayat(
                    $masterDokumen,
                    'edit',
                    $pengguna,
                    $dataSebelum
                );

                return true;

            }, 5);

        } catch (UniqueConstraintViolationException $exception) {

            throw ValidationException::withMessages([
                'nama_dokumen' =>
                    'Nama dokumen tersebut sudah tersedia.',
            ]);
        }

        return redirect()
            ->route('order.master-dokumen')
            ->with(
                'success',
                $adaPerubahan
                    ? 'Perubahan Master Dokumen berhasil disimpan.'
                    : 'Tidak ada perubahan Master Dokumen.'
            );
    }


    /* =========================================
       07. REFERENSI MASTER DOKUMEN
    ========================================= */

    public function referensi()
    {
        $daftarDokumen = MasterDokumen::query()
            ->select([
                'id',
                'nama_dokumen',
                'singkatan',
                'satuan_default',
            ])
            ->orderBy('nama_dokumen')
            ->orderBy('id')
            ->get();

        return response()
            ->json($daftarDokumen)
            ->header('Cache-Control', 'no-store');
    }


    /* =========================================
       08. QUICK ADD MASTER DOKUMEN
    ========================================= */

    public function quickStore(Request $request)
    {
        $masterDokumen = $this->simpanDokumenBaru(
            $request
        );

        return response()->json([
            'success' => true,

            'message' =>
                'Master Dokumen berhasil ditambahkan.',

            'data' => [
                'id' => $masterDokumen->id,
                'nama_dokumen' => $masterDokumen->nama_dokumen,
                'singkatan' => $masterDokumen->singkatan,
                'satuan_default' => $masterDokumen->satuan_default,
            ],

        ], 201);
    }


    /* =========================================
       09. VALIDASI MASTER DOKUMEN
    ========================================= */

    private function validasiDokumen(
        Request $request,
        ?int $masterDokumenId = null
    ): array {

        // NORMALISASI NAMA DOKUMEN

        $namaDokumen = $request->input('nama_dokumen');

        if (is_string($namaDokumen)) {

            $namaDokumen = trim($namaDokumen);

            $namaDokumen = preg_replace(
                '/\s+/u',
                ' ',
                $namaDokumen
            );
        }

        // NORMALISASI SINGKATAN

        $singkatan = $request->input('singkatan');

        if (is_string($singkatan)) {

            $singkatan = trim($singkatan);

            if ($singkatan === '') {
                $singkatan = null;
            }
        }

        $request->merge([
            'nama_dokumen' => $namaDokumen,
            'singkatan' => $singkatan,
        ]);

        // VALIDASI NAMA UNIK

        $aturanNamaUnik = Rule::unique(
            'master_dokumen',
            'nama_dokumen'
        );

        if ($masterDokumenId !== null) {

            $aturanNamaUnik->ignore(
                $masterDokumenId,
                'id'
            );
        }

        $validated = $request->validate([

            'nama_dokumen' => [
                'required',
                'string',
                'max:255',
                $aturanNamaUnik,
            ],

            'singkatan' => [
                'nullable',
                'string',
                'max:100',
            ],

            'satuan_default' => [
                'required',
                Rule::in(
                    array_keys($this->daftarSatuan())
                ),
            ],

        ], [

            'nama_dokumen.required' =>
                'Nama dokumen wajib diisi.',

            'nama_dokumen.string' =>
                'Nama dokumen harus berupa teks.',

            'nama_dokumen.max' =>
                'Nama dokumen maksimal 255 karakter.',

            'nama_dokumen.unique' =>
                'Nama dokumen tersebut sudah tersedia.',

            'singkatan.string' =>
                'Singkatan harus berupa teks.',

            'singkatan.max' =>
                'Singkatan maksimal 100 karakter.',

            'satuan_default.required' =>
                'Satuan dokumen wajib dipilih.',

            'satuan_default.in' =>
                'Satuan dokumen tidak valid.',

        ]);

        return $validated;
    }


    /* =========================================
       10. PENYIMPANAN DOKUMEN BARU
    ========================================= */

    private function simpanDokumenBaru(
        Request $request
    ): MasterDokumen {

        $pengguna = $request->user();

        abort_unless($pengguna, 403);

        $validated = $this->validasiDokumen(
            $request
        );

        try {

            return DB::transaction(function () use (
                $validated,
                $pengguna
            ) {

                $masterDokumen = MasterDokumen::create([

                    'nama_dokumen' =>
                        $validated['nama_dokumen'],

                    'singkatan' =>
                        $validated['singkatan'] ?? null,

                    'satuan_default' =>
                        $validated['satuan_default'],

                    'user_id' =>
                        $pengguna->id,

                ]);

                $this->catatRiwayat(
                    $masterDokumen,
                    'buat',
                    $pengguna
                );

                return $masterDokumen;

            }, 5);

        } catch (UniqueConstraintViolationException $exception) {

            throw ValidationException::withMessages([
                'nama_dokumen' =>
                    'Nama dokumen tersebut sudah tersedia.',
            ]);
        }
    }


    /* =========================================
       11. PENCATATAN RIWAYAT
    ========================================= */

    private function catatRiwayat(
        MasterDokumen $masterDokumen,
        string $jenisAktivitas,
        User $pengguna,
        ?array $dataSebelum = null
    ): void {

        MasterDokumenRiwayat::create([

            'master_dokumen_id' =>
                $masterDokumen->id,

            'jenis_aktivitas' =>
                $jenisAktivitas,

            'data_sebelum' =>
                $dataSebelum,

            'data_sesudah' =>
                $masterDokumen->getAttributes(),

            'user_id' =>
                $pengguna->id,

            'nama_pengguna' =>
                $pengguna->name,

            'created_at' =>
                now(),

        ]);
    }
}