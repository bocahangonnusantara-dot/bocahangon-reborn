@extends('layouts.app')

@section('title', 'Surat Kuasa BPN')
@section('page-title', 'Surat Kuasa BPN')

@section('content')
<div class="page-header">
    <h1>Surat Kuasa BPN</h1>
    <p>Pilih jenis layanan pertanahan yang akan diproses.</p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('surat-surat.surat-kuasa.bpn.pengecekan-sertipikat') }}" class="bpn-service-item">Pengecekan Sertipikat</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.peralihan-hak') }}" class="bpn-service-item">Peralihan Hak</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.peralihan-hak-waris') }}" class="bpn-service-item">Peralihan Hak – Waris</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.peralihan-hak-lelang') }}" class="bpn-service-item">Peralihan Hak – Lelang</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.roya') }}" class="bpn-service-item">Roya</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.cessie') }}" class="bpn-service-item">Cessie</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.ganti-nama-pemegang-hak-tanggungan') }}" class="bpn-service-item">Ganti Nama Pemegang Hak Tanggungan</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.ganti-blanko-sertipikat-hilang') }}" class="bpn-service-item">Ganti Blanko Sertipikat Hilang</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.ganti-blanko-sertipikat-rusak') }}" class="bpn-service-item">Ganti Blanko Sertipikat Rusak</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.ganti-blanko-lama-analog-sertipikat-elektronik') }}" class="bpn-service-item">Ganti Blanko Lama Analog ke Sertipikat Elektronik</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pencatatan-perpanjangan-hak-bersama-hak-milik-satuan-rumah-susun') }}" class="bpn-service-item">Pencatatan Perpanjangan Hak Bersama pada Hak Milik Satuan Rumah Susun</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.surat-keterangan-pendaftaran-tanah') }}" class="bpn-service-item">Surat Keterangan Pendaftaran Tanah</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.izin-peralihan-hak') }}" class="bpn-service-item">Izin Peralihan Hak (IPH)</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pemecahan-sertipikat') }}" class="bpn-service-item">Pemecahan Sertipikat</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pemisahan-sertipikat') }}" class="bpn-service-item">Pemisahan Sertipikat</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.penggabungan-sertipikat') }}" class="bpn-service-item">Penggabungan Sertipikat</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pengukuran') }}" class="bpn-service-item">Pengukuran</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.ganti-nama-ganti-tanggal-lahir') }}" class="bpn-service-item">Ganti Nama atau Ganti Tanggal Lahir</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pemekaran-wilayah') }}" class="bpn-service-item">Pemekaran Wilayah</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.penghapusan-catatan-bphtb-terhutang') }}" class="bpn-service-item">Penghapusan Catatan BPHTB Terhutang</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.penghapusan-hak') }}" class="bpn-service-item">Penghapusan Hak</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.perubahan-hak-rumah-tinggal') }}" class="bpn-service-item">Perubahan Hak Rumah Tinggal</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.perubahan-hak-rumah-toko') }}" class="bpn-service-item">Perubahan Hak Rumah Toko</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.penurunan-hak-shm-ke-shgb') }}" class="bpn-service-item">Penurunan Hak Dari SHM ke SHGB</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.ganti-blanko') }}" class="bpn-service-item">Ganti Blanko</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pengukuran-penataan-batas') }}" class="bpn-service-item">Pengukuran Penataan Batas</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.blokir-sertipikat') }}" class="bpn-service-item">Blokir Sertipikat</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.cabut-blokir') }}" class="bpn-service-item">Cabut Blokir</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pencatatan-sita-pengangkatan-sita') }}" class="bpn-service-item">Pencatatan Sita dan Pengangkatan Sita</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pengakuan-hak') }}" class="bpn-service-item">Pengakuan Hak</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pengukuran-pemetaan-kadastral') }}" class="bpn-service-item">Pengukuran dan Pemetaan Kadastral</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.sertipikat-pengganti') }}" class="bpn-service-item">Sertipikat Pengganti</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.permohonan-sk') }}" class="bpn-service-item">Permohonan SK</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pendaftaran-sk') }}" class="bpn-service-item">Pendaftaran SK</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.pertimbangan-teknis-pertanahan') }}" class="bpn-service-item">Pertimbangan Teknis Pertanahan</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.peta-analisis') }}" class="bpn-service-item">Peta Analisis</a>
    <a href="{{ route('surat-surat.surat-kuasa.bpn.wakaf') }}" class="bpn-service-item">Wakaf</a>

</div>
@endsection