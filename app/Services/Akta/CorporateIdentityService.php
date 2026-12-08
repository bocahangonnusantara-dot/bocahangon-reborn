<?php
namespace App\Services\Akta;

use App\Models\KlienBadanHukum;
use App\Services\Tenancy\ClientCorporateTenant;
use App\Services\Tenancy\EmployeeTenant;

final class CorporateIdentityService
{
    private function query()
    {
        $tenant = app(ClientCorporateTenant::class)->resolve();
        abort_unless($tenant === app(EmployeeTenant::class)->resolve(), 403);
        return KlienBadanHukum::query()->where('tenant_id', $tenant);
    }

    public function browse(string $term = '', int $page = 1): array
    {
        $query = $this->query();
        $term = trim($term);
        abort_if(mb_strlen($term) > 200 || $page < 1 || $page > 10000, 422);
        if ($term !== '') {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
            $query->where(function ($q) use ($pattern) {
                $q->whereRaw("nama LIKE ? ESCAPE '!'", [$pattern])
                  ->orWhereRaw("jenis LIKE ? ESCAPE '!'", [$pattern]);
            });
        }
        $p = $query->with('regency')->orderBy('nama')->orderBy('id')
            ->paginate(10, ['id','nama','jenis','regency_id'], 'page', $page);
        return ['data'=>$p->getCollection()->map(fn ($c) => [
            'id'=>(string)$c->id, 'nama'=>(string)$c->nama,
            'jenis'=>(string)$c->jenis, 'wilayah'=>$c->regency?->name,
        ])->values()->all(), 'meta'=>['total'=>$p->total(), 'page'=>$p->currentPage(), 'last_page'=>$p->lastPage()]];
    }

    public function snapshot(int $id): array
    {
        $c = $this->query()->with(['province','regency'])->findOrFail($id);
        $region = static fn ($r) => $r ? ['id'=>(string)$r->id,'nama'=>(string)$r->name] : ['id'=>'','nama'=>''];
        return [
            'klien_badan_hukum_id'=>(string)$c->id,
            'nama'=>(string)$c->nama, 'jenis'=>(string)$c->jenis,
            'npwp'=>(string)$c->npwp, 'nib'=>(string)$c->nib,
            'provinsi'=>$region($c->province), 'kabupaten'=>$region($c->regency),
            'jalan'=>(string)$c->jalan, 'rt'=>(string)$c->rt, 'rw'=>(string)$c->rw,
            'kode_pos'=>(string)$c->kode_pos,
        ];
    }
    /** Read-only legal identity metadata; no document paths or contact persons. */
    public function legalSnapshot(int $id): array
    {
        $c = $this->query()->with(['province','regency'])->findOrFail($id);
        $tenant = (int) $c->tenant_id;
        foreach (['dokumens','aktaPerubahans'] as $relation) {
            abort_if($c->{$relation}()->where(function ($q) use ($tenant) {
                $q->whereNull('tenant_id')->orWhere('tenant_id','<>',$tenant);
            })->exists(), 409, 'Referensi dokumen klien tidak konsisten.');
        }
        $region = static fn ($r) => $r ? ['id'=>(string)$r->id,'nama'=>(string)$r->name] : ['id'=>'','nama'=>''];
        $date = static function ($value): string {
            if (!$value) return '';
            $raw = (string) $value;
            $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
            return $d && $d->format('Y-m-d') === $raw ? $d->format('d-m-Y') : '';
        };
        $docs = $c->dokumens()->where('tenant_id',$tenant)
            ->whereIn('jenis_dokumen',['akta_pendirian','sk_pendirian'])->orderBy('tanggal')->orderBy('id')
            ->get(['id','jenis_dokumen','nomor','tanggal','nama_notaris','wilayah_kerja']);
        $changes = $c->aktaPerubahans()->where('tenant_id',$tenant)->orderBy('tanggal_akta')->orderBy('id')
            ->get(['id','nomor_akta','tanggal_akta','nama_notaris','province_id','regency_id','sk_nomor','sk_tanggal','sp_nomor','sp_tanggal']);
        $provinces = \App\Models\Province::whereIn('id',$changes->pluck('province_id')->filter()->unique()->values())->pluck('name','id');
        $regencies = \App\Models\Regency::whereIn('id',$changes->pluck('regency_id')->filter()->unique()->values())->pluck('name','id');
        $data = [
            'klien_badan_hukum_id'=>(string)$c->id,'nama'=>(string)$c->nama,'jenis'=>(string)$c->jenis,
            'npwp'=>(string)$c->npwp,'nib'=>(string)$c->nib,'provinsi'=>$region($c->province),'kabupaten'=>$region($c->regency),
            'jalan'=>(string)$c->jalan,'rt'=>(string)$c->rt,'rw'=>(string)$c->rw,'kode_pos'=>(string)$c->kode_pos,
        ];
        foreach (['districts'=>'district_id','villages'=>'village_id'] as $table=>$field) {
            $r = \Illuminate\Support\Facades\DB::table($table)->where('id',$c->$field)->first(['id','name']);
            $data[$table === 'districts' ? 'kecamatan' : 'desa'] = $region($r);
        }
        $data['dokumen_pendirian'] = $docs->map(fn ($d) => [
            'id'=>(string)$d->id,'jenis_dokumen'=>$d->jenis_dokumen,'nomor'=>(string)$d->nomor,
            'tanggal'=>$date($d->tanggal),'nama_notaris'=>(string)$d->nama_notaris,'wilayah_kerja'=>(string)$d->wilayah_kerja,
        ])->values()->all();
        $data['akta_perubahan'] = $changes->map(fn ($d) => [
            'id'=>(string)$d->id,'nomor_akta'=>(string)$d->nomor_akta,'tanggal_akta'=>$date($d->tanggal_akta),
            'nama_notaris'=>(string)$d->nama_notaris,'provinsi'=>['id'=>(string)$d->province_id,'nama'=>(string)$provinces->get($d->province_id)],
            'kabupaten'=>['id'=>(string)$d->regency_id,'nama'=>(string)$regencies->get($d->regency_id)],
            'sk_nomor'=>(string)$d->sk_nomor,'sk_tanggal'=>$date($d->sk_tanggal),
            'sp_nomor'=>(string)$d->sp_nomor,'sp_tanggal'=>$date($d->sp_tanggal),
        ])->values()->all();
        return $data;
    }
}
