
@extends('layouts.app')

@section('title', 'Surat Kuasa Perizinan')
@section('page-title', 'Surat Kuasa Perizinan')

@section('content')
<div class="page-header">
    <h1>Surat Kuasa Perizinan</h1>
    <p>Pilih jenis layanan perizinan yang akan diproses.</p>
</div>

<div class="bpn-service-grid">

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/pkkpr') }}" class="bpn-service-item">
        PKKPR
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/andalalin') }}" class="bpn-service-item">
        Andalalin
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/penerangan-jalan-umum') }}" class="bpn-service-item">
        Penerangan Jalan Umum (PJU)
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/damija') }}" class="bpn-service-item">
        Damija
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/site-plan') }}" class="bpn-service-item">
        Site Plan
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/zondir') }}" class="bpn-service-item">
        Zondir
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/rekom-jembatan') }}" class="bpn-service-item">
        Rekom Jembatan
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/ijin-jembatan') }}" class="bpn-service-item">
        Ijin Jembatan
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/pengesahan-dokumen-rencana-teknis') }}" class="bpn-service-item">
        Pengesahan Dokumen Rencana Teknis (PDRT)
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/amdal-ukl-upl') }}" class="bpn-service-item">
        Amdal/UKL-UPL
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/pbg') }}" class="bpn-service-item">
        PBG
    </a>

    <a href="{{ url('/surat-surat/surat-kuasa/perizinan/pertelaan') }}" class="bpn-service-item">
        Pertelaan
    </a>

</div>
@endsection
