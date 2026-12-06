
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page akta-ppat-page">

    {{-- HEADER --}}
    <div class="layanan-header">

        <a href="{{ url('/layanan') }}">
            ← Kembali ke Master Layanan
        </a>

        <h1>Akta PPAT</h1>

        <p>
            Daftar layanan akta Pejabat Pembuat
            Akta Tanah (PPAT) yang tersedia.
        </p>

    </div>

    

    {{-- GRID LAYANAN --}}
    <div class="layanan-grid akta-ppat-grid">

        @foreach($layananPPAT as $item)

            <a href="{{ route('layanan.master-akta-m1', $item->id) }}" class="layanan-card akta-ppat-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $item->nama }}</h3>
            </a>

        @endforeach

    </div>

</div>

@endsection
