
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')
<div class="layanan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum') }}">
            ← Kembali ke Badan Hukum
        </a>

        <h1>Perseroan Terbatas (PT)</h1>

        <p>
            Pilih jenis Perseroan Terbatas
            untuk melihat daftar layanan Notaris.
        </p>

    </div>

    <div class="layanan-grid">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum/pt/pmdn') }}"
           class="layanan-card">

            <div class="layanan-icon">🏢</div>

            <h3>PT PMDN</h3>

            <p>
                Perseroan Terbatas Penanaman
                Modal Dalam Negeri.
            </p>

        </a>

        <a href="{{ url('/layanan/akta-notaris/badan-hukum/pt/pma') }}"
           class="layanan-card">

            <div class="layanan-icon">🌐</div>

            <h3>PT PMA</h3>

            <p>
                Perseroan Terbatas Penanaman
                Modal Asing.
            </p>

        </a>

    </div>

</div>
@endsection
