@extends('layouts.app')

@section('title', 'Surat Kuasa DISPENDA / BAPENDA')
@section('page-title', 'Surat Kuasa DISPENDA / BAPENDA')

@section('content')
<div class="page-header">
    <h1>Surat Kuasa DISPENDA / BAPENDA</h1>
    <p>Pilih jenis layanan perpajakan daerah yang akan diproses.</p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('surat-surat.surat-kuasa.dispenda-bapenda.validasi-bphtb') }}"
       class="bpn-service-item">
        Validasi BPHTB
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.dispenda-bapenda.penerbitan-pbb') }}"
       class="bpn-service-item">
        Penerbitan PBB
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.dispenda-bapenda.mutasi-pbb') }}"
       class="bpn-service-item">
        Mutasi PBB
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.dispenda-bapenda.pemecahan-pbb') }}"
       class="bpn-service-item">
        Pemecahan PBB
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.dispenda-bapenda.penggabungan-pbb') }}"
       class="bpn-service-item">
        Penggabungan PBB
    </a>

</div>
@endsection