<?php
namespace App\Services\Tenancy;
use Illuminate\Support\Facades\DB;
final class PermissionService {
 public function allows(TenantContext $context, string $permission): bool {
 return DB::table('tenant_users as m')->join('tenants as t','t.id','=','m.tenant_id')
 ->join('tenant_user_roles as ur',function($j){$j->on('ur.tenant_user_id','=','m.id')->on('ur.tenant_id','=','m.tenant_id');})
 ->join('roles as r',function($j){$j->on('r.id','=','ur.role_id')->on('r.tenant_id','=','m.tenant_id');})
 ->join('role_permissions as rp','rp.role_id','=','r.id')->join('permissions as p','p.id','=','rp.permission_id')
 ->where('m.id',$context->membership->id)->where('m.user_id',$context->userId())->where('m.tenant_id',$context->tenantId())
 ->where('m.status_keanggotaan','active')->where('t.status','active')->whereNotNull('t.activated_at')->where('p.kode',$permission)->exists();
 }
}
