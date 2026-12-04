<?php
namespace App\Services\Tenancy;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class ClientIndividualTenant
{
    public function resolve(): int
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 401);
        $selected = request()->hasSession() ? request()->session()->get('active_tenant_id') : null;
        // Transitional exception: only the original sole pending office and its Owner.
        $tenant = DB::table('tenants')->where('id', 1)->where('status', 'pending')->whereNull('activated_at')->first();
        if ($tenant && DB::table('tenants')->count() === 1 && DB::table('tenant_users')->count() === 1) {
            abort_unless($selected === null || $selected === 1 || $selected === '1', 403);
            $owner = DB::table('tenant_users as m')
                ->join('tenant_user_roles as ur', function ($j) { $j->on('ur.tenant_user_id', '=', 'm.id')->on('ur.tenant_id', '=', 'm.tenant_id'); })
                ->join('roles as r', function ($j) { $j->on('r.id', '=', 'ur.role_id')->on('r.tenant_id', '=', 'ur.tenant_id'); })
                ->where('m.tenant_id', 1)->where('m.user_id', $user->id)
                ->where('m.status_keanggotaan', 'pending')->where('r.kode', 'owner')->where('r.is_system', true)->exists();
            abort_unless($owner && DB::table('notary_ppat_profiles')->where('tenant_id', 1)->where('user_id', $user->id)->count() === 1, 403);
            return 1;
        }
        $context = app(TenantResolver::class)->resolve($user, $selected);
        abort_unless(app(PermissionService::class)->allows($context, 'client.individual.manage'), 403);
        return $context->tenantId();
    }
}
