<?php

namespace App\Http\Controllers;

use App\Models\ClientIndividual;
use App\Models\Regency;
use Illuminate\Http\Request;

class ClientIndividualController extends Controller
{
    
public function index(Request $request)
{
    // Pencarian teks
    $search = trim((string) $request->query('search', ''));

    // Filter Kabupaten/Kota
    $regencyId = $request->query('regency_id');

    // Ambil daftar klien beserta wilayahnya
    $clients = ClientIndividual::query()
        ->with('regency')

        // Pencarian nama, alamat, NIK, email, HP
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('jalan', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        })

        // Filter berdasarkan Kabupaten/Kota
        ->when(
            $regencyId !== null && $regencyId !== '',
            function ($query) use ($regencyId) {
                $query->where('regency_id', $regencyId);
            }
        )

        ->latest()
        ->paginate(10)
        ->withQueryString();

    // Daftar Kabupaten/Kota untuk dropdown
    $regencies = Regency::query()
        ->orderBy('name')
        ->get();

    // Statistik dashboard
    $totalClients = ClientIndividual::count();

    $newClients = ClientIndividual::where(
        'created_at',
        '>=',
        now()->startOfMonth()
    )->count();

    return view(
        'input-data.klien.perorangan.index',
        compact(
            'clients',
            'regencies',
            'totalClients',
            'newClients'
        )
    );
}


public function create()
{
    return view('input-data.klien.perorangan.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'tempat_lahir' => 'nullable|string|max:255',
        'tanggal_lahir' => 'nullable|date',
        'warga_negara' => 'required|string|max:255',
        'pekerjaan' => 'nullable|string|max:255',

        'province_id' => 'nullable|integer|exists:provinces,id',
        'regency_id' => 'nullable|integer|exists:regencies,id',
        'district_id' => 'nullable|integer|exists:districts,id',
        'village_id' => 'nullable|integer|exists:villages,id',

        'jalan' => 'nullable|string',
        'rt' => 'nullable|string|max:3',
        'rw' => 'nullable|string|max:3',
        'kode_pos' => 'nullable|string|max:10',

        'nik' => 'nullable|digits:16',
        'npwp' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'no_hp' => 'nullable|string|max:25',

        'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    if ($request->hasFile('dokumen')) {
        $validated['dokumen_path'] = $request
            ->file('dokumen')
            ->store('klien-perorangan', 'public');
    }

    unset($validated['dokumen']);

    ClientIndividual::create($validated);

   return redirect()
    ->route('input-data.klien-perorangan')
    ->with('success', 'Data klien perorangan berhasil disimpan.');

}

public function show(ClientIndividual $client)
{
    $client->load([
        'province',
        'regency',
        'district',
        'village',
    ]);

    return view(
        'input-data.klien.perorangan.show',
        compact('client')
    );
}

public function print(ClientIndividual $client)
{
    $client->load([
        'province',
        'regency',
        'district',
        'village',
    ]);

    return view(
        'input-data.klien.perorangan.print',
        compact('client')
    );
}

public function edit(ClientIndividual $client)
{
    return view(
        'input-data.klien.perorangan.edit',
        compact('client')
    );
}

public function update(Request $request, ClientIndividual $client)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'tempat_lahir' => 'nullable|string|max:255',
        'tanggal_lahir' => 'nullable|date',
        'warga_negara' => 'required|string|max:255',
        'pekerjaan' => 'nullable|string|max:255',

        'province_id' => 'nullable|integer|exists:provinces,id',
        'regency_id' => 'nullable|integer|exists:regencies,id',
        'district_id' => 'nullable|integer|exists:districts,id',
        'village_id' => 'nullable|integer|exists:villages,id',

        'jalan' => 'nullable|string',
        'rt' => 'nullable|string|max:3',
        'rw' => 'nullable|string|max:3',
        'kode_pos' => 'nullable|string|max:10',

        'nik' => 'nullable|digits:16',
        'npwp' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'no_hp' => 'nullable|string|max:25',

        'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    if ($request->hasFile('dokumen')) {
        $validated['dokumen_path'] = $request
            ->file('dokumen')
            ->store('klien-perorangan', 'public');
    }

    unset($validated['dokumen']);

    $client->update($validated);

    return redirect()
        ->route('input-data.klien-perorangan.show', $client)
        ->with('success', 'Data klien berhasil diperbarui.');
}

public function destroy(ClientIndividual $client)
{
    // Hapus dokumen yang tersimpan, jika ada.
    if ($client->dokumen_path) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($client->dokumen_path);
    }

    // Hapus data klien dari database.
    $client->delete();

    return redirect()
        ->route('input-data.klien-perorangan')
        ->with('success', 'Data klien berhasil dihapus.');
}

}