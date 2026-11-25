
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page pt-layanan-page">

    <div class="layanan-header">

        <a href="{{ route('layanan.akta-notaris.badan-hukum.koperasi') }}">
            ← Kembali ke Koperasi
        </a>

        <h1>{{ $namaKoperasi }}</h1>

        <p>
            Daftar layanan akta Notaris untuk
            {{ $namaKoperasi }}.
        </p>

    </div>

    <div class="layanan-grid">

        @forelse ($layanan as $item)

            <a href="{{ url('/layanan/akta-notaris/badan-hukum/koperasi/' . $jenisKoperasi . '/' . $item->slug) }}"
               class="layanan-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $item->nama }}</h3>

                @if (!empty($item->deskripsi))
                    <p>{{ $item->deskripsi }}</p>
                @endif

            </a>

        @empty

            <p>Belum ada layanan untuk jenis Koperasi ini.</p>

        @endforelse

    </div>

</div>

@endsection
