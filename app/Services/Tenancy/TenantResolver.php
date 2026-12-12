<?php
namespace App\Services\Tenancy;
use App\Models\User;
use App\Models\TenantUser;
final class TenantResolver
{
    public function resolve(User $user, mixed $selected = null): TenantContext
    {
        abort_unless($user->exists, 403);
        $userId = TenantContext::positiveId($user->getKey());
        $tenantId = $selected === null ? null : TenantContext::positiveId($selected);
        $query = TenantUser::query()->where('user_id', $userId)
            ->where('status_keanggotaan', 'active')
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active')->whereNotNull('activated_at'));
        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        }
        $members = $query->limit(2)->get();
        abort_unless($members->count() === 1, 403, 'Tenant context unavailable.');
        $context = new TenantContext($members->first());
        abort_unless($context->userId() === $userId
            && ($tenantId === null || $context->tenantId() === $tenantId), 403);
        return $context;
    }
}
