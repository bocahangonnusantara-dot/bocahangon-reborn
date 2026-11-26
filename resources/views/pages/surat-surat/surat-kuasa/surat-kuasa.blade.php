@extends('layouts.app')

@section('title', 'Surat Kuasa')
@section('page-title', 'Surat Kuasa')

@section('content')
<div class="page-header">
    <h1>Surat Kuasa</h1>
    <p>Pilih instansi tujuan untuk keperluan pembuatan Surat Kuasa.</p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('surat-surat.surat-kuasa.bpn') }}"
       class="bpn-service-item">
        BPN
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.dispenda-bapenda') }}"
       class="bpn-service-item">
        DISPENDA / BAPENDA
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.kpp') }}"
       class="bpn-service-item">
        Kantor Pelayanan Pajak (KPP)
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.perizinan') }}"
       class="bpn-service-item">
        PERIZINAN
    </a>

</div>
@endsection