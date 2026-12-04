<?php
namespace App\Services;

use App\Models\Kwitansi;
use App\Models\PembukuanAkun;
use App\Models\PembukuanTransaksi;
use InvalidArgumentException;

/** Read-only preflight. Never posts or authorizes posting. */
class PembukuanValidasiJurnalKwitansiService
{
    public function __construct(private PembukuanRencanaJurnalKwitansiService $planner) {}

    public function pastikanBelumJurnal(int $kwitansiId): array
    {
        if ($kwitansiId < 1) {
            throw new InvalidArgumentException('ID Kwitansi tidak valid.');
        }
        $sumber = ['sumber_modul' => 'kwitansi', 'sumber_id' => $kwitansiId,
            'sumber_kunci' => 'kwitansi:' . $kwitansiId . ':terima'];
        if (PembukuanTransaksi::query()->where(function ($q) use ($sumber) {
            $q->where('sumber_kunci', $sumber['sumber_kunci'])
              ->orWhere(function ($q) use ($sumber) {
                  $q->where('sumber_modul', $sumber['sumber_modul'])->where('sumber_id', $sumber['sumber_id']);
              });
        })->exists()) {
            throw new InvalidArgumentException('Kwitansi sudah memiliki riwayat jurnal.');
        }
        return $sumber;
    }

    public function periksa(int $kwitansiId, array $alokasi): array
    {
        $kwitansi = Kwitansi::query()->aktif()->find($kwitansiId);
        if (!$kwitansi) {
            throw new InvalidArgumentException('Kwitansi aktif tidak ditemukan.');
        }
        $sumber = $this->pastikanBelumJurnal($kwitansiId);
        $rencana = $this->planner->susun((string) $kwitansi->metode_pembayaran,
            (string) $kwitansi->jumlah_pembayaran, $alokasi);
        $aturan = [
            '1110' => ['aset', 'aset', 'debit'], '1120' => ['aset', 'aset', 'debit'],
            '1840' => ['aset', 'piutang', 'debit'],
            '2600' => ['kewajiban', 'hutang', 'kredit'], '2700' => ['kewajiban', 'hutang', 'kredit'],
            '4100' => ['pendapatan', 'pemasukan', 'kredit'], '4200' => ['pendapatan', 'pemasukan', 'kredit'],
            '4300' => ['pendapatan', 'pemasukan', 'kredit'],
        ];
        $akun = PembukuanAkun::query()->whereIn('kode_akun', array_column($rencana['jurnal'], 'kode_akun'))->get()->keyBy('kode_akun');
        $rincian = [];
        foreach ($rencana['jurnal'] as $baris) {
            $kode = $baris['kode_akun'];
            $master = $akun->get($kode);
            if (!$master || !$master->is_active || !$master->is_posting ||
                [$master->kelompok_akun, $master->jenis_akun, $master->saldo_normal] !== $aturan[$kode]) {
                throw new InvalidArgumentException('Master akun tidak sesuai: ' . $kode);
            }
            $rincian[] = ['akun_id' => (int) $master->id, 'kode_akun' => $kode,
                'debit' => $baris['debit'], 'kredit' => $baris['kredit']];
        }
        return ['kwitansi_id' => $kwitansiId, 'sumber' => $sumber, 'akun_valid' => true,
            'belum_jurnal' => true, 'seimbang' => $rencana['seimbang'], 'siap_posting' => false,
            'jurnal' => $rincian];
    }
}
