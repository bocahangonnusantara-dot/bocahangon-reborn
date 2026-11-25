<?php

namespace App\Http\Controllers;

use App\Models\KlienBadanHukum;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class KlienBadanHukumController extends Controller
{
    public function index()
    {
        $clients = KlienBadanHukum::with(['province', 'regency'])
            ->latest()
            ->paginate(10);

        $totalClients = KlienBadanHukum::count();
        $newClients = KlienBadanHukum::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('input-data.klien.badan-hukum.index', compact(
            'clients', 'totalClients', 'newClients'
        ));
    }

    public function create()
    {
        $provinces = Province::orderBy('name')->get();

        return view(
            'input-data.klien.badan-hukum.create',
            compact('provinces')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:PT,CV,Firma,Koperasi,Yayasan,Perkumpulan',

            'npwp' => 'nullable|string|max:30',
            'nib' => 'nullable|string|max:30',

            'province_id' => 'nullable|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',

            'jalan' => 'nullable|string|max:500',
            'rt' => 'nullable|string|max:5',
            'rw' => 'nullable|string|max:5',
            'kode_pos' => 'nullable|string|max:10',

            'no_telp' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',

            // Akta Pendirian
            'akta_pendirian_nomor' => 'nullable|string|max:255',
            'akta_pendirian_tanggal' => 'nullable|date',
            'akta_pendirian_notaris' => 'nullable|string|max:255',
            'akta_pendirian_province_id' => 'nullable|exists:provinces,id',
            'akta_pendirian_regency_id' => 'nullable|exists:regencies,id',
            'akta_pendirian_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            // SK Pendirian
            'sk_pendirian_nomor' => 'nullable|string|max:255',
            'sk_pendirian_tanggal' => 'nullable|date',
            'sk_pendirian_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            // Riwayat Akta Perubahan
            'akta_perubahan' => 'nullable|array',
            'akta_perubahan.*.nomor_akta' => 'nullable|string|max:255',
            'akta_perubahan.*.tanggal_akta' => 'nullable|date',
            'akta_perubahan.*.nama_notaris' => 'nullable|string|max:255',
            'akta_perubahan.*.province_id' => 'nullable|exists:provinces,id',
            'akta_perubahan.*.regency_id' => 'nullable|exists:regencies,id',
            'akta_perubahan.*.akta_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'akta_perubahan.*.sk_nomor' => 'nullable|string|max:255',
            'akta_perubahan.*.sk_tanggal' => 'nullable|date',
            'akta_perubahan.*.sk_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'akta_perubahan.*.sp_nomor' => 'nullable|string|max:255',
            'akta_perubahan.*.sp_tanggal' => 'nullable|date',
            'akta_perubahan.*.sp_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            // Contact Person
            'contact_persons' => 'nullable|array',
            'contact_persons.*.nama' => 'nullable|string|max:255',
            'contact_persons.*.jabatan' => 'nullable|string|max:255',
            'contact_persons.*.no_telp' => 'nullable|string|max:30',
            'contact_persons.*.email' => 'nullable|email|max:255',
        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedPaths
            ) {
                // 01. Simpan identitas Badan Hukum
                $client = KlienBadanHukum::create(
                    collect($validated)->only([
                        'nama',
                        'jenis',
                        'npwp',
                        'nib',
                        'province_id',
                        'regency_id',
                        'district_id',
                        'village_id',
                        'jalan',
                        'rt',
                        'rw',
                        'kode_pos',
                        'no_telp',
                        'email',
                    ])->all()
                );

                // 02. Simpan dokumen Akta Pendirian
                $this->simpanDokumen(
                    $client,
                    $request,
                    'akta_pendirian',
                    'Akta Pendirian',
                    $uploadedPaths
                );

                // 03. Simpan dokumen SK Pendirian
                $this->simpanDokumen(
                    $client,
                    $request,
                    'sk_pendirian',
                    'SK Pendirian',
                    $uploadedPaths
                );

                // 04. Simpan seluruh Akta Perubahan
                foreach (
                    $validated['akta_perubahan'] ?? []
                    as $index => $akta
                ) {
                    $adaData = collect($akta)->except([
    'akta_file',
    'sk_file',
    'sp_file',
])->contains(fn ($value) => filled($value));

$adaFile = $request->hasFile(
    "akta_perubahan.$index.akta_file"
) || $request->hasFile(
    "akta_perubahan.$index.sk_file"
) || $request->hasFile(
    "akta_perubahan.$index.sp_file"
);

if (!$adaData && !$adaFile) {
    continue;
}
                    $data = [
                        'nomor_akta' => $akta['nomor_akta'] ?? null,
                        'tanggal_akta' => $akta['tanggal_akta'] ?? null,
                        'nama_notaris' => $akta['nama_notaris'] ?? null,
                        'province_id' => $akta['province_id'] ?? null,
                        'regency_id' => $akta['regency_id'] ?? null,
                        'sk_nomor' => $akta['sk_nomor'] ?? null,
                        'sk_tanggal' => $akta['sk_tanggal'] ?? null,
                        'sp_nomor' => $akta['sp_nomor'] ?? null,
                        'sp_tanggal' => $akta['sp_tanggal'] ?? null,
                    ];

                    foreach ([
                        'akta_file' => 'akta_file_path',
                        'sk_file' => 'sk_file_path',
                        'sp_file' => 'sp_file_path',
                    ] as $input => $column) {
                        $file = $request->file(
                            "akta_perubahan.$index.$input"
                        );

                        if ($file) {
                            $path = $file->store(
                                'klien-badan-hukum/akta-perubahan',
                                'public'
                            );

                            $uploadedPaths[] = $path;
                            $data[$column] = $path;
                        }
                    }

                    $client->aktaPerubahans()->create($data);
                }

                // 05. Simpan Contact Person
                foreach (
                    $validated['contact_persons'] ?? []
                    as $contact
                ) {$adaData = collect($contact)
    ->contains(fn ($value) => filled($value));

if (!$adaData) {
    continue;
}

                    $client->contactPersons()->create([
                        'nama' => $contact['nama'] ?? null,
                        'jabatan' => $contact['jabatan'] ?? null,
                        'no_telp' => $contact['no_telp'] ?? null,
                        'email' => $contact['email'] ?? null,
                    ]);
                }
            });

        } catch (Throwable $e) {
            // Hapus file yang terlanjur diunggah
            // jika transaksi database gagal.
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'simpan' => 'Data gagal disimpan. Periksa log aplikasi.',
                ]);
        }

        return redirect()
            ->route('input-data.klien-badan-hukum')
            ->with(
                'success',
                'Data Klien Badan Hukum berhasil disimpan.'
            );
    }

    private function simpanDokumen(
        KlienBadanHukum $client,
        Request $request,
        string $prefix,
        string $jenis,
        array &$uploadedPaths
    ): void {
        $file = $request->file("{$prefix}_file");

        $path = null;

        if ($file) {
            $path = $file->store(
                'klien-badan-hukum/dokumen',
                'public'
            );

            $uploadedPaths[] = $path;
        }

        $nomor = $request->input("{$prefix}_nomor");
        $tanggal = $request->input("{$prefix}_tanggal");

        // Tidak membuat baris dokumen kosong.
        if (!$nomor && !$tanggal && !$file) {
            return;
        }

        $client->dokumens()->create([
            'jenis_dokumen' => $jenis,
            'nomor' => $nomor,
            'tanggal' => $tanggal,
            'nama_notaris' => $prefix === 'akta_pendirian'
                ? $request->input('akta_pendirian_notaris')
                : null,
            'wilayah_kerja' => $prefix === 'akta_pendirian'
                ? implode(' / ', array_filter([
                    $request->input('akta_pendirian_province_id'),
                    $request->input('akta_pendirian_regency_id'),
                ]))
                : null,
            'file_path' => $path,
        ]);
    }
    public function destroy(KlienBadanHukum $client)
{
    $paths = [];

    foreach ($client->dokumens as $dokumen) {
        if ($dokumen->file_path) {
            $paths[] = $dokumen->file_path;
        }
    }

    foreach ($client->aktaPerubahans as $akta) {
        foreach ([
            'akta_file_path',
            'sk_file_path',
            'sp_file_path'
        ] as $field) {
            if ($akta->{$field}) {
                $paths[] = $akta->{$field};
            }
        }
    }

    try {
        DB::transaction(function () use ($client) {
            $client->dokumens()->delete();
            $client->aktaPerubahans()->delete();
            $client->contactPersons()->delete();
            $client->delete();
        });
    } catch (\Throwable $e) {
        report($e);

        return back()->with(
            'error',
            'Data klien gagal dihapus.'
        );
    }

    foreach (array_unique($paths) as $path) {
        Storage::disk('public')->delete($path);
    }

    return redirect()
        ->route('input-data.klien-badan-hukum')
        ->with('success', 'Data klien berhasil dihapus.');
}

    // ==========================================
    // DETAIL KLIEN BADAN HUKUM
    // ==========================================

    public function show(KlienBadanHukum $client)
    {
        $client->load([
            'province',
            'regency',
            'dokumens',
            'aktaPerubahans',
            'contactPersons',
        ]);

        return view(
            'input-data.klien.badan-hukum.show',
            compact('client')
        );
    }

