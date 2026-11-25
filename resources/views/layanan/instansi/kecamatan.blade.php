
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page kecamatan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>Kecamatan</h1>

        <p>
            Daftar layanan administrasi Kecamatan
            yang tersedia pada sistem eNotarius.
        </p>

    </div>

    <div class="layanan-grid kecamatan-grid">

        @forelse($layananKecamatan as $layanan)

            <div class="layanan-card kecamatan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan Kecamatan.</p>

        @endforelse

    </div>

</div>

@endsection
