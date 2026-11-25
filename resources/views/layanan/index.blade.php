
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page">

    <div class="layanan-header">

        <a href="{{ url('/') }}">
            ← Kembali ke Beranda
        </a>

        <h1>Master Layanan</h1>

        <p>
            Pilih kategori layanan Notaris,
            PPAT, atau Instansi.
        </p>

    </div>

    <div class="layanan-grid">

        {{-- 1. AKTA NOTARIS --}}
        <a href="{{ url('/layanan/akta-notaris') }}"
           class="layanan-card">

            <div class="layanan-icon">📑</div>

            <h3>Akta Notaris</h3>

            <p>
                Daftar akta dan layanan
                kenotariatan.
            </p>

        </a>

        {{-- 2. AKTA PPAT --}}
        <a href="{{ url('/layanan/akta-ppat') }}"
           class="layanan-card">

            <div class="layanan-icon">🏡</div>

            <h3>Akta PPAT</h3>

            <p>
                Daftar akta Pejabat
                Pembuat Akta Tanah.
            </p>

        </a>

        {{-- 3. INSTANSI --}}
        <a href="{{ url('/layanan/instansi') }}"
           class="layanan-card">

            <div class="layanan-icon">🏛️</div>

            <h3>Instansi</h3>

            <p>
                Layanan pengurusan pada
                instansi terkait.
            </p>

        </a>

    </div>

</div>

@endsection
