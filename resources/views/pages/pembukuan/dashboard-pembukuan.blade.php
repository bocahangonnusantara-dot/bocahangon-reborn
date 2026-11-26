@extends('layouts.app')

@section('title', 'Dashboard Pembukuan')
@section('page-title', 'Dashboard Pembukuan')

@section('content')
@php
    $items = [
        ['route' => 'pembukuan.akun.index', 'icon' => '≡', 'title' => 'Akun', 'description' => 'Akses kelompok akun pembukuan kantor.'],
        ['route' => 'pembukuan.data.index', 'icon' => '▦', 'title' => 'Data', 'description' => 'Data pendukung untuk modul pembukuan.'],
        ['route' => 'pembukuan.transaksi.index', 'icon' => '↔', 'title' => 'Transaksi', 'description' => 'Pilih jenis transaksi keuangan kantor.'],
        ['route' => 'pembukuan.laporan-jurnal.index', 'icon' => '▤', 'title' => 'Laporan Jurnal', 'description' => 'Akses jurnal dan laporan keuangan.'],
        ['route' => 'pembukuan.slip-gaji.index', 'icon' => 'Rp', 'title' => 'Slip Gaji', 'description' => 'Akses pengelolaan slip gaji.'],
        ['route' => 'pembukuan.spt-tahunan.index', 'icon' => '▣', 'title' => 'SPT Tahunan', 'description' => 'Akses modul SPT Tahunan.'],
    ];
@endphp

<section class="pembukuan-dashboard" aria-labelledby="pembukuan-dashboard-title">
    <header class="pembukuan-dashboard-header">
        <div>
            <p class="pembukuan-dashboard-eyebrow">KEUANGAN KANTOR</p>
            <h1 id="pembukuan-dashboard-title">Dashboard Pembukuan</h1>
            <p>Pusat pengelolaan akun, transaksi, dan laporan keuangan kantor.</p>
        </div>
    </header>
    <nav class="pembukuan-dashboard-grid" aria-label="Modul Pembukuan">
        @foreach($items as $item)
            <a class="pembukuan-dashboard-card" href="{{ route($item['route']) }}">
                <span class="pembukuan-dashboard-card-icon" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="pembukuan-dashboard-card-copy">
                    <strong>{{ $item['title'] }}</strong>
                    <span>{{ $item['description'] }}</span>
                </span>
                <span class="pembukuan-dashboard-card-arrow" aria-hidden="true">&#8599;</span>
            </a>
        @endforeach
    </nav>
</section>

@endsection
