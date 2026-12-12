<?php
declare(strict_types=1);
namespace App\Services;

use Illuminate\Database\Connection;
use DomainException;

/** Internal identity lookup only. Caller must authorize access before use. */
final class OrderProsesIdentity
{
    public function __construct(private Connection $db) {}

    public function resolve(int $orderId, int $lineId): array
    {
        if ($orderId < 1 || $lineId < 1) {
            throw new DomainException('Invalid work identity');
        }
        $row = $this->db->table('order_pekerjaan_layanan as l')
            ->join('order_pekerjaan as o', 'o.id', '=', 'l.order_pekerjaan_id')
            ->join('layanan as k', 'k.id', '=', 'l.layanan_id')
            ->where('o.id', $orderId)->where('l.id', $lineId)
            ->whereNull('o.deleted_at')
            ->select('o.id as order_id', 'l.id as line_id', 'k.id as catalog_id')
            ->first();
        if (!$row) {
            throw new DomainException('Work identity unavailable');
        }
        return ['order_id'=>(int)$row->order_id,
            'line_id'=>(int)$row->line_id, 'catalog_id'=>(int)$row->catalog_id];
    }
}