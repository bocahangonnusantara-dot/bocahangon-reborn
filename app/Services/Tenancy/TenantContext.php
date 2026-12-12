<?php
namespace App\Services\Tenancy;
use App\Models\TenantUser;
final class TenantContext
{
    private readonly int $tenant;
    private readonly int $user;
    private readonly int $member;

    public function __construct(public readonly TenantUser $membership)
    {
        $this->tenant = self::positiveId($membership->tenant_id);
        $this->user = self::positiveId($membership->user_id);
        $this->member = self::positiveId($membership->getKey());
    }

    public static function positiveId(mixed $value): int
    {
        abort_unless(is_int($value) || is_string($value), 403);
        $text = (string) $value;
        $max = (string) PHP_INT_MAX;
        abort_unless(preg_match('/^[1-9][0-9]*$/D', $text) === 1
            && (strlen($text) < strlen($max)
                || (strlen($text) === strlen($max) && strcmp($text, $max) <= 0)), 403);
        return (int) $text;
    }

    public function tenantId(): int { return $this->tenant; }
    public function userId(): int { return $this->user; }
    public function membershipId(): int { return $this->member; }
}
