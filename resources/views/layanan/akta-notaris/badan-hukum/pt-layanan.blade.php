
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')
<div class="layanan-page pt-layanan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum/pt') }}">
            ← Kembali ke Perseroan Terbatas
        </a>

        <h1>{{ $jenisPt }}</h1>

        <p>
            Daftar layanan akta Notaris
            untuk {{ $jenisPt }}.
        </p>

    </div>

    <div class="layanan-grid">

        @forelse($layananPt as $item)

            <a href="{{ route('layanan.master-akta-m1', $item->id) }}" class="layanan-card">

                <div class="layanan-icon">📄</div>

                <h3>{{ $item->nama }}</h3>

                @if($item->deskripsi)
                    <p>{{ $item->deskripsi }}</p>
                @endif

            </a>

        @empty

            <p>Belum ada layanan {{ $jenisPt }}.</p>

        @endforelse

    </div>

</div>
@endsection
