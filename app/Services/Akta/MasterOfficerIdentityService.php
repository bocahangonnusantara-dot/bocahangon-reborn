<?php
namespace App\Services\Akta;
use App\Services\Tenancy\NotaryProfileTenant;
use Illuminate\Support\Facades\DB;
final class MasterOfficerIdentityService
{
    public function snapshot(string $kind): array
    {
        abort_unless(in_array($kind, ['notaris','ppat'], true), 404);
        $tenant = app(NotaryProfileTenant::class)->resolve();
        abort_unless(is_int($tenant) && $tenant > 0, 403);
        if ($kind === 'notaris') return app(NotaryIdentityService::class)->snapshot($tenant);
        $rows = DB::table('notary_ppat_profiles')->where('tenant_id', $tenant)->limit(2)->get(['nama_lengkap','gelar_depan','gelar_belakang','ppat_province_id','ppat_regency_id','ppat_nomor_sk','ppat_tanggal_sk']);
        abort_if($rows->count() > 1, 409, 'Ambiguous office profile.');
        $p = $rows->first();
        $name = trim((string)($p->nama_lengkap ?? ''));
        $back = trim((string)($p->gelar_belakang ?? ''));
        $full = $name === '' ? '' : trim(($p->gelar_depan ?? '').' '.$name).($back === '' ? '' : ', '.ltrim($back, ', '));
        $province = $p && $p->ppat_province_id ? DB::table('provinces')->where('id',$p->ppat_province_id)->value('name') : null;
        $regency = $province && $p->ppat_regency_id ? DB::table('regencies')->where('id',$p->ppat_regency_id)->where('province_id',$p->ppat_province_id)->value('name') : null;
        return ['nama'=>$full,'kedudukan'=>(string)$regency,'wilayah_jabatan'=>(string)$province,'nomor_sk'=>(string)($p->ppat_nomor_sk ?? ''),'tanggal_sk'=>(string)($p->ppat_tanggal_sk ?? ''),'lengkap'=>$full !== '' && !empty($province) && !empty($regency) && !empty($p->ppat_nomor_sk) && !empty($p->ppat_tanggal_sk)];
    }
}
