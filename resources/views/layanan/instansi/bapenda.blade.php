
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page bapenda-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>BAPENDA</h1>

        <p>
            Daftar layanan administrasi pajak daerah
            pada Badan Pendapatan Daerah.
        </p>

    </div>

    <div class="layanan-grid bapenda-grid">

        @forelse($layananBapenda as $layanan)

            <div class="layanan-card bapenda-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan BAPENDA.</p>

        @endforelse

    </div>

</div>

@endsection
