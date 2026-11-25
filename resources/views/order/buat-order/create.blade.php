@extends('layouts.app')

@php
    $modeEdit = isset($order);
@endphp

@section('page-title', $modeEdit ? 'Edit Order Pekerjaan' : 'Buat Order Pekerjaan')

@section('content')

<div class="estimasi-page estimasi-form-page">

    {{-- =========================================
         HEADER FORMULIR BUAT ORDER
    ========================================= --}}

    <div class="layanan-header estimasi-header">

        <div class="estimasi-header-info">

           <h1>
    {{ $modeEdit ? 'Edit Order Pekerjaan' : 'Buat Order Pekerjaan' }}
</h1>

<p>
    @if ($modeEdit)
        Perbarui data order pekerjaan yang telah dibuat.
    @else
        Buat order pekerjaan layanan Notaris,
        PPAT, dan Instansi.
    @endif
</p>

        </div>

        <a href="{{ route('order.buat-order') }}"
           class="estimasi-btn-kembali">

            Kembali ke Buat Order

        </a>

    </div>


    {{-- =========================================
         TOOLBAR FORMULIR
    ========================================= --}}

    <div class="estimasi-form-toolbar">

    <button type="button" id="orderBukaSemua">
        Buka Semua
    </button>

    <button type="button" id="orderTutupSemua">
        Tutup Semua
    </button>

</div>


    {{-- =========================================
         FORMULIR BUAT ORDER
    ========================================= --}}

    <form
    id="formBuatOrder"
    data-mode="{{ $modeEdit ? 'edit' : 'create' }}"
    data-order-id="{{ $order->id ?? '' }}"
    data-store-url="{{ route('order.buat-order.store') }}"
    data-update-url="{{ $modeEdit ? route('order.buat-order.update', $order->id) : '' }}"
    data-index-url="{{ route('order.buat-order') }}"
>

        @csrf

<input
    type="hidden"
    name="estimasi_biaya_id"
    id="estimasi_biaya_id"
    value="{{ $modeEdit ? ($order->estimasi_biaya_id ?? '') : ($estimasiAsal->id ?? '') }}"
>

{{-- =========================================
     DATA ESTIMASI ASAL
========================================= --}}

@if ($estimasiAsal && $dataEstimasiAsal)

    <script
        type="application/json"
        id="orderDataEstimasiAsal"
    >
        @json($dataEstimasiAsal)
    </script>

@endif

{{-- =========================================
     DATA EDIT ORDER
========================================= --}}

@if ($modeEdit)

    <script
        type="application/json"
        id="orderDataEdit"
    >
        @json($dataOrderEdit)
    </script>

@endif
        {{-- =========================================
             BAGIAN 1 - INFORMASI ORDER
        ========================================= --}}

        <details class="estimasi-form-section" open>

            <summary>1. Informasi Order</summary>

            <div class="estimasi-form-content">

                <div class="estimasi-form-grid">


                    {{-- NOMOR ORDER --}}

                    <div class="estimasi-form-group">

                        <label for="nomor_order">
                            No. Order
                        </label>

                       <input
    type="text"
    id="nomor_order"
    name="nomor_order"
    value="{{ $order->nomor_order ?? '' }}"
    placeholder="Nomor order otomatis"
    readonly
