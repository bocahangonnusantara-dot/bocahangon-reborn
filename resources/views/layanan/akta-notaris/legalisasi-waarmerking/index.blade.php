
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page legalisasi-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Legalisasi dan Waarmerking</h1>

        <p>
            Daftar layanan pengesahan tanda tangan
            dan pembukuan surat di bawah tangan.
        </p>

    </div>

    <div class="layanan-grid legalisasi-grid">

        @forelse($daftarLayanan as $layanan)

            <a href="{{ route('layanan.master-akta-m1', $layanan->id) }}" class="layanan-card legalisasi-card">

                <div class="layanan-icon">
                    @if($layanan->slug === 'legalisasi')
                        ✍️
                    @elseif($layanan->slug === 'waarmerking')
                        📖
                    @endif
                </div>

                <h3>{{ $layanan->nama }}</h3>

                <p>
                    @if($layanan->slug === 'legalisasi')
                        Pengesahan tanda tangan pada surat di bawah tangan.
                    @elseif($layanan->slug === 'waarmerking')
                        Pembukuan surat di bawah tangan dalam buku daftar khusus.
                    @endif
                </p>

            </a>

        @empty

            <p>Belum ada layanan yang tersedia.</p>

        @endforelse

    </div>

</div>

@endsection
