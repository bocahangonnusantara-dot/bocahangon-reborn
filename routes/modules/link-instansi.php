<?php

use Illuminate\Support\Facades\Route;

Route::get('/link-instansi', function () {
    $title = 'Link Instansi';
    $description = 'Akses cepat ke layanan resmi instansi yang sering digunakan.';
    $links = [
        [
            'name' => 'AHU Online',
            'category' => 'Administrasi Hukum Umum',
            'description' => 'Layanan administrasi hukum umum Kementerian Hukum.',
            'url' => 'https://ahu.go.id/',
        ],
        [
            'name' => 'ATR/BPN',
            'category' => 'Pertanahan',
            'description' => 'Situs resmi Kementerian Agraria dan Tata Ruang/Badan Pertanahan Nasional.',
            'url' => 'https://www.atrbpn.go.id/',
        ],
        [
            'name' => 'BHUMI ATR/BPN',
            'category' => 'Pertanahan',
            'description' => 'Peta interaktif dan informasi geospasial pertanahan.',
            'url' => 'https://bhumi.atrbpn.go.id/',
        ],
        [
            'name' => 'DJP Online',
            'category' => 'Perpajakan',
            'description' => 'Layanan perpajakan daring Direktorat Jenderal Pajak.',
            'url' => 'https://djponline.pajak.go.id/',
        ],
        [
            'name' => 'JDIH Kementerian Hukum',
            'category' => 'Dokumentasi Hukum',
            'description' => 'Jaringan dokumentasi dan informasi hukum Kementerian Hukum.',
            'url' => 'https://jdih.kemenkum.go.id/',
        ],
        [
            'name' => 'OSS Indonesia',
            'category' => 'Perizinan Berusaha',
            'description' => 'Sistem Perizinan Berusaha Terintegrasi Secara Elektronik.',
            'url' => 'https://oss.go.id/',
        ],
    ];
    $query = trim((string) request('q'));
    $filteredLinks = collect($links)
        ->filter(function (array $link) use ($query) {
            $haystack = implode(' ', [$link['name'], $link['category'], $link['description']]);

            return $query === '' || mb_stripos($haystack, $query) !== false;
        })
        ->values();

    return view('pages.referensi.directory', compact('title', 'description', 'filteredLinks', 'query'));
})->name('link-instansi.index');
