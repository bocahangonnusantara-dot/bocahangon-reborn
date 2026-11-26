
@extends('layouts.app')

@section('title', 'Laporan Bulanan Notaris')
@section('page-title', 'Laporan Bulanan Notaris')

@section('content')

<div class="laporan-notaris-index">

    {{-- HEADER HALAMAN --}}
    <div class="laporan-notaris-header">
        <div class="laporan-notaris-header-content">

            <span class="laporan-notaris-eyebrow">
                <i class="fas fa-folder-open"></i>
                ADMINISTRASI NOTARIS
            </span>

            <h1>Laporan Bulanan Notaris</h1>

            <p>
                Pusat pengelolaan buku register dan laporan bulanan Notaris.
                Pilih jenis laporan yang ingin dibuka.
            </p>

        </div>

        <a href="{{ route('laporan-bulanan.index') }}"
           class="laporan-notaris-back">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @php
        $menuLaporan = [
            [
                'judul' => 'Buku Daftar Akta Notaris',
                'deskripsi' => 'Pencatatan nomor urut, nomor bulanan, tanggal, sifat surat, dan nama penghadap.',
                'icon' => 'fa-book',
                'route' => 'laporan-bulanan.notaris.buku-daftar-akta',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Buku Daftar CV',
                'deskripsi' => 'Register pencatatan akta pendirian dan perubahan CV.',
                'icon' => 'fa-book-open',
                'route' => 'laporan-bulanan.notaris.buku-daftar-cv',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Buku Daftar PT',
                'deskripsi' => 'Register pencatatan akta pendirian dan perubahan PT.',
                'icon' => 'fa-building',
                'route' => 'laporan-bulanan.notaris.buku-daftar-pt',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Buku Daftar Yayasan',
                'deskripsi' => 'Register pencatatan akta pendirian dan perubahan Yayasan.',
                'icon' => 'fa-landmark',
                'route' => 'laporan-bulanan.notaris.buku-daftar-yayasan',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Buku Daftar Legalisasi',
                'deskripsi' => 'Pencatatan dokumen dan tanda tangan yang dilegalisasi.',
                'icon' => 'fa-file-signature',
                'route' => 'laporan-bulanan.notaris.buku-daftar-legalisasi',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Buku Daftar Warmeking',
                'deskripsi' => 'Pencatatan dokumen yang dibukukan atau didaftarkan.',
                'icon' => 'fa-file-circle-check',
                'route' => 'laporan-bulanan.notaris.buku-daftar-warmeking',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Buku Daftar Protes',
                'deskripsi' => 'Pencatatan akta protes terkait surat berharga.',
                'icon' => 'fa-file-lines',
                'route' => 'laporan-bulanan.notaris.buku-daftar-protes',
                'kategori' => 'Buku Register',
            ],
            [
                'judul' => 'Copi Collantionne',
                'deskripsi' => 'Pencatatan pencocokan salinan dengan dokumen aslinya.',
                'icon' => 'fa-copy',
                'route' => 'laporan-bulanan.notaris.copi-collantionne',
                'kategori' => 'Buku Register',
            ],
           [
    'judul' => 'Klapper Buku Daftar Akta Notaris',
    'deskripsi' => 'Daftar indeks untuk memudahkan pencarian akta Notaris.',
    'icon' => 'fa-list',
    'route' => 'laporan-bulanan.notaris.klapper-buku-daftar-akta-notaris',
    'kategori' => 'Klapper',
],
            [
                'judul' => 'Klapper Buku Daftar Legalisasi',
                'deskripsi' => 'Daftar indeks pencatatan dokumen legalisasi.',
                'icon' => 'fa-list-check',
                'route' => 'laporan-bulanan.notaris.klapper-legalisasi',
                'kategori' => 'Klapper',
            ],
            [
                'judul' => 'Laporan Bulanan Akta Notaris',
                'deskripsi' => 'Rekapitulasi laporan bulanan akta Notaris.',
                'icon' => 'fa-file-invoice',
                'route' => 'laporan-bulanan.notaris.akta-notaris',
                'kategori' => 'Laporan Bulanan',
            ],
           [
    'judul' => 'Laporan Bulanan Wasiat',
    'deskripsi' => 'Pencatatan dan rekapitulasi laporan bulanan wasiat.',
    'icon' => 'fa-file-pdf',
    'route' => 'laporan-bulanan.notaris.wasiat',
    'kategori' => 'Laporan Bulanan',
],
            [
    'judul' => 'Buku Daftar Keterangan Waris',
    'deskripsi' => 'Register pencatatan akta dan keterangan mengenai ahli waris.',
    'icon' => 'fa-users',
    'route' => 'laporan-bulanan.notaris.buku-daftar-keterangan-waris',
    'kategori' => 'Buku Register',
],
        ];
    @endphp

    {{-- RINGKASAN MENU --}}
    <div class="laporan-notaris-summary">

        <div class="laporan-notaris-summary-icon">
            <i class="fas fa-folder-open"></i>
        </div>

        <div class="laporan-notaris-summary-content">
            <span>Total Menu Laporan</span>
            <strong>{{ count($menuLaporan) }} Menu</strong>
            <small>
                Buku register, klapper, dan laporan bulanan
            </small>
        </div>

        <div class="laporan-notaris-summary-decoration">
            <i class="fas fa-book-open"></i>
        </div>

    </div>

    {{-- JUDUL DAFTAR --}}
    <div class="laporan-notaris-section-header">

        <div>
            <span class="laporan-notaris-section-label">
                DAFTAR MENU
            </span>

            <h3>Buku Register dan Laporan</h3>

            <p>
                Pilih salah satu menu untuk membuka halaman
                pengelolaan laporan.
            </p>
        </div>

    </div>

    {{-- GRID MENU --}}
    <div class="laporan-notaris-grid">

        @foreach ($menuLaporan as $menu)

            @php
                $routeTersedia = \Illuminate\Support\Facades\Route::has($menu['route']);
            @endphp

            @if ($routeTersedia)

                <a href="{{ route($menu['route']) }}"
                   class="laporan-notaris-card">

                    <div class="laporan-notaris-card-top">

                        <div class="laporan-notaris-card-icon">
                            <i class="fas {{ $menu['icon'] }}"></i>
                        </div>

                        <span class="laporan-notaris-category">
                            {{ $menu['kategori'] }}
                        </span>

                    </div>

                    <div class="laporan-notaris-card-content">

                        <h4>{{ $menu['judul'] }}</h4>

                        <p>{{ $menu['deskripsi'] }}</p>

                    </div>

                    <div class="laporan-notaris-card-footer">

                        <span>Buka halaman</span>

                        <i class="fas fa-arrow-right"></i>

                    </div>

                </a>

            @else

                <div class="laporan-notaris-card laporan-notaris-card-disabled">

                    <div class="laporan-notaris-card-top">

                        <div class="laporan-notaris-card-icon">
                            <i class="fas {{ $menu['icon'] }}"></i>
                        </div>

                        <span class="laporan-notaris-category">
                            {{ $menu['kategori'] }}
                        </span>

                    </div>

                    <div class="laporan-notaris-card-content">

                        <h4>{{ $menu['judul'] }}</h4>

                        <p>{{ $menu['deskripsi'] }}</p>

                    </div>

                    <div class="laporan-notaris-card-footer">

                        <span>Route belum tersedia</span>

                        <i class="fas fa-lock"></i>

                    </div>

                </div>

            @endif

        @endforeach

    </div>

</div>

@endsection
