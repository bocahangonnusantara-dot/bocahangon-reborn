<?php

use Illuminate\Support\Facades\Route;

Route::prefix('pembukuan')->name('pembukuan.')->group(function () {
    Route::view('/', 'pages.pembukuan.dashboard-pembukuan')->name('index');

    Route::view('/akun', 'pages.pembukuan.akun.akun-pembukuan')->name('akun.index');
    Route::view('/data', 'pages.pembukuan.data.data-pembukuan')->name('data.index');
    Route::view('/transaksi', 'pages.pembukuan.transaksi.transaksi-pembukuan')->name('transaksi.index');
    Route::view('/laporan-jurnal', 'pages.pembukuan.laporan-jurnal.laporan-jurnal')->name('laporan-jurnal.index');

    Route::view('/slip-gaji', 'pages.pembukuan.slip-gaji.slip-gaji')->name('slip-gaji.index');
    Route::view('/slip-gaji/buat', 'pages.pembukuan.slip-gaji.buat-slip-gaji')->name('slip-gaji.create');
    Route::get('/slip-gaji/{nomor}/preview', function (string $nomor) {
        return view('pages.pembukuan.slip-gaji.preview-slip-gaji', compact('nomor'));
    })->name('slip-gaji.preview');
    Route::view('/spt-tahunan', 'pages.pembukuan.spt-tahunan.spt-tahunan')->name('spt-tahunan.index');

    Route::view('/akun/aset', 'pages.pembukuan.akun.aset.aset')->name('akun.aset');
    Route::view('/akun/modal', 'pages.pembukuan.akun.akun-modal.akun-modal')->name('akun.modal');
    Route::view('/akun/pemasukan', 'pages.pembukuan.akun.akun-pemasukan.akun-pemasukan')->name('akun.pemasukan');
    Route::view('/akun/pengeluaran', 'pages.pembukuan.akun.akun-pengeluaran.akun-pengeluaran')->name('akun.pengeluaran');
    Route::view('/akun/hutang', 'pages.pembukuan.akun.akun-hutang.akun-hutang')->name('akun.hutang');
    Route::view('/akun/piutang', 'pages.pembukuan.akun.akun-piutang.akun-piutang')->name('akun.piutang');

    Route::view('/data/hutang', 'pages.pembukuan.data.hutang.data-hutang')->name('data.hutang');
    Route::view('/data/piutang', 'pages.pembukuan.data.piutang.data-piutang')->name('data.piutang');

    Route::view('/transaksi/pemasukan', 'pages.pembukuan.transaksi.pemasukan.pemasukan')->name('transaksi.pemasukan');
    Route::view('/transaksi/pengeluaran', 'pages.pembukuan.transaksi.pengeluaran.pengeluaran')->name('transaksi.pengeluaran');
    Route::view('/transaksi/tambah-hutang', 'pages.pembukuan.transaksi.tambah-hutang.tambah-hutang')->name('transaksi.tambah-hutang');
    Route::view('/transaksi/pembayaran-hutang', 'pages.pembukuan.transaksi.pembayaran-hutang.pembayaran-hutang')->name('transaksi.pembayaran-hutang');
    Route::view('/transaksi/tambah-piutang', 'pages.pembukuan.transaksi.tambah-piutang.tambah-piutang')->name('transaksi.tambah-piutang');
    Route::view('/transaksi/penyetoran-piutang', 'pages.pembukuan.transaksi.penyetoran-piutang.penyetoran-piutang')->name('transaksi.penyetoran-piutang');
    Route::view('/transaksi/tambah-modal', 'pages.pembukuan.transaksi.tambah-modal.tambah-modal')->name('transaksi.tambah-modal');
    Route::view('/transaksi/tarik-modal', 'pages.pembukuan.transaksi.tarik-modal.tarik-modal')->name('transaksi.tarik-modal');
    Route::view('/transaksi/penyesuaian', 'pages.pembukuan.transaksi.penyesuaian.penyesuaian')->name('transaksi.penyesuaian');
    Route::view('/transaksi/set-modal-awal', 'pages.pembukuan.transaksi.set-modal-awal.set-modal-awal')->name('transaksi.set-modal-awal');

    Route::view('/laporan-jurnal/buku-besar', 'pages.pembukuan.laporan-jurnal.buku-besar.buku-besar')->name('laporan.buku-besar');
    Route::view('/laporan-jurnal/neraca-saldo', 'pages.pembukuan.laporan-jurnal.neraca-saldo.neraca-saldo')->name('laporan.neraca-saldo');
    Route::view('/laporan-jurnal/neraca', 'pages.pembukuan.laporan-jurnal.neraca.neraca')->name('laporan.neraca');
    Route::view('/laporan-jurnal/rugi-laba', 'pages.pembukuan.laporan-jurnal.rugi-laba.rugi-laba')->name('laporan.rugi-laba');
    Route::view('/laporan-jurnal/informasi-saldo', 'pages.pembukuan.laporan-jurnal.informasi-saldo.informasi-saldo')->name('laporan.informasi-saldo');
    Route::view('/laporan-jurnal/bulanan', 'pages.pembukuan.laporan-jurnal.bulanan.laporan-jurnal-bulanan')->name('laporan.bulanan');
    Route::view('/laporan-jurnal/tahunan', 'pages.pembukuan.laporan-jurnal.tahunan.laporan-jurnal-tahunan')->name('laporan.tahunan');
});
