
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page akta-perjanjian-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Akta Perjanjian</h1>

        <p>
            Daftar jenis Akta Perjanjian
            yang tersedia pada eNotarius.
        </p>

    </div>

    <div class="layanan-grid akta-perjanjian-grid">

        @forelse ($aktaPerjanjian as $akta)

            <a href="{{ route('layanan.master-akta-m1', $akta->id) }}" class="layanan-card akta-perjanjian-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $akta->nama }}</h3>

            </a>

        @empty

            <p>Belum ada layanan Akta Perjanjian.</p>

        @endforelse

    </div>

</div>

@endsection
