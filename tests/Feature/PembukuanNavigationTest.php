<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class PembukuanNavigationTest extends TestCase
{
    public function test_all_pembukuan_pages_can_be_rendered(): void
    {
        $this->actingAs(new User([
            'name' => 'Pembukuan Tester',
            'email' => 'pembukuan@example.test',
        ]));

        $paths = [
            '/pembukuan',
            '/pembukuan/akun',
            '/pembukuan/akun/aset',
            '/pembukuan/akun/modal',
            '/pembukuan/akun/pemasukan',
            '/pembukuan/akun/pengeluaran',
            '/pembukuan/akun/hutang',
            '/pembukuan/akun/piutang',
            '/pembukuan/data',
            '/pembukuan/data/hutang',
            '/pembukuan/data/piutang',
            '/pembukuan/transaksi',
            '/pembukuan/transaksi/pemasukan',
            '/pembukuan/transaksi/pengeluaran',
            '/pembukuan/transaksi/tambah-hutang',
            '/pembukuan/transaksi/pembayaran-hutang',
            '/pembukuan/transaksi/tambah-piutang',
            '/pembukuan/transaksi/penyetoran-piutang',
            '/pembukuan/transaksi/tambah-modal',
            '/pembukuan/transaksi/tarik-modal',
            '/pembukuan/transaksi/penyesuaian',
            '/pembukuan/transaksi/set-modal-awal',
            '/pembukuan/laporan-jurnal',
            '/pembukuan/laporan-jurnal/buku-besar',
            '/pembukuan/laporan-jurnal/neraca-saldo',
            '/pembukuan/laporan-jurnal/neraca',
            '/pembukuan/laporan-jurnal/rugi-laba',
            '/pembukuan/laporan-jurnal/informasi-saldo',
            '/pembukuan/laporan-jurnal/bulanan',
            '/pembukuan/laporan-jurnal/tahunan',
            '/pembukuan/slip-gaji',
            '/pembukuan/slip-gaji/buat',
            '/pembukuan/slip-gaji/1/preview',
            '/pembukuan/spt-tahunan',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }
}
