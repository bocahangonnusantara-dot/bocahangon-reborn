
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page">

    {{-- HEADER --}}
    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Badan Hukum</h1>

        <p>
            Daftar jenis badan hukum dan
            layanan akta Notaris yang tersedia.
        </p>

    </div>

    {{-- GRID BADAN HUKUM --}}
    <div class="layanan-grid">

        @forelse($badanHukum as $item)

            <a href="{{ url('/layanan/akta-notaris/badan-hukum/' . \Illuminate\Support\Str::afterLast($item->slug, '-')) }}"
               class="layanan-card">

                <div class="layanan-icon">
                    🏢
                </div>

                <h3>{{ $item->nama }}</h3>

            </a>

        @empty

            <p>Belum ada layanan Badan Hukum.</p>

        @endforelse

    </div>

</div>

@endsection