>

                    </div>


                    {{-- TANGGAL ORDER --}}

                    <div class="estimasi-form-group">

                        <label for="tanggal_order">
                            Tanggal Order
                        </label>

                        <input
                            type="date"
                            id="tanggal_order"
                            name="tanggal_order"
                            value="{{ old('tanggal_order', $order->tanggal_order ?? now()->format('Y-m-d')) }}"
                            required
                        >

                    </div>


                    {{-- DIBUAT OLEH --}}

                    <div class="estimasi-form-group">

                        <label for="dibuat_oleh">
                            Dibuat Oleh
                        </label>

                        <input
                            type="text"
                            id="dibuat_oleh"
                            name="dibuat_oleh"
                           value="{{ old('dibuat_oleh', $order->dibuat_oleh ?? auth()->user()?->name ?? 'Administrator') }}"
                        >

                    </div>


                    {{-- SUMBER ORDER --}}

                    <div class="estimasi-form-group">

                        <label for="sumber_order">
                            Sumber Order
                        </label>

                        <input
                            type="text"
                            id="sumber_order"
                            value="{{ isset($estimasiAsal) ? 'Estimasi Biaya' : 'Order Langsung' }}"
                            readonly
                        >

                    </div>


                    {{-- NOMOR ESTIMASI ASAL --}}

                    @if (isset($estimasiAsal))

                        <div class="estimasi-form-group">

                            <label for="nomor_estimasi_asal">
                                No. Estimasi Asal
                            </label>

                            <input
                                type="text"
                                id="nomor_estimasi_asal"
                                value="{{ $estimasiAsal->nomor_estimasi }}"
                                readonly
                            >

                        </div>

                    @endif


                </div>

            </div>

        </details>
                {{-- =========================================
             BAGIAN 2 - IDENTITAS KLIEN
        ========================================= --}}

        <details class="estimasi-form-section">

            <summary>2. Identitas Klien</summary>

            <div class="estimasi-form-content">

                <div class="estimasi-klien-form">

                    {{-- SUMBER DATA KLIEN --}}

                    <div class="estimasi-form-group">

                        <label>Sumber Data Klien</label>

                        <div class="estimasi-klien-radio">

                            <label>
                                <input
                                    type="radio"
                                    name="sumber_klien"
                                    value="terdaftar"
                                    checked
                                >
                                Klien Terdaftar
                            </label>

                            <label>
                                <input
                                    type="radio"
                                    name="sumber_klien"
                                    value="manual"
                                >
                                Input Manual (Calon Klien)
                            </label>

                        </div>

                    </div>


                    {{-- JENIS KLIEN --}}

                    <div class="estimasi-form-group">

                        <label for="jenis_klien">
                            Jenis Klien
                        </label>

                        <select
                            id="jenis_klien"
                            name="jenis_klien"
                        >
                            <option value="perorangan">
                                Perorangan
                            </option>

                            <option value="badan_hukum">
                                Badan Hukum
                            </option>
                        </select>

                    </div>


                    {{-- KLIEN TERDAFTAR --}}

                    <div id="estimasiKlienTerdaftar">

                        <div class="estimasi-form-group">

                            <label for="klien_id">
                                Pilih Klien
                            </label>

                            <select
                                id="klien_id"
                                name="klien_id"
                                data-url="{{ route('referensi.klien') }}"
                            >
                                <option value="">
                                    -- Pilih Klien --
                                </option>
                            </select>

                            <small>
                                Data klien diambil dari database
                                Input Data → Klien.
                            </small>

                        </div>


                        {{-- IDENTITAS KLIEN TERDAFTAR --}}

                        <div class="estimasi-form-grid">

                            <div class="estimasi-form-group">

                                <label for="order_nama_klien">
                                    Nama Klien
                                </label>

                                <input
                                    type="text"
                                    id="order_nama_klien"
                                    readonly
                                >

                            </div>

                            <div class="estimasi-form-group">

                                <label for="order_kontak_klien">
                                    Nomor Kontak
                                </label>

                                <input
                                    type="text"
                                    id="order_kontak_klien"
                                    readonly
                                >

                            </div>

                            <div class="estimasi-form-group">

                                <label for="order_email_klien">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="order_email_klien"
                                    readonly
                                >

                            </div>

                        </div>

                        <div class="estimasi-form-group">

                            <label for="order_alamat_klien">
                                Alamat
                            </label>

                            <textarea
                                id="order_alamat_klien"
                                rows="3"
                                readonly
                            ></textarea>

                        </div>

                    </div>


                    {{-- INPUT MANUAL KLIEN --}}

                    <div id="estimasiKlienManual" hidden>

                        <div class="estimasi-form-grid">

                            <div class="estimasi-form-group">

                                <label
                                    for="nama_klien_manual"
                                    id="labelNamaKlien"
                                >
                                    Nama Calon Klien
                                </label>

                                <input
                                    type="text"
                                    id="nama_klien_manual"
                                    name="nama_klien_manual"
                                    placeholder="Masukkan nama"
                                >

                            </div>

                            <div class="estimasi-form-group">

                                <label for="kontak_klien_manual">
                                    Nomor Kontak
                                </label>

                                <input
                                    type="tel"
                                    id="kontak_klien_manual"
                                    name="kontak_klien_manual"
                                    placeholder="WhatsApp / Telepon"
                                >

                            </div>

                            <div class="estimasi-form-group">

                                <label for="email_klien_manual">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email_klien_manual"
                                    name="email_klien_manual"
                                    placeholder="Opsional"
                                >

                            </div>

                        </div>

                        <div class="estimasi-form-group">

                            <label for="alamat_klien_manual">
                                Alamat
                            </label>

                            <textarea
                                id="alamat_klien_manual"
                                name="alamat_klien_manual"
                                rows="3"
                                placeholder="Opsional"
                            ></textarea>

                        </div>

                    </div>

                </div>

            </div>

        </details>
                {{-- =========================================
             BAGIAN 3 - PEMILIHAN LAYANAN
        ========================================= --}}

        <details class="estimasi-form-section">

            <summary>3. Pemilihan Layanan</summary>

            <div class="estimasi-form-content">

                <div class="estimasi-pemilihan-layanan">

                    {{-- LAYANAN UTAMA --}}

                    <div class="estimasi-form-group">

                        <label for="estimasi_layanan_utama">
                            Layanan Utama
                        </label>

                        <select id="estimasi_layanan_utama">

                            <option value="">
                                -- Pilih Layanan Utama --
                            </option>

                            @foreach ($kategoriLayanan->whereNull('parent_id') as $kategori)

                                <option value="{{ $kategori->id }}">
                                    {{ $kategori->nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- KATEGORI DINAMIS --}}

                    <div id="estimasiKategoriDinamis"></div>


                    {{-- JENIS LAYANAN --}}

                    <div class="estimasi-form-group">

                        <label for="estimasi_jenis_layanan">
                            Jenis Layanan
                        </label>

                        <select
                            id="estimasi_jenis_layanan"
                            disabled
                        >

                            <option value="">
                                -- Pilih Layanan Utama Terlebih Dahulu --
                            </option>

                        </select>

                    </div>


                    {{-- TOMBOL TAMBAH LAYANAN --}}

                    <div class="estimasi-layanan-actions">

                        <button
                            type="button"
                            id="estimasiTambahLayanan"
                            disabled
                        >
                            + Tambah Layanan
                        </button>

                    </div>

                </div>


                {{-- DATA MASTER KATEGORI LAYANAN --}}

                <script
                    type="application/json"
                    id="estimasiDataKategori"
                >
                    @json($kategoriLayanan)
                </script>


                {{-- DATA MASTER LAYANAN --}}

                <script
                    type="application/json"
                    id="estimasiDataLayanan"
                >
                    @json($daftarLayanan)
                </script>


                {{-- TABEL LAYANAN TERPILIH --}}

                <div class="estimasi-layanan-terpilih">

                    <h3>Daftar Layanan Terpilih</h3>

                    <div class="estimasi-table-wrapper">

                        <table class="estimasi-table">

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Layanan Utama</th>
                                    <th>Uraian Layanan</th>
                                    <th>Aksi</th>
                                </tr>

                            </thead>

                            <tbody id="estimasiDaftarLayanan">

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center"
                                    >
                                        Belum ada layanan dipilih.
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </details>
{{-- 4. DATA OBJEK --}}
<details class="estimasi-form-section">

    <summary>4. Data Objek</summary>

    <div class="estimasi-form-content">

        <div class="estimasi-objek-header">
            <div>
                <h3>Data Objek Tanah dan Bangunan</h3>
                <p>
                    Masukkan data objek sesuai pekerjaan
                    yang akan dilaksanakan.
                </p>
            </div>

            <button type="button"
                    id="estimasiTambahObjek"
                    class="estimasi-btn-tambah-objek">
                + Tambah Objek
            </button>
        </div>

        <div id="estimasiFormObjek" hidden>

            <div class="estimasi-objek-form-title">
                <h4>Formulir Data Objek</h4>
            </div>

            <div class="estimasi-objek-grid">

                <div class="estimasi-form-group">
                    <label for="objek_alas_hak">
                        Alas Hak / Jenis Sertipikat
                    </label>
                    <select id="objek_alas_hak">
                        <option value="">-- Pilih --</option>
                        <option value="SHM">SHM</option>
                        <option value="SHGB">SHGB</option>
                        <option value="SHGU">SHGU</option>
                        <option value="SHPL">Hak Pengelolaan</option>
                        <option value="SHMSRS">SHMSRS</option>
                        <option value="Girik">Girik</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="estimasi-form-group">
                    <label for="objek_nomor">
                        Nomor Alas Hak / Sertipikat
                    </label>
                    <input type="text"
                           id="objek_nomor"
                           placeholder="Masukkan nomor">
                </div>

                <div class="estimasi-form-group">
                    <label for="objek_nama_pemegang">
                        Nama Pemegang Hak
                    </label>
                    <input type="text"
                           id="objek_nama_pemegang"
                           placeholder="Nama pemegang hak">
                </div>

                <div class="estimasi-form-group">
                    <label for="objek_luas_tanah">
                        Luas Tanah (m²)
                    </label>
                    <input type="number"
                           id="objek_luas_tanah"
                           min="0"
                           step="any"
                           placeholder="0">
                </div>

                <div class="estimasi-form-group">
                    <label for="objek_luas_bangunan">
                        Luas Bangunan (m²)
                    </label>
                    <input type="number"
                           id="objek_luas_bangunan"
                           min="0"
                           step="any"
                           placeholder="0">
                </div>

                <div class="estimasi-form-group">
                    <label for="objek_njop">
                        Nilai NJOP (Rp)
                    </label>
                    <input type="text"
                           id="objek_njop"
                           inputmode="numeric"
                           placeholder="0">
                </div>

                <div class="estimasi-form-group">
                    <label for="objek_nilai_transaksi">
                        Nilai Transaksi (Rp)
                    </label>
                    <input type="text"
                           id="objek_nilai_transaksi"
                           inputmode="numeric"
                           placeholder="0">
                </div>

                
