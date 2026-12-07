<?php
namespace App\Services\Akta;

use App\Models\ClientIndividual;
use App\Services\Tenancy\ClientIndividualTenant;
use App\Services\Tenancy\EmployeeTenant;

final class ClientIdentityService
{
    private function query()
    {
        $tenant = app(ClientIndividualTenant::class)->resolve();
        abort_unless($tenant === app(EmployeeTenant::class)->resolve(), 403);
        return ClientIndividual::query()->where('tenant_id', $tenant);
    }

    public function search(string $term): array
    {
        $query = $this->query();
        $term = trim($term);
        if (mb_strlen($term) < 2 || mb_strlen($term) > 200) return [];
        $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
        return $query->where(function ($q) use ($pattern, $term) {
            $q->whereRaw("nama LIKE ? ESCAPE '!'", [$pattern]);
            if (preg_match('/^\d{16}$/D', $term)) $q->orWhere('nik', $term);
        })->orderBy('nama')->orderBy('id')->limit(20)->get(['id','nama','nik'])->map(fn ($c) => [
            'id'=>(string)$c->id, 'nama'=>$c->nama,
            'nik_akhir'=>$c->nik ? substr((string)$c->nik, -4) : null,
        ])->all();
    }

    public function browse(string $term, int $page): array
    {
        $query = $this->query();
        $term = trim($term);
        if ($term !== '') {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
            $query->where(function ($q) use ($pattern, $term) {
                $q->whereRaw("nama LIKE ? ESCAPE '!'", [$pattern])
                  ->orWhereHas('regency', fn ($r) => $r->whereRaw("name LIKE ? ESCAPE '!'", [$pattern]));
                if (preg_match('/^\d{16}$/D', $term)) $q->orWhere('nik', $term);
            });
        }
        $p = $query->with('regency')->orderBy('nama')->orderBy('id')->paginate(10, ['*'], 'page', $page);
        return ['data'=>$p->getCollection()->map(fn ($c) => [
            'id'=>(string)$c->id, 'nama'=>$c->nama,
            'nik_akhir'=>$c->nik ? substr((string)$c->nik,-4) : null,
            'wilayah'=>$c->regency?->name, 'pekerjaan'=>$c->pekerjaan,
        ])->values()->all(), 'meta'=>['total'=>$p->total(),'page'=>$p->currentPage(),'last_page'=>$p->lastPage()]];
    }

    public function snapshot(int $id): array
    {
        $c = $this->query()->with(['province','regency','district','village'])->findOrFail($id);
        $w = mb_strtolower(trim((string)$c->warga_negara));
        $warga = in_array($w, ['indonesia','wni'], true) ? 'Indonesia' : (in_array($w, ['asing','wna'], true) ? 'Asing' : '');
        $region = static fn ($r) => $r ? ['id'=>(string)$r->id,'nama'=>$r->name] : ['id'=>'','nama'=>''];
        return [
            'klien_id'=>(string)$c->id, 'nama'=>(string)$c->nama,
            'warga'=>$warga, 'warga_negara_asli'=>(string)$c->warga_negara,
            'lahir'=>(string)$c->tempat_lahir, 'tanggal'=>$c->tanggal_lahir?->format('d-m-Y') ?? '',
            'pekerjaan'=>(string)$c->pekerjaan, 'nik'=>(string)$c->nik,
            'provinsi'=>$region($c->province), 'kabupaten'=>$region($c->regency),
            'kecamatan'=>$region($c->district), 'desa'=>$region($c->village),
            'jalan'=>(string)$c->jalan, 'rt'=>(string)$c->rt, 'rw'=>(string)$c->rw,
        ];
    }
}
