
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page kemenkum-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>KEMENKUM RI</h1>

        <p>
            Daftar layanan administrasi hukum
            pada Kementerian Hukum Republik Indonesia.
        </p>

    </div>

    <div class="layanan-grid kemenkum-grid">

        @forelse($layananKemenkum as $layanan)

            <div class="layanan-card kemenkum-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan KEMENKUM RI.</p>

        @endforelse

    </div>

</div>

@endsection
