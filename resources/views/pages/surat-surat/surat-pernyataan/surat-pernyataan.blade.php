@extends('layouts.app')

@section('title', 'Surat Pernyataan')
@section('page-title', 'Surat Pernyataan')

@section('content')
<div class="page-header">
    <h1>Surat Pernyataan</h1>
    <p>Pilih jenis Surat Pernyataan yang akan dibuat.</p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('surat-surat.surat-pernyataan.domisili-usaha') }}" class="bpn-service-item">
        Surat Pernyataan Domisili Usaha
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.setor-modal') }}" class="bpn-service-item">
        Surat Pernyataan Setor Modal
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.pemilik-manfaat') }}" class="bpn-service-item">
        Surat Pernyataan Pemilik Manfaat
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.menjual') }}" class="bpn-service-item">
        Surat Pernyataan Menjual
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.membeli') }}" class="bpn-service-item">
        Surat Pernyataan Membeli
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.kekurangan-luas') }}" class="bpn-service-item">
        Surat Pernyataan Kekurangan Luas
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.kelebihan-luas') }}" class="bpn-service-item">
        Surat Pernyataan Kelebihan Luas
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.kekurangan-bayar-bphtb') }}" class="bpn-service-item">
        Surat Pernyataan Kekurangan Bayar BPHTB
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.belum-menikah') }}" class="bpn-service-item">
        Surat Pernyataan Belum Menikah
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.bukan-harta-bersama') }}" class="bpn-service-item">
        Surat Pernyataan Bukan Harta Bersama
    </a>

    <a href="{{ route('surat-surat.surat-pernyataan.harta-pribadi') }}" class="bpn-service-item">
        Surat Pernyataan Harta Pribadi
    </a>

</div>
@endsection