<?php
namespace App\Services;

use InvalidArgumentException;

/** Pure journal planner. No persistence or automatic posting. */
class PembukuanRencanaJurnalKwitansiService
{
    private function nominal(string $nilai): string
    {
        if (!preg_match('/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/', $nilai) || bccomp($nilai, '0', 2) <= 0) {
            throw new InvalidArgumentException('Nominal wajib positif dan maksimal dua desimal.');
        }
        return bcadd($nilai, '0', 2);
    }

    /** Allocations must already be classified and confirmed by a future allocation service. */
    public function susun(string $metode, string $jumlah, array $alokasi): array
    {
        $kas = match ($metode) {
            'tunai' => '1110', 'transfer' => '1120',
            default => throw new InvalidArgumentException('Metode pembayaran tidak valid.'),
        };
        $jumlah = $this->nominal($jumlah);
        $total = '0.00';
        $kredit = [];
        foreach ($alokasi as $item) {
            $kode = $item['kode_akun'] ?? null;
            if (!is_string($kode) || !in_array($kode, ['4100','4200','4300','2600','2700','1840'], true)) {
                throw new InvalidArgumentException('Akun alokasi tidak valid.');
            }
            if (!is_string($item['jumlah'] ?? null)) {
                throw new InvalidArgumentException('Nominal alokasi wajib berupa string desimal.');
            }
            $nilai = $this->nominal($item['jumlah']);
            $kredit[$kode] = bcadd($kredit[$kode] ?? '0.00', $nilai, 2);
            $total = bcadd($total, $nilai, 2);
        }
        if (bccomp($total, $jumlah, 2) !== 0) {
            throw new InvalidArgumentException('Total alokasi wajib sama dengan pembayaran.');
        }
        ksort($kredit);
        $jurnal = [['kode_akun'=>$kas,'debit'=>$jumlah,'kredit'=>'0.00']];
        foreach ($kredit as $kode => $nilai) {
            $jurnal[] = ['kode_akun'=>(string)$kode,'debit'=>'0.00','kredit'=>$nilai];
        }
        return ['total_debit'=>$jumlah,'total_kredit'=>$total,'seimbang'=>true,'siap_posting'=>false,'jurnal'=>$jurnal];
    }
}
