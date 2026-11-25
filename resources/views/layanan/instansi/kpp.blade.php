
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page kpp-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>Kantor Pajak Pratama (KPP)</h1>

        <p>
            Daftar layanan administrasi perpajakan
            terkait PPh dan NPWP.
        </p>

    </div>

    <div class="layanan-grid kpp-grid">

        @forelse($layananKPP as $layanan)

            <div class="layanan-card kpp-card">

                <div class="layanan-icon">
                    📄
                </div>

                <h3>{{ $layanan->nama }}</h3>

            </div>

        @empty

            <p>Belum ada layanan KPP.</p>

        @endforelse

    </div>

</div>

@endsection
