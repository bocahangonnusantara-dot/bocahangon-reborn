
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page pt-layanan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum') }}">
            ← Kembali ke Badan Hukum
        </a>

        <h1>Yayasan</h1>

        <p>
            Daftar layanan akta Notaris
            untuk badan hukum Yayasan.
        </p>

    </div>

    <div class="layanan-grid">

        @forelse($layananYayasan as $item)

            <a href="{{ route('layanan.master-akta-m1', $item->id) }}" class="layanan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $item->nama }}</h3>

            </a>

        @empty

            <p>Belum ada layanan Yayasan.</p>

        @endforelse

    </div>

</div>

@endsection