<!-- PROVINSI -->
<div class="estimasi-form-group">
    <label for="objek_provinsi">
        Provinsi
    </label>

    <select id="objek_provinsi">
        <option value="">
            -- Pilih Provinsi --
        </option>
    </select>
</div>

<!-- KABUPATEN / KOTA -->
<div class="estimasi-form-group">
    <label for="objek_kabupaten">
        Kabupaten / Kota
    </label>

    <select id="objek_kabupaten" disabled>
        <option value="">
            -- Pilih Kabupaten / Kota --
        </option>
    </select>
</div>

<!-- KECAMATAN -->
<div class="estimasi-form-group">
    <label for="objek_kecamatan">
        Kecamatan
    </label>

    <select id="objek_kecamatan" disabled>
        <option value="">
            -- Pilih Kecamatan --
        </option>
    </select>
</div>

<!-- DESA / KELURAHAN -->
<div class="estimasi-form-group">
    <label for="objek_kelurahan">
        Desa / Kelurahan
    </label>

    <select id="objek_kelurahan" disabled>
        <option value="">
            -- Pilih Desa / Kelurahan --
        </option>
    </select>
</div>

<!-- ALAMAT LENGKAP -->
<div class="estimasi-form-group">
    <label for="objek_lokasi">
        Alamat Lengkap Objek
    </label>

    <input type="text"
           id="objek_lokasi"
           placeholder="Jalan, nomor, RT/RW, blok, dan lainnya">
