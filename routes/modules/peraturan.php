<?php

use Illuminate\Support\Facades\Route;

Route::get('/peraturan', function () {
    $title = 'Peraturan';
    $description = 'Telusuri sumber resmi peraturan dan dokumentasi hukum Indonesia.';
    $links = [
        [
            'name' => 'JDIH Nasional',
            'category' => 'Dokumentasi Hukum',
            'description' => 'Portal Jaringan Dokumentasi dan Informasi Hukum Nasional.',
            'url' => 'https://jdihn.go.id/',
        ],
        [
            'name' => 'JDIH Kementerian Hukum',
            'category' => 'Kementerian',
            'description' => 'Dokumentasi produk hukum di lingkungan Kementerian Hukum.',
            'url' => 'https://jdih.kemenkum.go.id/',
        ],
        [
            'name' => 'JDIH DPR RI',
            'category' => 'Lembaga Negara',
            'description' => 'Jaringan dokumentasi dan informasi hukum Dewan Perwakilan Rakyat.',
            'url' => 'https://jdih.dpr.go.id/',
        ],
        [
            'name' => 'Database Peraturan BPK',
            'category' => 'Peraturan Perundang-undangan',
            'description' => 'Basis data peraturan perundang-undangan yang dikelola BPK RI.',
            'url' => 'https://peraturan.bpk.go.id/',
        ],
        [
            'name' => 'Peraturan.go.id',
            'category' => 'Peraturan Perundang-undangan',
            'description' => 'Portal resmi dokumentasi dan informasi peraturan perundang-undangan.',
            'url' => 'https://peraturan.go.id/',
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
})->name('peraturan.index');
