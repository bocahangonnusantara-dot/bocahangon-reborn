<?php
declare(strict_types=1);
namespace App\Services;
use InvalidArgumentException;

/** Pure calculation; inputs must be reconciled and classified by the caller. */
class PembukuanAlokasiKwitansiService
{
    private function sen(mixed $v): string
    {
        if (!is_string($v) || !preg_match('/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/', $v)) {
            throw new InvalidArgumentException('Nominal wajib string desimal nonnegatif, maksimal dua desimal.');
        }
        return bcmul($v, '100', 0);
    }
    private function rupiah(string $v): string { return bcdiv($v, '100', 2); }
    private function id(mixed $v): int
    {
        if (!is_int($v) || $v <= 0) throw new InvalidArgumentException('ID rincian tidak valid.');
        return $v;
    }
    private function bagi(string $bayar, array $sisa): array
    {
        $total = '0'; $hasil = []; $rema = []; $terbagi = '0';
        foreach ($sisa as $v) $total = bcadd($total, $v, 0);
        if (bccomp($bayar, $total, 0) > 0) throw new InvalidArgumentException('Pembayaran melebihi sisa.');
        foreach ($sisa as $id => $v) {
            $p = bcmul($bayar, $v, 0);
            $hasil[$id] = $total === '0' ? '0' : bcdiv($p, $total, 0);
            $rema[$id] = $total === '0' ? '0' : bcmod($p, $total, 0);
            $terbagi = bcadd($terbagi, $hasil[$id], 0);
        }
        $ids = array_keys($sisa);
        usort($ids, fn($a,$b) => bccomp($rema[$b],$rema[$a],0) ?: ($a <=> $b));
        $kurang = bcsub($bayar, $terbagi, 0);
        foreach ($ids as $id) {
            if ($kurang === '0') break;
            if (bccomp($hasil[$id], $sisa[$id], 0) < 0) {
                $hasil[$id] = bcadd($hasil[$id], '1', 0);
                $kurang = bcsub($kurang, '1', 0);
            }
        }
        if ($kurang !== '0') throw new \LogicException('Pembulatan tidak seimbang.');
        return $hasil;
    }
    public function hitung(string $metode, string $pembayaran, array $rincian, array $khusus = []): array
    {
        if (!in_array($metode, ['prioritas_titipan','proporsional','khusus','pelunasan'], true)) throw new InvalidArgumentException('Metode tidak valid.');
        $bayar = $this->sen($pembayaran); $total = '0'; $sisa = []; $titipan = []; $lain = [];
        foreach ($rincian as $r) {
            $id = $this->id($r['invoice_rincian_id'] ?? null);
            if (isset($sisa[$id])) throw new InvalidArgumentException('ID rincian duplikat.');
            if (!is_bool($r['titipan_terkonfirmasi'] ?? null)) throw new InvalidArgumentException('Status titipan wajib dikonfirmasi.');
            $v = $this->sen($r['sisa'] ?? null);
            $sisa[$id] = $v; $total = bcadd($total,$v,0);
            if ($r['titipan_terkonfirmasi']) $titipan[$id] = $v; else $lain[$id] = $v;
        }
        if ($bayar === '0' || bccomp($bayar,$total,0)>0) throw new InvalidArgumentException('Pembayaran wajib positif dan tidak melebihi sisa.');
        if ($metode !== 'khusus' && $khusus !== []) throw new InvalidArgumentException('Alokasi khusus tidak sesuai metode.');
        if ($metode === 'khusus') {
            $hasil = array_fill_keys(array_keys($sisa),'0'); $seen = []; $jumlah = '0';
            foreach ($khusus as $r) {
                $id = $this->id($r['invoice_rincian_id'] ?? null); $v = $this->sen($r['jumlah'] ?? null);
                if (!isset($sisa[$id]) || isset($seen[$id]) || bccomp($v,$sisa[$id],0)>0) throw new InvalidArgumentException('Alokasi khusus tidak valid atau melebihi sisa.');
                $seen[$id] = true; $hasil[$id] = $v; $jumlah = bcadd($jumlah,$v,0);
            }
            if (bccomp($jumlah,$bayar,0)!==0) throw new InvalidArgumentException('Total alokasi khusus tidak sama dengan pembayaran.');
        } elseif ($metode === 'pelunasan' && bccomp($bayar,$total,0)!==0) {
            throw new InvalidArgumentException('Pelunasan wajib sama dengan seluruh sisa.');
        } elseif (bccomp($bayar,$total,0)===0) { $hasil = $sisa; }
        elseif ($metode === 'prioritas_titipan') {
            $t = '0'; foreach ($titipan as $v) $t = bcadd($t,$v,0);
            $p = bccomp($bayar,$t,0)<0 ? $bayar : $t;
            $hasil = $this->bagi($p,$titipan) + $this->bagi(bcsub($bayar,$p,0),$lain);
        } else { $hasil = $this->bagi($bayar,$sisa); }
        ksort($sisa); $rows = []; $cek = '0';
        foreach ($sisa as $id=>$v) {
            $a = $hasil[$id]; $cek = bcadd($cek,$a,0);
            if (bccomp($a,$v,0)>0 || bccomp($a,'0',0)<0) throw new \LogicException('Alokasi di luar batas.');
            $rows[] = ['invoice_rincian_id'=>$id,'sisa_sebelum'=>$this->rupiah($v),'jumlah'=>$this->rupiah($a),'sisa_sesudah'=>$this->rupiah(bcsub($v,$a,0))];
        }
        if (bccomp($cek,$bayar,0)!==0) throw new \LogicException('Alokasi tidak seimbang.');
        return ['metode'=>bccomp($bayar,$total,0)===0?'pelunasan':$metode,'total_pembayaran'=>$this->rupiah($bayar),'total_sisa_sesudah'=>$this->rupiah(bcsub($total,$bayar,0)),'seimbang'=>true,'siap_posting'=>false,'alokasi'=>$rows];
    }
}
