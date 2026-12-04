<?php
namespace App\Http\Middleware;
use App\Models\User;
use App\Services\Tenancy\TenantResolver;
use App\Services\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
final class EnsureTenantContext
{
    public function __construct(private TenantResolver $resolver) {}
    public function handle(Request $request, Closure $next): mixed
    {
        $request->attributes->remove(TenantContext::class);
        abort_unless($request->user() instanceof User, 401);
        abort_unless($request->hasSession(), 403);
        $context = $this->resolver->resolve($request->user(), $request->session()->get('active_tenant_id'));
        $request->session()->put('active_tenant_id', $context->tenantId());
        $request->attributes->set(TenantContext::class, $context);
        try { return $next($request); }
        finally { $request->attributes->remove(TenantContext::class); }
    }
}
