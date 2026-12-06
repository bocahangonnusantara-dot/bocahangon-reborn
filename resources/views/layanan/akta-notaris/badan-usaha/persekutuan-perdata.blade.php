
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page persekutuan-perdata-page">

    <div class="layanan-header">

        <a href="{{ route('layanan.akta-notaris.badan-usaha') }}">
            ← Kembali ke Badan Usaha
        </a>

        <h1>Persekutuan Perdata</h1>

        <p>
            Daftar layanan akta Notaris untuk
            Persekutuan Perdata.
        </p>

    </div>

    <div class="layanan-grid">

        @forelse ($layanan as $item)

            <a href="{{ route('layanan.master-akta-m1', $item->id) }}" class="layanan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $item->nama }}</h3>

                @if (!empty($item->deskripsi))
                    <p>{{ $item->deskripsi }}</p>
                @endif

            </a>

        @empty

            <p>
                Belum ada layanan untuk
                Persekutuan Perdata.
            </p>

        @endforelse

    </div>

</div>

@endsection
