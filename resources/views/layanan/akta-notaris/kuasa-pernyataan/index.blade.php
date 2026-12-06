
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page kuasa-pernyataan-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Kuasa dan Pernyataan</h1>

        <p>
            Daftar layanan akta Kuasa dan Pernyataan
            yang tersedia pada eNotarius.
        </p>

    </div>

    
<div class="layanan-grid kuasa-pernyataan-grid">

    @foreach($daftarLayanan as $layanan)

        <a href="{{ route('layanan.master-akta-m1', $layanan->id) }}" class="layanan-card kuasa-pernyataan-card">

            <div class="layanan-icon">
                📜
            </div>

            <h3>{{ $layanan->nama }}</h3>

        </a>

    @endforeach

</div>


</div>

@endsection
