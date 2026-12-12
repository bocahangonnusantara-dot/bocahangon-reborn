<?php
namespace App\Services;

final class LabaRugiPekerjaanReadService
{
    public function read(int $orderId): array
    {
        throw new \DomainException('M9-11G: operational access not authorized; tenant ownership unresolved');
    }

    /** Pure projection of supplied snapshots; not an authorization boundary. */
    public function project(array $order, ?array $invoice, array $rows): array
    {
        if (!function_exists('bcadd')) throw new \RuntimeException('BCMath required');
        if (($order['deleted_at'] ?? null) !== null) throw new \DomainException('Deleted order');
        $result = ['order_id'=>$order['id'], 'nomor_order'=>$order['nomor_order'], 'tanggal_order'=>$order['tanggal_order'], 'nama_klien'=>$order['nama_klien'], 'status_order'=>$order['status'], 'invoice_id'=>null, 'nomor_invoice'=>null, 'items'=>[], 'subtotal_layanan'=>null, 'subtotal_pajak'=>null, 'total_biaya'=>null, 'pengeluaran'=>null, 'laba_rugi'=>null, 'status'=>'belum_ada_invoice'];
        if ($invoice === null) {
            if ($rows !== []) throw new \DomainException('Unexpected invoice rows');
            return $result;
        }
        if ((string)$invoice['order_pekerjaan_id'] !== (string)$order['id'] || ($invoice['deleted_at'] ?? null) !== null) throw new \DomainException('Invalid invoice relationship');
        $result['invoice_id']=$invoice['id'];
        $result['nomor_invoice']=$invoice['nomor_invoice'];
        $service='0.00'; $tax='0.00'; $seen=[]; $sources=[];
        foreach ($rows as $row) {
            if ((string)$row['invoice_id'] !== (string)$invoice['id']) throw new \DomainException('Invalid row relationship');
            $id=(string)$row['id']; $key=$row['sumber_tabel'].':'.$row['sumber_id'];
            if (isset($seen[$id]) || isset($sources[$key])) throw new \DomainException('Duplicate invoice row');
            $seen[$id]=true; $sources[$key]=true;
            $amount=$this->money($row['jumlah']);
            if ($row['jenis_rincian']==='layanan' && $row['sumber_tabel']==='order_pekerjaan_rincian') {
                $service=bcadd($service,$amount,2);
                $result['items'][]=['invoice_rincian_id'=>$row['id'],'sumber_id'=>$row['sumber_id'],'uraian'=>$row['uraian_biaya'],'biaya_tagihan'=>$amount,'klasifikasi'=>'perlu_verifikasi','biaya'=>null,'pengeluaran'=>null,'laba_rugi'=>null];
            } elseif ($row['jenis_rincian']==='pajak' && $row['sumber_tabel']==='order_pekerjaan_pajak') {
                $tax=bcadd($tax,$amount,2);
            } else throw new \DomainException('Unknown invoice classification');
        }
        if ($rows===[] || bccomp($service,$this->money($invoice['subtotal_layanan']),2)!==0 || bccomp($tax,bcadd($this->money($invoice['subtotal_pph']),$this->money($invoice['subtotal_bphtb']),2),2)!==0 || bccomp(bcadd($service,$tax,2),$this->money($invoice['total_tagihan']),2)!==0) throw new \DomainException('Invoice totals mismatch');
        $result['subtotal_layanan']=$service; $result['subtotal_pajak']=$tax; $result['status']='perlu_verifikasi_klasifikasi';
        return $result;
    }

    private function money(mixed $value): string
    {
        if (!is_string($value) || !preg_match('/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/D',$value)) throw new \DomainException('Invalid decimal amount');
        return bcadd($value,'0',2);
    }
}