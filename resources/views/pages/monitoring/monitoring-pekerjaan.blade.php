@extends('layouts.app')

@section('title', 'Monitoring Pekerjaan')
@section('page-title', 'Monitoring Pekerjaan')

@section('content')
<section class="monitoring-page">
    <header class="monitoring-page-heading">
        <a class="monitoring-back-link" href="{{ route('monitoring.index') }}">← Kembali ke Monitoring</a>
        <h2>Monitoring Pekerjaan</h2>
        <p>Halaman pemantauan perkembangan dan status penyelesaian pekerjaan.</p>
    </header>
    @include('pages.monitoring.partials.empty-state', [
        'title' => 'Data monitoring belum tersedia',
        'description' => 'Modul ini belum terhubung ke sumber data pekerjaan. Tidak ada status atau aktivitas contoh yang ditampilkan.',
    ])
</section>
@endsection
