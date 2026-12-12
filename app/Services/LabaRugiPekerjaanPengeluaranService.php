<?php
namespace App\Services;

final class LabaRugiPekerjaanPengeluaranService
{
    public function read(int $orderId): array
    {
        throw new \DomainException('M9-11G: operational access not authorized; tenant ownership unresolved');
    }

    private function money($v): string
    {
        if (!is_string($v) || !preg_match('/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/', $v)) throw new \DomainException('Invalid money');
        return bcadd($v, '0', 2);
    }
    private function id($v): string
    {
        if ((!is_int($v) && !is_string($v)) || !preg_match('/\A[1-9][0-9]{0,19}\z/', (string)$v)) throw new \DomainException('Invalid identity');
        return (string)$v;
    }

    /** Pure snapshot projection; not an authorization boundary. Include both sides of cancellations. */
    public function project(array $transactions, array $journals, array $accounts): array
    {
        if (!function_exists('bcadd')) throw new \RuntimeException('BCMath required');
        $tx=[]; $ac=[]; $lines=[]; $seen=[]; $pairs=[]; $sums=[]; $sources=[];
        foreach ($accounts as $a) {
            $id=$this->id($a['id']);
            if (isset($ac[$id])) throw new \DomainException('Duplicate account');
            $ac[$id]=$a;
        }
        foreach ($transactions as $t) {
            $id=$this->id($t['id']);
            if (isset($tx[$id])) throw new \DomainException('Duplicate transaction');
            if (!in_array($t['status'], ['aktif','dibalik'], true)) throw new \DomainException('Invalid status');
            if (!array_key_exists('transaksi_asal_id',$t)) throw new \DomainException('Missing reversal identity');
            $key=$t['sumber_kunci'] ?? null;
            if ($key !== null) { if (isset($sources[$key])) throw new \DomainException('Duplicate source'); $sources[$key]=true; }
            $tx[$id]=$t; $lines[$id]=[]; $sums[$id]=['0.00','0.00'];
        }
        foreach ($journals as $j) {
            $id=$this->id($j['id']); $tid=$this->id($j['transaksi_id']); $aid=$this->id($j['akun_id']);
            if (isset($seen[$id]) || !isset($tx[$tid],$ac[$aid])) throw new \DomainException('Duplicate journal or invalid relation');
            $seen[$id]=true;
            $d=$this->money($j['debit']); $k=$this->money($j['kredit']);
            if (($d==='0.00') === ($k==='0.00')) throw new \DomainException('Invalid journal side');
            $j['debit']=$d; $j['kredit']=$k; $lines[$tid][]=$j;
            $sums[$tid]=[bcadd($sums[$tid][0],$d,2),bcadd($sums[$tid][1],$k,2)];
        }
        foreach ($tx as $id=>$t) {
            if (count($lines[$id])<2 || $sums[$id][0]!==$sums[$id][1] || $sums[$id][0]!==$this->money($t['total_nominal'])) throw new \DomainException('Unbalanced transaction');
            if ($t['transaksi_asal_id']!==null) {
                $orig=$this->id($t['transaksi_asal_id']);
                if (!isset($tx[$orig]) || isset($pairs[$orig]) || $tx[$orig]['status']!=='dibalik' || $tx[$orig]['transaksi_asal_id']!==null || $t['status']!=='aktif' || ($t['sumber_modul']??null)!=='pembatalan_transaksi' || (string)($t['sumber_id']??'')!==$orig || $t['jenis_transaksi']!==$tx[$orig]['jenis_transaksi']) throw new \DomainException('Invalid reversal');
                $a=[]; $b=[];
                foreach ($lines[$orig] as $j) $a[]=$j['akun_id'].':'.$j['debit'].':'.$j['kredit'];
                foreach ($lines[$id] as $j) $b[]=$j['akun_id'].':'.$j['kredit'].':'.$j['debit'];
                sort($a); sort($b); if ($a!==$b) throw new \DomainException('Reversal mismatch');
                $pairs[$orig]=$id;
            }
        }
        $rows=[]; $total='0.00';
        foreach ($tx as $id=>$t) {
            if ($t['status']==='dibalik' && !isset($pairs[$id])) throw new \DomainException('Missing reversal');
            foreach ($lines[$id] as $j) {
                $a=$ac[$j['akun_id']]; $net=bcsub($j['debit'],$j['kredit'],2);
                $category=$this->classify($t,$a,$net);
                $amount=$category==='kandidat_beban'?$net:'0.00';
                $total=bcadd($total,$amount,2);
                $rows[]=['transaksi_id'=>$t['id'],'jurnal_id'=>$j['id'],'nomor_transaksi'=>$t['nomor_transaksi'],'tanggal_transaksi'=>$t['tanggal_transaksi'],'uraian'=>$t['uraian'],'keterangan'=>$t['keterangan']??null,'keterangan_jurnal'=>$j['keterangan']??null,'nomor_referensi'=>$t['nomor_referensi']??null,'akun_id'=>$a['id'],'kode_akun'=>$a['kode_akun'],'nama_akun'=>$a['nama_akun'],'status'=>$t['status'],'sumber_modul'=>$t['sumber_modul']??null,'sumber_id'=>$t['sumber_id']??null,'debit'=>$j['debit'],'kredit'=>$j['kredit'],'kategori'=>$category,'nominal_kandidat'=>$amount,'invoice_rincian_id'=>null];
            }
        }
        return ['rows'=>$rows,'total_kandidat'=>$total,'total_pengeluaran_pekerjaan'=>null,'laba_rugi'=>null];
    }
    private function classify(array $t,array $a,string $net): string
    {
        if ($t['status']==='dibalik' || $t['transaksi_asal_id']!==null) return 'dibatalkan';
        $source=$t['sumber_modul']??null;
        if ($source==='titipan_mutasi') return 'dana_titipan';
        if (!in_array($a['kelompok_akun'],['beban','pengeluaran'],true)) return 'bukan_beban';
        if (bccomp($net,'0',2)<=0) return 'perlu_verifikasi';
        if ($source==='hutang' && $t['jenis_transaksi']==='penyesuaian') return 'kandidat_beban';
        if ($source===null && ($t['sumber_pencatatan']??null)==='manual' && $t['jenis_transaksi']==='pengeluaran') return 'kandidat_beban';
        return 'perlu_verifikasi';
    }
}
