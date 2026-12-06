
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page pt-layanan-page">

    {{-- HEADER --}}
    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum') }}">
            ← Kembali ke Badan Hukum
        </a>

        <h1>Perkumpulan</h1>

        <p>
            Daftar layanan akta Notaris
            untuk badan hukum Perkumpulan.
        </p>

    </div>

    {{-- GRID LAYANAN --}}
    <div class="layanan-grid">

        @forelse($layananPerkumpulan as $item)

            <a href="{{ route('layanan.master-akta-m1', $item->id) }}" class="layanan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $item->nama }}</h3>

            </a>

        @empty

            <p>Belum ada layanan Perkumpulan.</p>

        @endforelse

    </div>

</div>

@endsection
