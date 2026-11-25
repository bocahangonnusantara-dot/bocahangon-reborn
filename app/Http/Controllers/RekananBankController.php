<?php

namespace App\Http\Controllers;

use App\Models\RekananBank;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;


class RekananBankController extends Controller
{
    // ==========================================
    // 01. DAFTAR REKANAN BANK
    // ==========================================

    public function index()
    {
        $rekanans = RekananBank::with([
            'province',
            'regency'
        ])
        ->latest()
        ->paginate(10);

        $totalRekanan = RekananBank::count();

        $rekananTerbaru = RekananBank::whereMonth(
            'created_at',
            now()->month
        )
        ->whereYear('created_at', now()->year)
        ->count();

        
return view(
    'input-data.rekanan.bank-lembaga-keuangan.index',
    compact(
        'rekanans',
        'totalRekanan',
        'rekananTerbaru'
    )
);

    }

    // ==========================================
    // 02. FORM TAMBAH REKANAN BANK
    // ==========================================

    public function create()
{
    $provinces = Province::orderBy('name')->get();

    return view(
        'input-data.rekanan.bank-lembaga-keuangan.create',
        compact('provinces')
    );
}

    // ==========================================
    // 03. SIMPAN REKANAN BANK
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Identitas
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:PT,CV,Firma,Koperasi,Yayasan,Perkumpulan',

            // Administrasi
            'npwp' => 'nullable|string|max:30',
            'nib' => 'nullable|string|max:30',

            // Alamat
            'province_id' => 'nullable|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',

            'jalan' => 'nullable|string|max:500',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'kode_pos' => 'nullable|string|max:10',

            // Kontak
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

            'contact_persons.*.nama' => 'required|string|max:255',
            'contact_persons.*.tempat_lahir' => 'nullable|string|max:255',
            'contact_persons.*.tanggal_lahir' => 'nullable|date',
            'contact_persons.*.warga_negara' => 'nullable|string|max:255',
            'contact_persons.*.pekerjaan' => 'nullable|string|max:255',

            // Alamat
            'contact_persons.*.province_id' => 'nullable|string',
            'contact_persons.*.regency_id' => 'nullable|string',
            'contact_persons.*.district_id' => 'nullable|string',
            'contact_persons.*.village_id' => 'nullable|string',
            'contact_persons.*.jalan' => 'nullable|string',
            'contact_persons.*.rt' => 'nullable|string|max:3',
            'contact_persons.*.rw' => 'nullable|string|max:3',
            'contact_persons.*.kode_pos' => 'nullable|string|max:10',

            // Administrasi dan kontak
            'contact_persons.*.nik' => 'nullable|string|max:16',
            'contact_persons.*.npwp' => 'nullable|string|max:20',
            'contact_persons.*.email' => 'nullable|email|max:255',
            'contact_persons.*.no_hp' => 'nullable|string|max:20',

            // Paspor
            'contact_persons.*.passport_nomor' => 'nullable|string|max:255',
            'contact_persons.*.passport_negara' => 'nullable|string|max:255',
            'contact_persons.*.passport_berlaku' => 'nullable|date',

            // KITAS
            'contact_persons.*.kitas_nomor' => 'nullable|string|max:255',
            'contact_persons.*.kitas_negara' => 'nullable|string|max:255',
            'contact_persons.*.kitas_berlaku' => 'nullable|date',

            // Upload dokumen
            'contact_persons.*.dokumen' =>
                'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedPaths
            ) {
                // 01. Simpan identitas
                $rekanan = RekananBank::create(
                    collect($validated)->only([
                        'nama', 'jenis', 'npwp', 'nib',
                        'province_id', 'regency_id',
                        'district_id', 'village_id',
                        'jalan', 'rt', 'rw', 'kode_pos',
                        'no_telp', 'email',
                    ])->all()
                );

                // 02. Dokumen Pendirian
                foreach ([
                    'akta_pendirian',
                    'sk_pendirian'
                ] as $prefix) {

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

                    if (
                        !filled($nomor) &&
                        !filled($tanggal) &&
                        !$file &&
                        !filled($namaNotaris) &&
                        !filled($wilayah)
                    ) {
                        continue;
                    }

                    $path = null;

                    if ($file) {
                        $path = $file->store(
                            'rekanan-bank/dokumen',
                            'public'
                        );

                        $uploadedPaths[] = $path;
                    }

                    $rekanan->dokumens()->create([
                        'jenis_dokumen' => $prefix,
                        'nomor' => $nomor,
                        'tanggal' => $tanggal,
                        'nama_notaris' => $namaNotaris,
                        'wilayah_kerja' => $wilayah ?: null,
                        'file_path' => $path,
                    ]);
                }

                // 03. Riwayat Akta Perubahan
                foreach (
                    $validated['akta_perubahan'] ?? []
                    as $index => $akta
                ) {
                    $data = collect($akta)->only([
                        'nomor_akta',
                        'tanggal_akta',
                        'nama_notaris',
                        'province_id',
                        'regency_id',
                        'sk_nomor',
                        'sk_tanggal',
                        'sp_nomor',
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
                            'rekanan-bank/akta-perubahan',
                            'public'
                        );

                        $uploadedPaths[] = $path;
                        $data[$column] = $path;
                    }

                    if (!$adaData && !$adaFile) {
                        continue;
                    }

                    $rekanan->aktaPerubahans()->create($data);
                }

                
                // ==========================================
                // 04. SIMPAN CONTACT PERSON
                // ==========================================

                foreach (
                    $validated['contact_persons'] ?? []
                    as $index => $contact
                ) {

                    $data = collect($contact)->only([
                        'nama',
                        'tempat_lahir',
                        'tanggal_lahir',
                        'warga_negara',
                        'pekerjaan',
                        'province_id',
                        'regency_id',
                        'district_id',
                        'village_id',
                        'jalan',
                        'rt',
                        'rw',
                        'kode_pos',
                        'nik',
                        'npwp',
                        'email',
                        'no_hp',
                        'passport_nomor',
                        'passport_negara',
                        'passport_berlaku',
                        'kitas_nomor',
                        'kitas_negara',
                        'kitas_berlaku',
                    ])->all();

                    // Upload dokumen identitas
                    $file = $request->file(
                        "contact_persons.$index.dokumen"
                    );

                    if ($file) {
                        $path = $file->store(
                            'rekanan-bank/contact-persons',
                            'public'
                        );

                        $uploadedPaths[] = $path;

                        $data['dokumen_path'] = $path;
                    }

                    // Simpan melalui relasi
                    $rekanan->contactPersons()->create($data);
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
                    'simpan' => 'Data gagal disimpan. Periksa log aplikasi.',
                ]);
        }

        return redirect()
            ->route('input-data.rekanan-bank')
            ->with(
                'success',
                'Data Rekanan Bank/Lembaga Keuangan berhasil disimpan.'
            );
    }

    // ==========================================
    // 04. DETAIL REKANAN BANK
    // ==========================================

    public function show($id)
    {
        $rekanan = RekananBank::with([
            'province',
            'regency',
            'dokumens',
            'aktaPerubahans',
            'contactPersons',
        ])->findOrFail($id);

        return view(
            'input-data.rekanan.bank-lembaga-keuangan.show',
            compact('rekanan')
        );
    }

