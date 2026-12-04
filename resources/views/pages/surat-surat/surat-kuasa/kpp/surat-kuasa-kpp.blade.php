@extends('layouts.app')

@section('title', 'Surat Kuasa KPP')
@section('page-title', 'Surat Kuasa KPP')

@section('content')
<div class="page-header">
    <h1>Surat Kuasa Kantor Pelayanan Pajak (KPP)</h1>
    <p>Pilih jenis layanan perpajakan yang akan diproses.</p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('surat-surat.surat-kuasa.kpp.validasi-pph') }}"
       class="bpn-service-item">
        Validasi PPh
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.kpp.pembuatan-npwp') }}"
       class="bpn-service-item">
        Pembuatan NPWP
    </a>

    <a href="{{ route('surat-surat.surat-kuasa.kpp.penutupan-npwp') }}"
       class="bpn-service-item">
        Penutupan NPWP
    </a>

</div>
@endsection