</div>


            </div>

            <div class="estimasi-objek-actions">

                <button type="button"
                        id="estimasiBatalObjek"
                        class="estimasi-btn-batal-objek">
                    Batal
                </button>

                <button type="button"
                        id="estimasiSimpanObjek"
                        class="estimasi-btn-simpan-objek">
                    Tambah ke Daftar
                </button>

            </div>

        </div>

        <div class="estimasi-objek-daftar">

            <h3>Daftar Objek</h3>

            <div class="estimasi-table-wrapper">
                <table class="estimasi-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Alas Hak / Sertipikat</th>
                            <th>Pemegang Hak</th>
                            <th>Luas Tanah</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="estimasiDaftarObjek">
                        <tr>
                            <td colspan="6"
                                class="text-center">
                                Belum ada objek ditambahkan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</details>
{{-- 5. RINCIAN BIAYA DAN PAJAK --}}
<details class="estimasi-form-section">

    <summary>5. Rincian Biaya dan Pajak</summary>

    <div class="estimasi-form-content">

        <div class="estimasi-rincian-header">
            <h3>Rincian Biaya Layanan</h3>
            <p>
                Daftar layanan diambil dari
                Pemilihan Layanan pada Poin 3.
            </p>
        </div>

        <div class="estimasi-table-wrapper">

            <table class="estimasi-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Uraian Pekerjaan</th>
                        <th>Dasar Perhitungan</th>
                        <th>Biaya (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="estimasiDaftarRincian">
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada layanan dipilih.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        
{{-- PERHITUNGAN PAJAK --}}
<div class="estimasi-rincian-pajak">

    <h3>Perhitungan Pajak</h3>

    <p>
        Perhitungan PPh dan BPHTB berdasarkan
        jenis layanan serta Data Objek pada Poin 4.
    </p>

    <div id="estimasiPajakPanel" hidden>

        {{-- PILIH OBJEK --}}
        <div class="estimasi-objek-grid">

            <div class="estimasi-form-group">
                <label for="estimasiPajakObjek">
                    Pilih Objek Tanah / Bangunan
                </label>

                <select id="estimasiPajakObjek">
                    <option value="">
                        -- Pilih Objek --
                    </option>
                </select>
            </div>

        </div>

        {{-- DATA PERHITUNGAN --}}
        <div id="estimasiPajakPerhitungan" hidden>

            <h4>Dasar Perhitungan Pajak</h4>

            <div class="estimasi-objek-grid">

                <div class="estimasi-form-group">
                    <label for="estimasiPajakNJOP">
                        Nilai NJOP (Rp)
                    </label>

                    <input
                        type="text"
                        id="estimasiPajakNJOP"
                        readonly
                    >
                </div>

                <div class="estimasi-form-group">
                    <label for="estimasiPajakTransaksi">
                        Nilai Transaksi (Rp)
                    </label>

                    <input
                        type="text"
                        id="estimasiPajakTransaksi"
                        readonly
                    >
                </div>

            </div>

            {{-- PERHITUNGAN PPH --}}
<div id="estimasiPPHForm" class="estimasi-pajak-section">

    <h4>1. Pajak Penghasilan (PPh)</h4>

    <div class="estimasi-pajak-grid estimasi-pajak-grid-3">

        <div class="estimasi-form-group">
            <label for="estimasiPPHDasar">
                Dasar Pengenaan PPh (Rp)
            </label>

            <input
                type="text"
                id="estimasiPPHDasar"
                readonly
            >
        </div>

        <div class="estimasi-form-group">
            <label for="estimasiPPHTarif">
                Tarif PPh (%)
            </label>

            <input
                type="number"
                id="estimasiPPHTarif"
                value="2.5"
                min="0"
                max="100"
                step="any"
            >
        </div>

        <div class="estimasi-form-group">
            <label>Jumlah PPh (Rp)</label>

            <div
                id="estimasiPPHJumlah"
                class="estimasi-pajak-jumlah">
                Rp 0
            </div>
        </div>

    </div>

    <div
        id="estimasiPPHHasil"
        class="estimasi-rincian-preview">
    </div>

</div>

           {{-- PERHITUNGAN BPHTB --}}
<div id="estimasiBPHTBForm" class="estimasi-pajak-section">

    <h4>
        2. Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB)
    </h4>

    <div class="estimasi-form-group estimasi-pajak-riwayat">

        <label for="estimasiBPHTBPernah">
            Apakah penerima hak sudah pernah memperoleh hak
            atas tanah/bangunan di Kabupaten/Kota yang sama
            pada tahun pajak ini?
        </label>

        <div class="estimasi-pajak-pilihan">
    <label class="estimasi-pajak-opsi">
        <input
            type="radio"
            name="bphtb_pernah"
            value="tidak"
        >
        <span>Tidak</span>
    </label>

    <label class="estimasi-pajak-opsi">
        <input
            type="radio"
            name="bphtb_pernah"
            value="ya"
        >
        <span>Ya</span>
    </label>
