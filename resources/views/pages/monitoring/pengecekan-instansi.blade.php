@extends('layouts.app')

@section('title', 'Pengecekan Instansi')
@section('page-title', 'Pengecekan Instansi')

@section('content')
<section class="monitoring-page">
    <header class="monitoring-page-heading">
        <a class="monitoring-back-link" href="{{ route('monitoring.index') }}">← Kembali ke Monitoring</a>
        <h2>Pengecekan Instansi</h2>
        <p>Halaman pencatatan aktivitas pengecekan pekerjaan ke instansi terkait.</p>
    </header>
    @include('pages.monitoring.partials.empty-state', [
        'title' => 'Catatan pengecekan belum tersedia',
        'description' => 'Pencatatan pengecekan instansi belum terhubung ke penyimpanan data. Tidak ada catatan contoh yang ditampilkan.',
    ])
</section>
@endsection