// Tambahkan dua method ini DI DALAM class RekananBankController,
// sebelum kurung penutup class terakhir.

public function edit($id)
{
    $rekanan = RekananBank::with(['dokumens','aktaPerubahans','contactPersons'])->findOrFail($id);
    $provinces = Province::orderBy('name')->get();
    return view('input-data.rekanan.bank-lembaga-keuangan.edit', compact('rekanan','provinces'));
}

public function update(Request $request, $id)
{
    $rekanan = RekananBank::with('dokumens')->findOrFail($id);
    $data = $request->validate([
        'nama' => 'required|string|max:255',
        'jenis' => 'required|in:PT,CV,Firma,Koperasi,Yayasan,Perkumpulan',
        'npwp' => 'nullable|string|max:30', 'nib' => 'nullable|string|max:30',
        'jalan' => 'nullable|string|max:500',
        'rt' => 'nullable|string|max:3', 'rw' => 'nullable|string|max:3',
        'kode_pos' => 'nullable|string|max:10',
        'no_telp' => 'nullable|string|max:30', 'email' => 'nullable|email|max:255',
        'province_id' => 'nullable|exists:provinces,id',
        'regency_id' => 'nullable|exists:regencies,id',
        'district_id' => 'nullable|exists:districts,id',
        'village_id' => 'nullable|exists:villages,id',
        'akta_pendirian_nomor' => 'nullable|string|max:255',
        'akta_pendirian_tanggal' => 'nullable|date',
        'akta_pendirian_notaris' => 'nullable|string|max:255',
        'akta_pendirian_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'sk_pendirian_nomor' => 'nullable|string|max:255',
        'sk_pendirian_tanggal' => 'nullable|date',
        'sk_pendirian_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);
    $uploaded = [];
    try {
        DB::transaction(function () use ($rekanan, $request, $data, &$uploaded) {
            $rekanan->update(collect($data)->only([
                'nama','jenis','npwp','nib','jalan','rt','rw','kode_pos',
                'no_telp','email','province_id','regency_id','district_id','village_id'
            ])->all());
            foreach (['akta_pendirian','sk_pendirian'] as $prefix) {
                $dok = $rekanan->dokumens()->firstOrNew(['jenis_dokumen' => $prefix]);
                $dok->nomor = $data[$prefix.'_nomor'] ?? null;
                $dok->tanggal = $data[$prefix.'_tanggal'] ?? null;
                if ($prefix === 'akta_pendirian') {
                    $dok->nama_notaris = $data['akta_pendirian_notaris'] ?? null;
                }
                if ($request->hasFile($prefix.'_file')) {
                    $path = $request->file($prefix.'_file')->store('rekanan-bank/dokumen', 'public');
                    $uploaded[] = $path;
                    $dok->file_path = $path;
                }
                if ($dok->exists || filled($dok->nomor) || filled($dok->tanggal) || filled($dok->file_path) || filled($dok->nama_notaris)) {
                    $dok->save();
                }
            }
        });
    } catch (\Throwable $e) {
        foreach ($uploaded as $path) Storage::disk('public')->delete($path);
        report($e);
        return back()->withInput()->withErrors(['simpan' => 'Perubahan gagal disimpan. Periksa log aplikasi.']);
    }
    return redirect()->route('input-data.rekanan-bank.show', $rekanan->id)
        ->with('success', 'Data rekanan berhasil diperbarui.');
}

public function destroy($id)
{
    $rekanan = \App\Models\RekananBank::findOrFail($id);

    $rekanan->delete();

    return redirect('/input-data/rekanan-bank')
        ->with('success', 'Data Rekanan Bank/Lembaga Keuangan berhasil dihapus.');
}

}
