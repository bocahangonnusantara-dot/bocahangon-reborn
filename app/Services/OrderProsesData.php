<?php
declare(strict_types=1);
namespace App\Services;
use Illuminate\Database\Connection;
use DomainException;
/** Internal read model only. Caller must authorize access. No public endpoint. */
final class OrderProsesData
{
    public function __construct(private Connection $db) {}
    public function get(int $orderId): array
    {
        if ($orderId < 1) throw new DomainException('Invalid Order');
        $order=$this->db->table('order_pekerjaan')->where('id',$orderId)
            ->whereNull('deleted_at')->first(['id','tenant_id','nomor_order','tanggal_order','status','sumber_klien','jenis_klien','klien_id','nama_klien']);
        if (!$order) throw new DomainException('Order unavailable');
        $identity=new OrderProsesIdentity($this->db);
        $lines=[];
        foreach ($this->db->table('order_pekerjaan_layanan')->where('order_pekerjaan_id',$orderId)->orderBy('urutan')->orderBy('id')->get() as $line) {
            $lines[]=$identity->resolve($orderId,(int)$line->id)+['uraian_layanan'=>$line->uraian_layanan,'urutan'=>(int)$line->urutan];
        }
        return ['order'=>(array)$order,'layanan'=>$lines];
    }
}