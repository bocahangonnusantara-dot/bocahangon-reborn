
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page cv-page">

    <div class="layanan-header">

        <a href="{{ route('layanan.akta-notaris.badan-usaha') }}">
            ← Kembali ke Badan Usaha
        </a>

        <h1>Persekutuan Komanditer (CV)</h1>

        <p>
            Daftar layanan akta Notaris untuk
            Persekutuan Komanditer (CV).
        </p>

    </div>

    <div class="layanan-grid cv-grid">

        @forelse ($layanan as $item)

            <a href="{{ route('layanan.master-akta-m1', $item->id) }}" class="layanan-card cv-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $item->nama }}</h3>

                @if (!empty($item->deskripsi))
                    <p>{{ $item->deskripsi }}</p>
                @endif

            </a>

        @empty

            <p>Belum ada layanan untuk CV.</p>

        @endforelse

    </div>

</div>

@endsection