</div>

<input
    type="hidden"
    id="estimasiBPHTBPernah"
    value=""
>
    </div>

    <div class="estimasi-pajak-grid estimasi-pajak-grid-4">

        <div class="estimasi-form-group">
            <label for="estimasiBPHTBDasar">
                Dasar Pengenaan BPHTB (Rp)
            </label>

            <input
                type="text"
                id="estimasiBPHTBDasar"
                readonly
            >
        </div>

        <div class="estimasi-form-group">
            <label for="estimasiBPHTBNJOPTKP">
                NPOPTKP (Rp)
            </label>

            <select id="estimasiBPHTBNJOPTKP">
                <option value="">
                    -- Pilih NPOPTKP --
                </option>
            </select>
        </div>

        <div class="estimasi-form-group">
            <label for="estimasiBPHTBTarif">
                Tarif BPHTB (%)
            </label>

            <input
                type="number"
                id="estimasiBPHTBTarif"
                value="5"
                min="0"
                max="100"
                step="any"
            >
        </div>

        <div class="estimasi-form-group">
            <label>Jumlah BPHTB (Rp)</label>

            <div
                id="estimasiBPHTBJumlah"
                class="estimasi-pajak-jumlah">
                Rp 0
            </div>
        </div>

    </div>

    <div
        id="estimasiBPHTBHasil"
        class="estimasi-rincian-preview">
    </div>