public function edit(KlienBadanHukum $client)
{
    $client->load(['dokumens', 'aktaPerubahans', 'contactPersons']);
    $klienBadanHukum = $client;
    $provinces = Province::orderBy('name')->get();

    $aktaPendirian = $client->dokumens
        ->firstWhere('jenis_dokumen', 'Akta Pendirian');
    $skPendirian = $client->dokumens
        ->firstWhere('jenis_dokumen', 'SK Pendirian');

    return view('input-data.klien.badan-hukum.edit', compact(
        'client', 'klienBadanHukum', 'provinces',
        'aktaPendirian', 'skPendirian'
    ));
}

public function update(Request $request, KlienBadanHukum $client)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'jenis' => 'required|in:PT,CV,Firma,Koperasi,Yayasan,Perkumpulan',
        'npwp' => 'nullable|string|max:30',
        'nib' => 'nullable|string|max:30',

        'province_id' => 'nullable|exists:provinces,id',
        'regency_id' => 'nullable|exists:regencies,id',
        'district_id' => 'nullable|exists:districts,id',
        'village_id' => 'nullable|exists:villages,id',

        'jalan' => 'nullable|string|max:500',
        'rt' => 'nullable|string|max:5',
        'rw' => 'nullable|string|max:5',
        'kode_pos' => 'nullable|string|max:10',
        'no_telp' => 'nullable|string|max:30',
        'email' => 'nullable|email|max:255',

        // Akta Pendirian
        'akta_pendirian_nomor' => 'nullable|string|max:255',
        'akta_pendirian_tanggal' => 'nullable|date',
        'akta_pendirian_notaris' => 'nullable|string|max:255',
        'akta_pendirian_province_id' => 'nullable|exists:provinces,id',
        'akta_pendirian_regency_id' => 'nullable|exists:regencies,id',
        'akta_pendirian_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

        // SK Pendirian
        'sk_pendirian_nomor' => 'nullable|string|max:255',
        'sk_pendirian_tanggal' => 'nullable|date',
        'sk_pendirian_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

        // Akta Perubahan
        'akta_perubahan' => 'nullable|array',
        'akta_perubahan.*.id' => 'nullable|integer',
        'akta_perubahan.*.nomor_akta' => 'nullable|string|max:255',
        'akta_perubahan.*.tanggal_akta' => 'nullable|date',
        'akta_perubahan.*.nama_notaris' => 'nullable|string|max:255',
        'akta_perubahan.*.province_id' => 'nullable|exists:provinces,id',
        'akta_perubahan.*.regency_id' => 'nullable|exists:regencies,id',
        'akta_perubahan.*.akta_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'akta_perubahan.*.sk_nomor' => 'nullable|string|max:255',
        'akta_perubahan.*.sk_tanggal' => 'nullable|date',
        'akta_perubahan.*.sk_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'akta_perubahan.*.sp_nomor' => 'nullable|string|max:255',
        'akta_perubahan.*.sp_tanggal' => 'nullable|date',
        'akta_perubahan.*.sp_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

        // Contact Person
        'contact_persons' => 'nullable|array',
        'contact_persons.*.id' => 'nullable|integer',
        'contact_persons.*.nama' => 'nullable|string|max:255',
        'contact_persons.*.jabatan' => 'nullable|string|max:255',
        'contact_persons.*.no_telp' => 'nullable|string|max:30',
        'contact_persons.*.email' => 'nullable|email|max:255',

        // ID data lama yang sengaja dihapus
        'deleted_akta_ids' => 'nullable|array',
        'deleted_akta_ids.*' => 'integer',
        'deleted_contact_ids' => 'nullable|array',
        'deleted_contact_ids.*' => 'integer',
    ]);

    $uploadedPaths = [];
    $oldPaths = [];

    try {
        DB::transaction(function () use (
            $request,
            $validated,
            $client,
            &$uploadedPaths,
            &$oldPaths
        ) {
            // 01. Identitas
            $client->update(
                collect($validated)->only([
                    'nama', 'jenis', 'npwp', 'nib',
                    'province_id', 'regency_id',
                    'district_id', 'village_id',
                    'jalan', 'rt', 'rw', 'kode_pos',
                    'no_telp', 'email',
                ])->all()
            );

            // 02. Akta Pendirian dan SK Pendirian
            foreach ([
                'akta_pendirian' => 'Akta Pendirian',
                'sk_pendirian' => 'SK Pendirian',
            ] as $prefix => $jenis) {

                $dokumen = $client->dokumens()
                    ->where('jenis_dokumen', $jenis)
                    ->first();

                $nomor = $validated["{$prefix}_nomor"] ?? null;
                $tanggal = $validated["{$prefix}_tanggal"] ?? null;

                $file = $request->file("{$prefix}_file");

                $namaNotaris = $prefix === 'akta_pendirian'
                    ? ($validated['akta_pendirian_notaris'] ?? null)
                    : null;

                $wilayah = $prefix === 'akta_pendirian'
                    ? implode(' / ', array_filter([
                        $validated['akta_pendirian_province_id'] ?? null,
                        $validated['akta_pendirian_regency_id'] ?? null,
                    ]))
                    : null;

                if (!$dokumen && !$nomor && !$tanggal
                    && !$file && !$namaNotaris && !$wilayah) {
                    continue;
                }

                $data = [
                    'jenis_dokumen' => $jenis,
                    'nomor' => $nomor,
                    'tanggal' => $tanggal,
                    'nama_notaris' => $namaNotaris,
                    'wilayah_kerja' => $wilayah ?: null,
                ];

                if ($file) {
                    $path = $file->store(
                        'klien-badan-hukum/dokumen',
                        'public'
                    );

                    $uploadedPaths[] = $path;

                    if ($dokumen?->file_path) {
                        $oldPaths[] = $dokumen->file_path;
                    }

                    $data['file_path'] = $path;
                }

                if ($dokumen) {
                    $dokumen->update($data);
                } else {
                    $client->dokumens()->create($data);
                }
            }

            // 03. Hapus Akta Perubahan yang dipilih
            $hapusAkta = $validated['deleted_akta_ids'] ?? [];

            $aktaDihapus = $client->aktaPerubahans()
                ->whereIn('id', $hapusAkta)
                ->get();

            foreach ($aktaDihapus as $akta) {
                foreach ([
                    'akta_file_path',
                    'sk_file_path',
                    'sp_file_path',
                ] as $field) {
                    if ($akta->{$field}) {
                        $oldPaths[] = $akta->{$field};
                    }
                }

                $akta->delete();
            }

            // 04. Tambah / update Akta Perubahan
            foreach ($validated['akta_perubahan'] ?? [] as $index => $aktaData) {

                $id = $aktaData['id'] ?? null;

                if ($id && in_array((int) $id, array_map(
                    'intval', $hapusAkta
                ), true)) {
                    continue;
                }

                $akta = $id
                    ? $client->aktaPerubahans()
                        ->whereKey($id)->firstOrFail()
                    : null;

                $data = collect($aktaData)->only([
                    'nomor_akta', 'tanggal_akta',
                    'nama_notaris', 'province_id',
                    'regency_id', 'sk_nomor',
                    'sk_tanggal', 'sp_nomor',
                    'sp_tanggal',
                ])->all();

                $adaData = collect($data)
                    ->contains(fn ($value) => filled($value));

                $adaFile = false;

                foreach ([
                    'akta_file' => 'akta_file_path',
                    'sk_file' => 'sk_file_path',
                    'sp_file' => 'sp_file_path',
                ] as $input => $column) {

                    $file = $request->file(
                        "akta_perubahan.$index.$input"
                    );

                    if (!$file) {
                        continue;
                    }

                    $adaFile = true;

                    $path = $file->store(
                        'klien-badan-hukum/akta-perubahan',
                        'public'
                    );

                    $uploadedPaths[] = $path;

                    if ($akta && $akta->{$column}) {
                        $oldPaths[] = $akta->{$column};
                    }

                    $data[$column] = $path;
                }

                if (!$akta && !$adaData && !$adaFile) {
                    continue;
                }

                if ($akta) {
                    $akta->update($data);
                } else {
                    $client->aktaPerubahans()->create($data);
                }
            }

            // 05. Hapus Contact Person yang dipilih
            $client->contactPersons()
                ->whereIn(
                    'id',
                    $validated['deleted_contact_ids'] ?? []
                )
                ->delete();

            // 06. Tambah / update Contact Person
            foreach ($validated['contact_persons'] ?? [] as $contact) {

                $id = $contact['id'] ?? null;

                if ($id && in_array(
                    (int) $id,
                    array_map(
                        'intval',
                        $validated['deleted_contact_ids'] ?? []
                    ),
                    true
                )) {
                    continue;
                }

                $data = collect($contact)->only([
                    'nama', 'jabatan', 'no_telp', 'email',
                ])->all();

                if ($id) {
                    $client->contactPersons()
                        ->whereKey($id)
                        ->firstOrFail()
                        ->update($data);
                } elseif (
                    collect($data)->contains(
                        fn ($value) => filled($value)
                    )
                ) {
                    $client->contactPersons()->create($data);
                }
            }
        });

    } catch (Throwable $e) {

        foreach ($uploadedPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        report($e);

        return back()
            ->withInput()
            ->withErrors([
                'simpan' => 'Perubahan gagal disimpan. Periksa log aplikasi.',
            ]);
    }

    // Hapus file lama hanya setelah transaksi berhasil.
    foreach (array_unique($oldPaths) as $path) {
        Storage::disk('public')->delete($path);
    }

    return redirect()
        ->route('input-data.klien-badan-hukum.show', $client->id)
        ->with(
            'success',
            'Data Klien Badan Hukum berhasil diperbarui.'
        );
}

}
