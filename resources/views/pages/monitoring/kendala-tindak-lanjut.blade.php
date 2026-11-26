@extends('layouts.app')

@section('title', 'Kendala dan Tindak Lanjut')
@section('page-title', 'Kendala dan Tindak Lanjut')

@section('content')
<section class="monitoring-page">
    <header class="monitoring-page-heading">
        <a class="monitoring-back-link" href="{{ route('monitoring.index') }}">← Kembali ke Monitoring</a>
        <h2>Kendala dan Tindak Lanjut</h2>
        <p>Halaman pencatatan kendala pekerjaan dan tindak lanjut penyelesaiannya.</p>
    </header>
    @include('pages.monitoring.partials.empty-state', [
        'title' => 'Belum ada data kendala',
        'description' => 'Modul tindak lanjut belum terhubung ke sumber data pekerjaan. Tidak ada kendala atau tindak lanjut contoh yang ditampilkan.',
    ])
</section>
@endsection
