
@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan')

@section('content')
@php
    $items = [
        ['route' => 'laporan-bulanan.notaris.index', 'icon' => 'N', 'title' => 'Laporan Bulanan Notaris', 'description' => 'Pilih buku dan laporan bulanan Notaris.'],
        ['route' => 'laporan-bulanan.ppat.index', 'icon' => 'P', 'title' => 'Laporan Bulanan PPAT', 'description' => 'Pilih buku dan laporan bulanan PPAT.'],
    ];
@endphp

<section class="laporan-bulanan-dashboard" aria-labelledby="laporan-bulanan-title">
    <header class="laporan-bulanan-dashboard-header">
        <div>
            <p class="laporan-bulanan-eyebrow">ARSIP DAN PELAPORAN</p>
            <h2 id="laporan-bulanan-title">Laporan Bulanan</h2>
            <p>Pilih kelompok laporan yang ingin dibuka.</p>
        </div>
    </header>
    <nav class="laporan-bulanan-dashboard-grid" aria-label="Jenis laporan bulanan">
        @foreach($items as $item)
            <a class="laporan-bulanan-dashboard-card" href="{{ route($item['route']) }}">
                <span class="laporan-bulanan-dashboard-icon" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="laporan-bulanan-dashboard-copy">
                    <strong>{{ $item['title'] }}</strong>
                    <span>{{ $item['description'] }}</span>
                </span>
                <span class="laporan-bulanan-dashboard-arrow" aria-hidden="true">&#8599;</span>
            </a>
        @endforeach
    </nav>
</section>

@endsection
