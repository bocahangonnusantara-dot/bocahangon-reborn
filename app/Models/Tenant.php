<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Tenant extends Model
{
    protected $guarded = ['*'];
    protected function casts(): array { return ['activated_at'=>'datetime','onboarding_completed_at'=>'datetime']; }
    public function memberships(): HasMany { return $this->hasMany(TenantUser::class); }
    public function users(): BelongsToMany { return $this->belongsToMany(User::class, 'tenant_users')->withPivot('status_keanggotaan','joined_at')->withTimestamps(); }
}
