<?php

namespace App\Http\Controllers;

use App\Models\ClientIndividual;
use App\Models\Regency;
use Illuminate\Http\Request;
use App\Services\Tenancy\ClientIndividualTenant;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ClientIndividualController extends Controller
{
    
public function index(Request $request)
{
    $tenant = app(ClientIndividualTenant::class)->resolve();
    // Pencarian teks
    $search = trim((string) $request->query('search', ''));

    // Filter Kabupaten/Kota
    $regencyId = $request->query('regency_id');

    // Ambil daftar klien beserta wilayahnya
    $clients = ClientIndividual::query()->where('tenant_id', $tenant)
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
    $totalClients = ClientIndividual::where('tenant_id', $tenant)->count();

    $newClients = ClientIndividual::where('tenant_id', $tenant)->where(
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
    app(ClientIndividualTenant::class)->resolve();
    return view('input-data.klien.perorangan.create');
}

public function store(Request $request)
{
    $tenant = app(ClientIndividualTenant::class)->resolve();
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
            ->store('klien-perorangan/tenant-'.$tenant, 'local');
        abort_unless($validated['dokumen_path'], 500);
    }

    unset($validated['dokumen']);

    $client = new ClientIndividual($validated);
    $client->tenant_id = $tenant;
    $client->save();

   return redirect()
    ->route('input-data.klien-perorangan')
    ->with('success', 'Data klien perorangan berhasil disimpan.');

}

public function show(ClientIndividual $client)
{
    $tenant = $this->authorizeClient($client);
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
    $tenant = $this->authorizeClient($client);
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
    $tenant = $this->authorizeClient($client);
    return view(
        'input-data.klien.perorangan.edit',
        compact('client')
    );
}

public function update(Request $request, ClientIndividual $client)
{
    $tenant = $this->authorizeClient($client);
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
            ->store('klien-perorangan/tenant-'.$tenant, 'local');
        abort_unless($validated['dokumen_path'], 500);
    }

    unset($validated['dokumen']);

    $client->update($validated);

    return redirect()
        ->route('input-data.klien-perorangan.show', $client)
        ->with('success', 'Data klien berhasil diperbarui.');
}

public function destroy(ClientIndividual $client)
{
    $tenant = $this->authorizeClient($client);
    foreach (['estimasi_biaya', 'order_pekerjaan', 'tanda_terima', 'serah_terima'] as $table) {
        abort_if(DB::table($table)->where('jenis_klien', 'perorangan')->where('klien_id', $client->id)->exists(), 409, 'Klien masih memiliki referensi pekerjaan.');
    }
    // Preserve files for later retention reconciliation; never delete legacy public files here.
    $client->delete();

    return redirect()
        ->route('input-data.klien-perorangan')
        ->with('success', 'Data klien berhasil dihapus.');
}

private function authorizeClient(ClientIndividual $client): int
{
    $tenant = app(ClientIndividualTenant::class)->resolve();
    abort_unless((int) $client->tenant_id === $tenant, 403);
    return $tenant;
}

public function document(ClientIndividual $client)
{
    $tenant = $this->authorizeClient($client);
    $path = $client->dokumen_path;
    abort_unless(is_string($path) && $path !== '' && !str_contains($path, '..') && !str_contains($path, chr(92)), 404);
    $private = 'klien-perorangan/tenant-'.$tenant.'/';
    if (str_starts_with($path, $private) && basename($path) === substr($path, strlen($private))) {
        $disk = Storage::disk('local');
    } else {
        abort_unless($tenant === 1 && preg_match('~^klien-perorangan/[^/]+$~D', $path), 404);
        $disk = Storage::disk('public');
    }
    abort_unless($disk->exists($path), 404);
    return $disk->download($path);
}
}
