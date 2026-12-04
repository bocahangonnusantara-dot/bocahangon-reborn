<?php
namespace App\Services\Tenancy;
use App\Models\User;
use App\Models\TenantUser;
final class TenantResolver
{
    public function resolve(User $user, mixed $selected = null): TenantContext
    {
        $query = TenantUser::query()->where('user_id', $user->getKey())
            ->where('status_keanggotaan', 'active')
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active')->whereNotNull('activated_at'));
        if ($selected !== null) {
            abort_unless((is_int($selected) || is_string($selected)) && preg_match('/^[1-9][0-9]{0,18}$/D', (string)$selected), 403);
            $query->where('tenant_id', $selected);
        }
        $members = $query->limit(2)->get();
        abort_unless($members->count() === 1, 403, 'Tenant context unavailable.');
        return new TenantContext($members->first());
    }
}
