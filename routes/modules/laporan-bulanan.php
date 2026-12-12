<?php

use Illuminate\Support\Facades\Route;

Route::prefix('laporan-bulanan')->name('laporan-bulanan.')->group(function () {
    Route::view('/', 'pages.laporan-bulanan.laporan-bulanan')->name('index');
    Route::get('/pratinjau-output/{book}/{mode}', \App\Http\Controllers\LaporanBulananPreviewOutputController::class)->middleware('auth')->whereIn('book', ['buku-daftar-akta','buku-daftar-cv','buku-daftar-pt','buku-daftar-yayasan','buku-daftar-legalisasi','buku-daftar-warmeking','buku-daftar-protes','copi-collantionne','klapper-buku-daftar-akta-notaris','klapper-legalisasi','akta-notaris','wasiat','buku-daftar-keterangan-waris','buku-daftar-akta-ppat','akta-ppat'])->whereIn('mode', ['pdf','cetak'])->name('preview-output');

    Route::prefix('notaris')->name('notaris.')->group(function () {
        Route::view('/', 'pages.laporan-bulanan.notaris.laporan-bulanan-notaris')->name('index');
        Route::view('/laporan-bulanan-akta-notaris', 'pages.laporan-bulanan.notaris.laporan-bulanan-akta-notaris')->name('akta-notaris');
        Route::view('/buku-daftar-akta', 'pages.laporan-bulanan.notaris.buku-daftar-akta')->name('buku-daftar-akta');
        Route::view('/buku-daftar-cv', 'pages.laporan-bulanan.notaris.buku-daftar-cv')->name('buku-daftar-cv');
        Route::view('/buku-daftar-pt', 'pages.laporan-bulanan.notaris.buku-daftar-pt')->name('buku-daftar-pt');
        Route::view('/buku-daftar-yayasan', 'pages.laporan-bulanan.notaris.buku-daftar-yayasan')->name('buku-daftar-yayasan');
        Route::view('/buku-daftar-legalisasi', 'pages.laporan-bulanan.notaris.buku-daftar-legalisasi')->name('buku-daftar-legalisasi');
        Route::view('/buku-daftar-warmeking', 'pages.laporan-bulanan.notaris.buku-daftar-warmeking')->name('buku-daftar-warmeking');
        Route::view('/buku-daftar-protes', 'pages.laporan-bulanan.notaris.buku-daftar-protes')->name('buku-daftar-protes');
        Route::view('/copi-collantionne', 'pages.laporan-bulanan.notaris.copi-collantionne')->name('copi-collantionne');
        Route::view('/klapper-buku-daftar-akta-notaris', 'pages.laporan-bulanan.notaris.klapper-buku-daftar-akta-notaris')->name('klapper-buku-daftar-akta-notaris');
        Route::view('/klapper-buku-daftar-legalisasi', 'pages.laporan-bulanan.notaris.klapper-buku-daftar-legalisasi')->name('klapper-legalisasi');
        Route::view('/wasiat', 'pages.laporan-bulanan.notaris.laporan-bulanan-wasiat')->name('wasiat');
        Route::view('/buku-daftar-keterangan-waris', 'pages.laporan-bulanan.notaris.buku-daftar-keterangan-waris')->name('buku-daftar-keterangan-waris');

        // Endpoint lama tidak memiliki view sendiri; arahkan ke daftar laporan Notaris.
        Route::redirect('/klapper', '/laporan-bulanan/notaris')->name('klapper');
    });

    Route::prefix('ppat')->name('ppat.')->group(function () {
        Route::view('/', 'pages.laporan-bulanan.ppat.laporan-bulanan-ppat')->name('index');
        Route::view('/buku-daftar-akta-ppat', 'pages.laporan-bulanan.ppat.buku-daftar-akta-ppat.buku-daftar-akta-ppat')->name('buku-daftar-akta');
        Route::view('/laporan-bulanan-akta-ppat', 'pages.laporan-bulanan.ppat.laporan-bulanan-akta-ppat.laporan-bulanan-akta-ppat')->name('akta-ppat');
    });
});
