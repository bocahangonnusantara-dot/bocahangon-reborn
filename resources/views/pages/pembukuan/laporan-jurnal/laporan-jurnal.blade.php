@extends('layouts.app')

@section('title', 'Laporan Jurnal')
@section('page-title', 'Laporan Jurnal')

@section('content')

<div class="page-header">
    <h1>Laporan Jurnal</h1>
    <p>
        Penyajian laporan dan informasi keuangan kantor Notaris & PPAT.
        Silakan pilih jenis laporan yang ingin dilihat.
    </p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('pembukuan.laporan.buku-besar') }}" class="bpn-service-item">
        <span>Buku Besar</span>
    </a>

    <a href="{{ route('pembukuan.laporan.neraca-saldo') }}" class="bpn-service-item">
        <span>Neraca Saldo</span>
    </a>

    <a href="{{ route('pembukuan.laporan.neraca') }}" class="bpn-service-item">
        <span>Neraca</span>
    </a>

    <a href="{{ route('pembukuan.laporan.rugi-laba') }}" class="bpn-service-item">
        <span>Laporan Rugi Laba</span>
    </a>

    <a href="{{ route('pembukuan.laporan.informasi-saldo') }}" class="bpn-service-item">
        <span>Informasi Saldo</span>
    </a>

    <a href="{{ route('pembukuan.laporan.bulanan') }}" class="bpn-service-item">
        <span>Laporan Bulanan</span>
    </a>

    <a href="{{ route('pembukuan.laporan.tahunan') }}" class="bpn-service-item">
        <span>Laporan Tahunan</span>
    </a>

</div>

@endsection