
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page desa-kelurahan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>Desa/Kelurahan</h1>

        <p>
            Daftar layanan administrasi Desa/Kelurahan
            yang tersedia pada sistem eNotarius.
        </p>

    </div>

    <div class="layanan-grid desa-kelurahan-grid">

        @forelse($layananDesa as $layanan)

            <div class="layanan-card desa-kelurahan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan Desa/Kelurahan.</p>

        @endforelse

    </div>

</div>

@endsection
