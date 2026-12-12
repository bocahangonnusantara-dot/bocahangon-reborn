<?php
namespace App\Services;

final class LabaRugiPekerjaanPengaitanService
{
    public function read(int $orderId): array
    {
        throw new \DomainException('M9-11G: operational access not authorized');
    }
    private function id($v): string
    {
        if ((!is_int($v) && !is_string($v)) || !preg_match('/\A[1-9][0-9]{0,19}\z/', (string)$v)) throw new \DomainException('Invalid identity');
        return (string)$v;
    }
    private function money($v): string
    {
        if (!is_string($v) || !preg_match('/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/', $v)) throw new \DomainException('Invalid amount');
        return bcadd($v,'0',2);
    }
    /** Pure projection only. Tenant labels and confirmations are supplied by a future trusted adapter.
     * All allocations for each supplied journal must be included, across orders.
     * $orders: ReadService projections plus tenant_id; $expenses: expense rows plus tenant_id.
     * $links: explicit confirmed references, never inferred from descriptions.
     */
    public function project(int $tenantId, array $orders, array $expenses, array $links): array
    {
        if (!function_exists('bcadd')) throw new \RuntimeException('BCMath required');
        $tenant=$this->id($tenantId); $os=[]; $items=[]; $invoices=[]; $js=[]; $tx=[]; $used=[]; $seen=[]; $out=[]; $recon=[]; $modes=[];
        foreach ($orders as $o) {
            $oid=$this->id($o['order_id']);
            if ($this->id($o['tenant_id'])!==$tenant || isset($os[$oid]) || in_array($o['status_order'],['dibatalkan','batal'],true)) throw new \DomainException('Invalid order scope');
            $os[$oid]=$o; $items[$oid]=[];
            if (!array_key_exists('invoice_id',$o)) throw new \DomainException('Missing invoice identity');
            if ($o['invoice_id']!==null) {
                $iid=$this->id($o['invoice_id']);
                if (isset($invoices[$iid])) throw new \DomainException('Duplicate invoice');
                $invoices[$iid]=true;
            } elseif ($o['items']!==[]) throw new \DomainException('Items without invoice');
            $out[$oid]=['order_id'=>$o['order_id'],'items'=>[],'pengeluaran_order'=>[],'total_alokasi_terverifikasi'=>'0.00','pengeluaran_final'=>null,'laba_rugi'=>null];
            foreach ($o['items'] as $i) {
                $id=$this->id($i['invoice_rincian_id']);
                if (isset($items[$oid][$id]) || isset($seen['item:'.$id])) throw new \DomainException('Duplicate item');
                $seen['item:'.$id]=true; $items[$oid][$id]=true;
                $out[$oid]['items'][$id]=['invoice_rincian_id'=>$i['invoice_rincian_id'],'pengeluaran'=>[],'total_alokasi_terverifikasi'=>'0.00','laba_rugi'=>null];
            }
        }
        foreach ($expenses as $e) {
            $jid=$this->id($e['jurnal_id']); $tid=$this->id($e['transaksi_id']);
            if ($this->id($e['tenant_id'])!==$tenant || isset($js[$jid])) throw new \DomainException('Invalid journal scope');
            $amount=$this->money($e['nominal_kandidat']);
            if (!in_array($e['kategori'],['kandidat_beban','bukan_beban','dana_titipan','dibatalkan','perlu_verifikasi'],true)) throw new \DomainException('Unknown category');
            if ($e['kategori']==='kandidat_beban') {
                if ($e['status']!=='aktif' || bccomp($amount,'0',2)<=0 || $amount!==bcsub($this->money($e['debit']),$this->money($e['kredit']),2)) throw new \DomainException('Invalid candidate');
            } elseif ($amount!=='0.00') throw new \DomainException('Excluded amount');
            $js[$jid]=$e; $used[$jid]='0.00';
        }
        foreach ($links as $l) {
            $oid=$this->id($l['order_id']); $jid=$this->id($l['jurnal_id']);
            if ($this->id($l['tenant_id'])!==$tenant || !isset($os[$oid],$js[$jid])) throw new \DomainException('Invalid link scope');
            $o=$os[$oid]; $e=$js[$jid];
            if ($this->id($l['transaksi_id'])!==$this->id($e['transaksi_id'])) throw new \DomainException('Wrong transaction');
            if (!array_key_exists('invoice_id',$l) || !array_key_exists('invoice_rincian_id',$l) || ($l['invoice_id']===null)!==($o['invoice_id']===null) || ($l['invoice_id']!==null && $this->id($l['invoice_id'])!==$this->id($o['invoice_id']))) throw new \DomainException('Wrong invoice');
            $item=$l['invoice_rincian_id']===null?null:$this->id($l['invoice_rincian_id']);
            if ($item!==null && !isset($items[$oid][$item])) throw new \DomainException('Wrong item');
            $mode=$l['jenis_pengaitan'];
            if (!in_array($mode,['langsung','bersama','tingkat_order'],true) || ($mode==='tingkat_order' && $item!==null) || ($mode==='langsung' && $item===null)) throw new \DomainException('Invalid allocation mode');
            if ($l['status_pengaitan']!=='terverifikasi' || !in_array($l['sumber_pengaitan'],['referensi_existing','proses_pembayaran','konfirmasi_proses'],true)) throw new \DomainException('Unconfirmed link');
            $key=$jid.':'.$oid.':'.($item??'order');
            if (isset($seen[$key])) throw new \DomainException('Duplicate allocation');
            $seen[$key]=true;
            if ($e['kategori']==='dibatalkan') { $recon[]=['jurnal_id'=>$e['jurnal_id'],'order_id'=>$o['order_id'],'status'=>'dibatalkan']; continue; }
            if ($e['kategori']!=='kandidat_beban') throw new \DomainException('Not eligible expense');
            $cap=$this->money($e['nominal_kandidat']);
            $amount=$mode==='bersama'?$this->money($l['nominal_alokasi']):$cap;
            if ($mode!=='bersama' && isset($l['nominal_alokasi']) && $this->money($l['nominal_alokasi'])!==$cap) throw new \DomainException('Full allocation mismatch');
            if (bccomp($amount,'0',2)<=0 || (isset($modes[$jid]) && ($mode!=='bersama' || $modes[$jid]!=='bersama'))) throw new \DomainException('Invalid allocation combination');
            $modes[$jid]=$mode; $used[$jid]=bcadd($used[$jid],$amount,2);
            if (bccomp($used[$jid],$cap,2)>0) throw new \DomainException('Over allocation');
            $row=['jurnal_id'=>$e['jurnal_id'],'transaksi_id'=>$e['transaksi_id'],'uraian'=>$e['uraian'],'keterangan'=>$e['keterangan']??null,'nominal_alokasi'=>$amount];
            if ($item===null) $out[$oid]['pengeluaran_order'][]=$row;
            else { $out[$oid]['items'][$item]['pengeluaran'][]=$row; $out[$oid]['items'][$item]['total_alokasi_terverifikasi']=bcadd($out[$oid]['items'][$item]['total_alokasi_terverifikasi'],$amount,2); }
            $out[$oid]['total_alokasi_terverifikasi']=bcadd($out[$oid]['total_alokasi_terverifikasi'],$amount,2);
        }
        foreach ($js as $jid=>$e) {
            if ($e['kategori']!=='kandidat_beban') continue;
            $cap=$this->money($e['nominal_kandidat']);
            $recon[]=['jurnal_id'=>$e['jurnal_id'],'nominal_kandidat'=>$cap,'teralokasi'=>$used[$jid],'sisa'=>bcsub($cap,$used[$jid],2),'status'=>$used[$jid]==='0.00'?'belum_terkait':($used[$jid]===$cap?'terkait_penuh':'terkait_sebagian')];
        }
        foreach ($out as &$o) $o['items']=array_values($o['items']); unset($o);
        return ['orders'=>array_values($out),'rekonsiliasi'=>$recon,'status'=>'perlu_verifikasi_kelengkapan'];
    }
}
