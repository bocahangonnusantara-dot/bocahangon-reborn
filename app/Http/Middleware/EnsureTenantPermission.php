<?php
namespace App\Http\Middleware;
use App\Services\Tenancy\TenantContext;
use App\Services\Tenancy\PermissionService;
use Illuminate\Http\Request;
use Closure;
final class EnsureTenantPermission {
 public function __construct(private PermissionService $permissions) {}
 public function handle(Request $request, Closure $next, string $permission): mixed {
 $context=$request->attributes->get(TenantContext::class);
 abort_unless($context instanceof TenantContext && $request->user() && (int)$request->user()->getAuthIdentifier()===$context->userId() && $this->permissions->allows($context,$permission),403);
 return $next($request);
 }
}
