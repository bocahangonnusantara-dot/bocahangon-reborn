
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page layanan-lainnya-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Layanan Notaris Lainnya</h1>

        <p>
            Daftar layanan akta Notaris lainnya
            yang tersedia pada eNotarius.
        </p>

    </div>

    <div class="layanan-grid layanan-lainnya-grid">

        @forelse($daftarLayanan as $layanan)

            <div class="layanan-card layanan-lainnya-card">

                <div class="layanan-icon">
                    📑
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan yang tersedia.</p>

        @endforelse

    </div>

</div>

@endsection
