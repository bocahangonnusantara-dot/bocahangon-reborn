@extends('layouts.app')

@section('title', 'Riwayat Monitoring')
@section('page-title', 'Riwayat Monitoring')

@section('content')
<section class="monitoring-page">
    <header class="monitoring-page-heading">
        <a class="monitoring-back-link" href="{{ route('monitoring.index') }}">← Kembali ke Monitoring</a>
        <h2>Riwayat Monitoring</h2>
        <p>Halaman penyimpanan dan penelusuran riwayat aktivitas monitoring.</p>
    </header>
    @include('pages.monitoring.partials.empty-state', [
        'title' => 'Riwayat monitoring belum tersedia',
        'description' => 'Riwayat belum dapat ditampilkan karena modul belum terhubung ke penyimpanan aktivitas.',
    ])
</section>
@endsection
