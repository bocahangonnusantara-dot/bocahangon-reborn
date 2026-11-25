
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page perijinan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>Perijinan</h1>

        <p>
            Daftar layanan perijinan yang tersedia
            pada sistem eNotarius.
        </p>

    </div>

    <div class="layanan-grid perijinan-grid">

        @forelse($layananPerijinan as $layanan)

            <div class="layanan-card perijinan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan Perijinan.</p>

        @endforelse

    </div>

</div>

@endsection
