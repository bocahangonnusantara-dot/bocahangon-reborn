
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page pt-layanan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum') }}">
            ← Kembali ke Badan Hukum
        </a>

        <h1>Koperasi</h1>

        <p>
            Pilih jenis Koperasi untuk melihat
            daftar layanan akta Notaris.
        </p>

    </div>

    <div class="layanan-grid">

        @forelse ($jenisKoperasi as $jenis)

            @php
                $slug = str_replace(
                    'akta-notaris-badan-hukum-koperasi-',
                    '',
                    $jenis->slug
                );
            @endphp

            <a
                href="{{ route(
                    'layanan.akta-notaris.badan-hukum.koperasi.jenis',
                    ['jenis' => $slug]
                ) }}"
                class="layanan-card"
            >

                <div class="layanan-icon">
                    🤝
                </div>

                <h3>{{ $jenis->nama }}</h3>

            </a>

        @empty

            <p>Belum ada jenis Koperasi.</p>

        @endforelse

    </div>

</div>

@endsection
