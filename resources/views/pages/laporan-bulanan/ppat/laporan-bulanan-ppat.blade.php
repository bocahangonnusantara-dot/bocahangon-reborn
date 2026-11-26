
@extends('layouts.app')

@section('title', 'Laporan Bulanan PPAT')
@section('page-title', 'Laporan Bulanan PPAT')

@section('content')

<section class="laporan-bulanan-ppat" aria-labelledby="laporan-bulanan-ppat-title">
    <header>
        <p class="laporan-bulanan-eyebrow">ARSIP DAN PELAPORAN PPAT</p>
        <h2 id="laporan-bulanan-ppat-title">Pilih jenis laporan</h2>
        <p class="laporan-bulanan-ppat-intro">Buka buku daftar atau laporan bulanan PPAT.</p>
    </header>

    <nav class="laporan-bulanan-ppat-grid" aria-label="Laporan bulanan PPAT">
        <a href="{{ route('laporan-bulanan.ppat.buku-daftar-akta') }}" class="laporan-bulanan-ppat-card">
            <span class="laporan-bulanan-ppat-icon" aria-hidden="true">A</span>
            <strong>Buku Daftar Akta PPAT</strong>
            <span class="laporan-bulanan-dashboard-arrow" aria-hidden="true">&#8599;</span>
        </a>

        <a href="{{ route('laporan-bulanan.ppat.akta-ppat') }}" class="laporan-bulanan-ppat-card">
            <span class="laporan-bulanan-ppat-icon" aria-hidden="true">L</span>
            <strong>Laporan Bulanan Akta PPAT</strong>
            <span class="laporan-bulanan-dashboard-arrow" aria-hidden="true">&#8599;</span>
        </a>
    </nav>
</section>

@endsection
