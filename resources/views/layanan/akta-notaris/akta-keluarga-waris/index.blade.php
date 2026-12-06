
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page keluarga-waris-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Akta Keluarga dan Waris</h1>

        <p>
            Daftar jenis Akta Keluarga dan Waris
            yang tersedia pada eNotarius.
        </p>

    </div>

    <div class="layanan-grid keluarga-waris-grid">

        @forelse($aktaKeluargaWaris as $akta)

            <a href="{{ route('layanan.master-akta-m1', $akta->id) }}" class="layanan-card keluarga-waris-card">

                <div class="layanan-icon">
                    👨‍👩‍👧‍👦
                </div>

                <h3>{{ $akta->nama }}</h3>

            </a>

        @empty

            <p>
                Belum ada layanan Akta Keluarga dan Waris.
            </p>

        @endforelse

    </div>

</div>

@endsection
