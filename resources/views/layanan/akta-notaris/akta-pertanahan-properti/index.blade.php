
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page pertanahan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Akta Pertanahan dan Properti</h1>

        <p>
            Daftar jenis Akta Pertanahan dan Properti
            yang tersedia pada eNotarius.
        </p>

    </div>

   
<div class="layanan-grid pertanahan-grid">

    @forelse($aktaPertanahan as $akta)

        <a href="{{ route('layanan.master-akta-m1', $akta->id) }}" class="layanan-card pertanahan-card">

            <div class="layanan-icon">
                🏠
            </div>

            <h3>{{ $akta->nama }}</h3>

        </a>

    @empty

        <p>Belum ada layanan Akta Pertanahan dan Properti.</p>

    @endforelse

</div>


</div>

@endsection
