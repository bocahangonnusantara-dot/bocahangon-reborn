<?php

declare(strict_types=1);
namespace App\Services;

final class PekerjaanProgressEngine
{
    public const STATUSES = ['belum_dimulai','dalam_proses','kekurangan_berkas','menunggu_klien','menunggu_instansi','terkendala','ditangguhkan','selesai','dibatalkan'];

    // Definitions are service-specific, versioned by the future persistence layer.
    public function layanan(array $tahapan, array $selesai, string $status): array
    {
        if (!in_array($status, self::STATUSES, true) || !$tahapan || !array_is_list($tahapan) || !array_is_list($selesai)) {
            throw new \InvalidArgumentException('Invalid progress contract');
        }
        $weights = [];
        foreach ($tahapan as $step) {
            if (!is_array($step) || !is_string($step['kode'] ?? null) || !preg_match('/^[a-z][a-z0-9_]{0,63}$/D', $step['kode']) || !is_int($step['bobot'] ?? null) || $step['bobot'] < 1 || $step['bobot'] > 100 || isset($weights[$step['kode']])) {
                throw new \InvalidArgumentException('Invalid stage');
            }
            $weights[$step['kode']] = $step['bobot'];
        }
        if (array_sum($weights) !== 100) throw new \InvalidArgumentException('Weights must total 100');
        $seen = []; $progress = 0;
        foreach ($selesai as $code) {
            if (!is_string($code) || !isset($weights[$code]) || isset($seen[$code])) throw new \InvalidArgumentException('Invalid completed stage');
            $seen[$code] = true; $progress += $weights[$code];
        }
        if (($status === 'selesai') !== ($progress === 100) || ($status === 'belum_dimulai' && $progress !== 0)) throw new \InvalidArgumentException('Status conflicts with progress');
        return ['persentase'=>$progress,'status'=>$status,'jumlah_tahapan'=>count($weights),'tahapan_selesai'=>count($seen)];
    }

    // Each item must represent one distinct service instance within an order.
    public function order(array $layanan): array
    {
        if (!array_is_list($layanan)) throw new \InvalidArgumentException('Invalid service list');
        $seen = []; $sum = 0; $count = 0; $cancelled = 0;
        foreach ($layanan as $item) {
            if (!is_array($item) || !is_int($item['id'] ?? null) || $item['id'] < 1 || isset($seen[$item['id']])) throw new \InvalidArgumentException('Invalid service identity');
            $seen[$item['id']] = true;
            $result = $this->layanan($item['tahapan'] ?? [], $item['selesai'] ?? [], $item['status'] ?? '');
            if ($result['status'] === 'dibatalkan') { $cancelled++; continue; }
            $sum += $result['persentase']; $count++;
        }
        return ['persentase'=>$count ? intdiv($sum,$count) : null,'jumlah_layanan_aktif'=>$count,'jumlah_dibatalkan'=>$cancelled,'selesai'=>$count > 0 && $sum === 100*$count];
    }
}
