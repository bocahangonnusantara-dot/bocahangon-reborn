<?php

namespace App\Http\Controllers;

use App\Models\RekananNotarisPpat;
use Illuminate\Http\Request;

class RekananNotarisPpatController extends Controller
{
    

public function index()
{
    $rekanans = RekananNotarisPpat::with([
        'wilayahProvince',
        'wilayahRegency',
        'province',
        'regency',
        'district',
        'village',
    ])->latest()->get();

    $totalRekanan = RekananNotarisPpat::count();

    $rekananTerbaru = RekananNotarisPpat::whereMonth(
        'created_at',
        now()->month
    )->whereYear(
        'created_at',
        now()->year
    )->count();

    return view(
        'input-data.rekanan.notaris-ppat.index',
        compact(
            'rekanans',
            'totalRekanan',
            'rekananTerbaru'
        )
    );
}


public function create()
{
    return view('input-data.rekanan.notaris-ppat.create');
}

public function store(\Illuminate\Http\Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',

        'wilayah_province_id' => 'nullable|string|max:255',
        'wilayah_regency_id' => 'nullable|string|max:255',

        'sk_notaris_nomor' => 'nullable|string|max:255',
        'sk_notaris_tanggal' => 'nullable|date',

        'sk_ppat_nomor' => 'nullable|string|max:255',
        'sk_ppat_tanggal' => 'nullable|date',

        'province_id' => 'nullable|string|max:255',
        'regency_id' => 'nullable|string|max:255',
        'district_id' => 'nullable|string|max:255',
        'village_id' => 'nullable|string|max:255',

        'jalan' => 'nullable|string',
        'rt' => 'nullable|string|max:3',
        'rw' => 'nullable|string|max:3',
        'kode_pos' => 'nullable|string|max:10',

        'no_telp' => 'nullable|string|max:30',
        'email' => 'nullable|email|max:255',
    ]);

    \App\Models\RekananNotarisPpat::create($validated);

    return redirect()
        ->route('input-data.rekanan-notaris-ppat')
        ->with('success', 'Data rekanan berhasil disimpan.');
}

public function show(RekananNotarisPpat $rekanan)
{
    return view(
        'input-data.rekanan.notaris-ppat.show',
        compact('rekanan')
    );
}

public function edit(RekananNotarisPpat $rekanan)
{
    return view(
        'input-data.rekanan.notaris-ppat.edit',
        compact('rekanan')
    );
}

public function update(
    Request $request,
    RekananNotarisPpat $rekanan
) {
    $validated = $request->validate([
        'nama' => 'required|string|max:255',

        'wilayah_province_id' => 'nullable|string|max:255',
        'wilayah_regency_id' => 'nullable|string|max:255',

        'sk_notaris_nomor' => 'nullable|string|max:255',
        'sk_notaris_tanggal' => 'nullable|date',

        'sk_ppat_nomor' => 'nullable|string|max:255',
        'sk_ppat_tanggal' => 'nullable|date',

        'province_id' => 'nullable|string|max:255',
        'regency_id' => 'nullable|string|max:255',
        'district_id' => 'nullable|string|max:255',
        'village_id' => 'nullable|string|max:255',

        'jalan' => 'nullable|string',
        'rt' => 'nullable|string|max:3',
        'rw' => 'nullable|string|max:3',
        'kode_pos' => 'nullable|string|max:10',

        'no_telp' => 'nullable|string|max:30',
        'email' => 'nullable|email|max:255',
    ]);

    $rekanan->update($validated);

    return redirect()
        ->route('input-data.rekanan-notaris-ppat')
        ->with('success', 'Data rekanan berhasil diperbarui.');
}

public function destroy(RekananNotarisPpat $rekanan)
{
    $rekanan->delete();

    return redirect()
        ->route('input-data.rekanan-notaris-ppat')
        ->with('success', 'Data rekanan berhasil dihapus.');
}

}
