<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\Tenancy\TenantContext;
use App\Services\Tenancy\PermissionService;
use Closure;
use Illuminate\Http\Request;

final class EnsureTenantPermission
{
    public function __construct(
        private PermissionService $permissions
    ) {}

    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): mixed {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $context = $request->attributes->get(
            TenantContext::class
        );

        abort_unless(
            $context instanceof TenantContext,
            403
        );

        $userId = $user->getAuthIdentifier();

        abort_unless(
            (is_int($userId) || is_string($userId))
            && (string) $userId === (string) $context->userId(),
            403
        );

        abort_unless($request->hasSession(), 403);

        $selected = $request->session()->get(
            'active_tenant_id'
        );

        abort_unless(
            (is_int($selected) || is_string($selected))
            && (string) $selected === (string) $context->tenantId(),
            403
        );

        abort_unless(
            $permission !== ''
            && $this->permissions->allows(
                $context,
                $permission
            ),
            403
        );

        return $next($request);
    }
}