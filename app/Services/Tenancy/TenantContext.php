<?php
namespace App\Services\Tenancy;
use App\Models\TenantUser;
final class TenantContext
{
    public function __construct(public readonly TenantUser $membership) {}
    public function tenantId(): int { return (int) $this->membership->tenant_id; }
    public function userId(): int { return (int) $this->membership->user_id; }
}
