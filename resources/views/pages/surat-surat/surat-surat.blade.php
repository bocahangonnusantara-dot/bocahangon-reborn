@extends('layouts.app')

@section('title', 'Surat-Surat')
@section('page-title', 'Surat-Surat')

@section('content')
@php
    $items = [
        ['route' => 'surat-surat.surat-kuasa', 'mark' => 'SK', 'title' => 'Surat Kuasa', 'description' => 'Dokumen surat kuasa Notaris dan PPAT.'],
        ['route' => 'surat-surat.surat-pernyataan', 'mark' => 'SP', 'title' => 'Surat Pernyataan', 'description' => 'Kumpulan jenis surat pernyataan.'],
        ['route' => 'surat-surat.covernote', 'mark' => 'CN', 'title' => 'Covernote', 'description' => 'Pembuatan dan pengelolaan covernote.'],
        ['route' => 'surat-surat.sidik-jari', 'mark' => 'SJ', 'title' => 'Sidik Jari', 'description' => 'Dokumen administrasi sidik jari.'],
        ['route' => 'surat-surat.surat-keluar', 'mark' => 'SK', 'title' => 'Surat Keluar', 'description' => 'Pengelolaan surat keluar kantor.'],
        ['route' => 'surat-surat.surat-masuk', 'mark' => 'SM', 'title' => 'Surat Masuk', 'description' => 'Pengelolaan surat masuk kantor.'],
        ['route' => 'surat-surat.surat-tugas', 'mark' => 'ST', 'title' => 'Surat Tugas', 'description' => 'Pembuatan surat tugas.'],
        ['route' => 'surat-surat.permohonan-kerjasama', 'mark' => 'KS', 'title' => 'Permohonan Kerja Sama', 'description' => 'Dokumen permohonan kerja sama.'],
        ['route' => 'surat-surat.permohonan-buka-blokir', 'mark' => 'BB', 'title' => 'Permohonan Buka Blokir', 'description' => 'Dokumen permohonan pembukaan blokir.'],
        ['route' => 'surat-surat.surat-penawaran', 'mark' => 'SP', 'title' => 'Surat Penawaran', 'description' => 'Pembuatan surat penawaran.'],
    ];
@endphp

<section class="surat-surat-index" aria-labelledby="surat-surat-index-title">
    <header class="surat-surat-index-header">
        <h2 id="surat-surat-index-title">Surat-Surat</h2>
        <p>Pengelolaan dokumen dan administrasi Surat-Surat Notaris dan PPAT.</p>
    </header>

    <nav class="surat-surat-category-grid" aria-label="Kategori Surat-Surat">
        @foreach ($items as $item)
            <a class="surat-surat-category-card" href="{{ route($item['route']) }}">
                <span class="surat-surat-category-mark" aria-hidden="true">{{ $item['mark'] }}</span>
                <span class="surat-surat-category-copy">
                    <strong>{{ $item['title'] }}</strong>
                    <span>{{ $item['description'] }}</span>
                </span>
                <span class="surat-surat-category-arrow" aria-hidden="true">↗</span>
            </a>
        @endforeach
    </nav>
</section>
@endsection
