<?php
namespace App\Services;

/** Candidate only: pure snapshot projection, never an authorization boundary. */
final class LabaRugiPekerjaanEngineService
{
    public function read(int $orderId): array
    {
        throw new \DomainException('M9-11G: operational access not authorized');
    }

    private function id(mixed $v): string
    {
        if ((!is_int($v) && !is_string($v)) || !preg_match('/\A[1-9][0-9]{0,19}\z/', (string)$v)) throw new \DomainException('Invalid identity');
        return (string)$v;
    }

    private function money(mixed $v): string
    {
        if (!is_string($v) || !preg_match('/\A[0-9]{1,16}(?:\.[0-9]{1,2})?\z/', $v)) throw new \DomainException('Invalid amount');
        return bcadd($v, '0', 2);
    }

    private function margin(string $net, string $cost): ?string
    {
        return bccomp($cost, '0', 2) === 0 ? null : bcdiv(bcmul($net, '100', 2), $cost, 2);
    }

    /**
     * $snapshots: list of {tenant_id, order, invoice, rows} for ReadService.
     * $ledger: {tenant_id, transactions, journals, accounts} for PengeluaranService.
     * $links: complete explicit allocation references for PengaitanService.
     * $classifications: list of {tenant_id, order_id, invoice_id, invoice_rincian_id,
     * klasifikasi: jasa_kantor|bukan_jasa_kantor, status: terverifikasi}.
     * All labels are hypothetical trusted-adapter inputs, not proof of ownership.
     * No completeness adapter exists yet: final profit is deliberately always null.
     */
    public function project(int $tenantId, array $snapshots, array $ledger, array $links, array $classifications): array
    {
        if (!function_exists('bcadd')) throw new \RuntimeException('BCMath required');
        $tenant = $this->id($tenantId);
        if ($this->id($ledger['tenant_id']) !== $tenant) throw new \DomainException('Invalid ledger scope');
        $orders = []; $index = []; $confirmed = [];
        $reader = new LabaRugiPekerjaanReadService();
        foreach ($snapshots as $s) {
            if ($this->id($s['tenant_id']) !== $tenant) throw new \DomainException('Invalid snapshot scope');
            $o = $reader->project($s['order'], $s['invoice'], $s['rows']);
            $o['tenant_id'] = $tenantId;
            foreach ($o['items'] as $i) {
                $id = $this->id($i['invoice_rincian_id']);
                if (isset($index[$id])) throw new \DomainException('Duplicate item');
                $index[$id] = [$this->id($o['order_id']), $this->id($o['invoice_id'])];
            }
            $orders[] = $o;
        }
        foreach ($classifications as $c) {
            $id = $this->id($c['invoice_rincian_id']);
            if ($this->id($c['tenant_id']) !== $tenant || !isset($index[$id]) || isset($confirmed[$id]) || $index[$id] !== [$this->id($c['order_id']), $this->id($c['invoice_id'])] || $c['status'] !== 'terverifikasi' || !in_array($c['klasifikasi'], ['jasa_kantor','bukan_jasa_kantor'], true)) throw new \DomainException('Invalid classification');
            $confirmed[$id] = $c['klasifikasi'];
        }
        $expense = (new LabaRugiPekerjaanPengeluaranService())->project($ledger['transactions'], $ledger['journals'], $ledger['accounts']);
        $rows = [];
        foreach ($expense['rows'] as $e) { $e['tenant_id'] = $tenantId; $rows[] = $e; }
        $allocation = (new LabaRugiPekerjaanPengaitanService())->project($tenantId, $orders, $rows, $links);
        $byOrder = [];
        foreach ($allocation['orders'] as $a) $byOrder[$this->id($a['order_id'])] = $a;
        $out = []; $sumCost = '0.00'; $sumExpense = '0.00'; $allKnown = count($orders) > 0;
        foreach ($orders as $o) {
            $a = $byOrder[$this->id($o['order_id'])]; $byItem = [];
            foreach ($a['items'] as $i) $byItem[$this->id($i['invoice_rincian_id'])] = $i;
            $known = $o['invoice_id'] !== null; $cost = '0.00';
            foreach ($o['items'] as &$i) {
                $id = $this->id($i['invoice_rincian_id']); $p = $byItem[$id];
                $i['klasifikasi'] = $confirmed[$id] ?? 'perlu_verifikasi';
                $i['biaya'] = match ($i['klasifikasi']) { 'jasa_kantor' => $this->money($i['biaya_tagihan']), 'bukan_jasa_kantor' => '0.00', default => null };
                if ($i['biaya'] === null) $known = false; else $cost = bcadd($cost, $i['biaya'], 2);
                $i['pengeluaran_terverifikasi'] = $p['total_alokasi_terverifikasi'];
                $i['rincian_pengeluaran'] = $p['pengeluaran'];
                $i['selisih_sementara'] = $i['biaya'] === null ? null : bcsub($i['biaya'], $i['pengeluaran_terverifikasi'], 2);
                $i['pengeluaran'] = null; $i['laba_rugi'] = null;
            }
            unset($i);
            $o['jumlah_pekerjaan'] = count($o['items']);
            $o['total_biaya'] = $known ? $cost : null;
            $o['pengeluaran_order'] = $a['pengeluaran_order'];
            $o['total_alokasi_terverifikasi'] = $a['total_alokasi_terverifikasi'];
            $o['selisih_sementara'] = $known ? bcsub($cost, $o['total_alokasi_terverifikasi'], 2) : null;
            $o['margin_sementara'] = $known ? $this->margin($o['selisih_sementara'], $cost) : null;
            $o['pengeluaran'] = null; $o['laba_rugi'] = null; $o['margin'] = null;
            $o['status_perhitungan'] = !$known ? 'perlu_verifikasi_klasifikasi' : 'perlu_verifikasi_kelengkapan';
            if (!$known) $allKnown = false; else $sumCost = bcadd($sumCost, $cost, 2);
            $sumExpense = bcadd($sumExpense, $o['total_alokasi_terverifikasi'], 2);
            $out[] = $o;
        }
        $net = $allKnown ? bcsub($sumCost, $sumExpense, 2) : null;
        return ['orders'=>$out, 'rekonsiliasi'=>$allocation['rekonsiliasi'], 'pengeluaran_rows'=>$rows,
            'dashboard'=>['jumlah_order'=>count($out), 'total_biaya'=>$allKnown ? $sumCost : null,
                'total_alokasi_terverifikasi'=>$sumExpense, 'total_pengeluaran'=>null,
                'total_laba_pekerjaan'=>null, 'total_rugi_pekerjaan'=>null, 'hasil_bersih_pekerjaan'=>null, 'margin_laba'=>null,
                'selisih_sementara'=>$net, 'margin_sementara'=>$allKnown ? $this->margin($net,$sumCost) : null],
            'status'=>'perlu_verifikasi_kelengkapan'];
    }
}
