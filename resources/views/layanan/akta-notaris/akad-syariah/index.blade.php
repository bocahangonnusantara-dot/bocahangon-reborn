
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page akad-syariah-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Akad Syariah</h1>

        <p>
            Daftar jenis Akad Syariah
            yang tersedia pada eNotarius.
        </p>

    </div>

    <div class="layanan-grid akad-syariah-grid">

        @forelse ($layanan as $akad)

            <a href="{{ route('layanan.master-akta-m1', $akad->id) }}" class="layanan-card akad-syariah-card">

                <div class="layanan-icon">
                    🤝
                </div>

                <h3>{{ $akad->nama }}</h3>

            </a>

        @empty

            <p>Belum ada layanan Akad Syariah.</p>

        @endforelse

    </div>

</div>

@endsection
