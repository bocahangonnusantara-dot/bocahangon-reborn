<?php
namespace App\Services\Akta;

use App\Services\Tenancy\NotaryProfileTenant;
use Illuminate\Support\Facades\DB;

final class NotaryIdentityService
{
    public function snapshot(int $tenant): array
    {
        abort_unless(app(NotaryProfileTenant::class)->resolve() === $tenant, 403);
        $profiles = DB::table('notary_ppat_profiles')
            ->where('tenant_id', $tenant)
            ->limit(2)->get(['id','nama_lengkap','gelar_depan','gelar_belakang',
                'notaris_province_id','notaris_regency_id']);
        abort_if($profiles->count() > 1, 409, 'Ambiguous office profile.');
        $p = $profiles->first();
        $name = trim((string) ($p->nama_lengkap ?? ''));
        $front = trim((string) ($p->gelar_depan ?? ''));
        $back = trim((string) ($p->gelar_belakang ?? ''));
        $full = $name === '' ? '' : trim($front.' '.$name).($back === '' ? '' : ', '.ltrim($back, ', '));
        $province = $p && $p->notaris_province_id
            ? DB::table('provinces')->where('id', $p->notaris_province_id)->value('name') : null;
        $regency = $province && $p->notaris_regency_id
            ? DB::table('regencies')->where('id', $p->notaris_regency_id)
                ->where('province_id', $p->notaris_province_id)->value('name') : null;
        return [
            'nama' => $full,
            'kedudukan' => (string) $regency,
            'wilayah_jabatan' => (string) $province,
            'profil_id' => $p ? (string) $p->id : null,
            'lengkap' => $full !== '' && !empty($province) && !empty($regency),
        ];
    }
}