</div>

            {{-- TOTAL PAJAK --}}
            <div class="estimasi-pajak-total">

                <h4>Total Perhitungan Pajak</h4>

                <div
                    id="estimasiPajakTotal"
                    class="estimasi-rincian-preview">
                </div>

            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="estimasi-objek-actions">

                <button
                    type="button"
                    id="estimasiPajakSimpan"
                    class="estimasi-btn-simpan-objek"
                    disabled>
                    Simpan Perhitungan Pajak
                </button>

            </div>

        </div>

    </div>

        <p id="estimasiPajakKosong">
        Pilih layanan yang memerlukan perhitungan
        pajak pada Poin 3.
    </p>

</div>

</div>

</details>

{{-- 6. RINGKASAN BIAYA ORDER --}}
<details class="estimasi-form-section" id="estimasiRingkasanSection">

    <summary>6. Ringkasan Biaya Order</summary>

    <div class="estimasi-form-content">

        <p class="estimasi-ringkasan-keterangan">
            Rekapitulasi biaya berdasarkan layanan,
            objek, dan perhitungan yang telah disimpan.
        </p>

        <div class="estimasi-ringkasan-tabel-wrapper">
            <table class="estimasi-ringkasan-tabel">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Uraian Pekerjaan</th>
                        <th>Jenis</th>
                        <th>Jumlah (Rp)</th>
                    </tr>
                </thead>

                <tbody id="estimasiRingkasanRincian">
                    <tr>
                        <td colspan="4">
                            Belum ada rincian biaya.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="estimasi-ringkasan-total">

            <div class="estimasi-ringkasan-baris">
                <span>Subtotal Semua Layanan</span>
                <strong id="estimasiRingkasanLayanan">
                    Rp 0
                </strong>
            </div>

            <div class="estimasi-ringkasan-baris">
                <span>Subtotal PPh</span>
                <strong id="estimasiRingkasanPPH">
                    Rp 0
                </strong>
            </div>

            <div class="estimasi-ringkasan-baris">
                <span>Subtotal BPHTB</span>
                <strong id="estimasiRingkasanBPHTB">
                    Rp 0
                </strong>
            </div>

            <div class="estimasi-ringkasan-grand-total">
                <span>Total Biaya Order</span>
                <strong id="estimasiRingkasanGrandTotal">
                    Rp 0
                </strong>
            </div>

        </div>

    </div>


</details>
{{-- 7. CATATAN ORDER --}}
<details class="estimasi-form-section">

    <summary>7. Catatan Order</summary>

    <div class="estimasi-form-content">

        <div class="estimasi-form-group">

            <label for="catatan">
                Catatan Order Pekerjaan
            </label>

            <textarea
                id="catatan"
                name="catatan"
                rows="5"
                placeholder="Masukkan catatan tambahan terkait order pekerjaan (opsional)."
            >{{ old('catatan', $order->catatan ?? '') }}</textarea>

        </div>

    </div>

</details>
{{-- =========================================
     AKSI SIMPAN ORDER
========================================= --}}

<div class="estimasi-objek-actions">

    <button
    type="submit"
    id="orderSimpanOrder"
    class="estimasi-btn-simpan-objek"
>
    {{ $modeEdit ? 'Simpan Perubahan' : 'Simpan Order' }}
</button>

</div>
    </form>

</div>

@endsection