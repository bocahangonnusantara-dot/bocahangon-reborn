@extends('layouts.app')

@php
    $modeEdit = $modeEdit ?? false;
    $judulInvoice = $modeEdit ? 'Edit Invoice' : 'Buat Invoice';
@endphp

@section('page-title', $judulInvoice)

@section('content')

<div class="invoice-page">

    {{-- =========================================
         HEADER BUAT INVOICE
    ========================================= --}}

    <div class="invoice-header">

        <div class="invoice-header-info">

            <h1>{{ $judulInvoice }}</h1>

            <p>
                {{ $modeEdit ? 'Ubah informasi Invoice yang telah diterbitkan.' : 'Buat tagihan berdasarkan Order Pekerjaan Notaris, PPAT, dan Instansi.' }}
            </p>

        </div>

        <a href="{{ ($modeEdit ? route('order.invoice.show', $invoice->id) : route('order.invoice', ['tab' => 'order'])) }}"
           class="invoice-btn-kembali">

            Kembali ke Invoice

        </a>

    </div>


    {{-- =========================================
         FORMULIR BUAT INVOICE
    ========================================= --}}

    <form id="formBuatInvoice"
          class="invoice-form"
          method="POST"
          data-mode-edit="{{ $modeEdit ? '1' : '0' }}"
          action="{{ $modeEdit ? route('order.invoice.update', $invoice->id) : route('order.invoice.store') }}">

        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <input
            type="hidden"
            name="order_pekerjaan_id"
            value="{{ $order->id }}"
        >


        {{-- =====================================
             BAGIAN 1 - REFERENSI ORDER PEKERJAAN
        ===================================== --}}

        <details class="invoice-form-section" open>

            <summary class="invoice-section-title">

                <span>
                    1. Referensi Order Pekerjaan
                </span>

                <span class="invoice-section-chevron">
                    &#9662;
                </span>

            </summary>


            <div class="invoice-section-content">

                <div class="invoice-form-grid">

                    {{-- NOMOR ORDER --}}

                    <div class="invoice-form-group">

                        <label for="invoiceNomorOrder">
                            Nomor Order
                        </label>

                        <input
                            id="invoiceNomorOrder"
                            type="text"
                            value="{{ $order->nomor_order }}"
                            readonly
                        >

                    </div>


                    {{-- TANGGAL ORDER --}}

                    <div class="invoice-form-group">

                        <label for="invoiceTanggalOrder">
                            Tanggal Order
                        </label>

                        <input
                            id="invoiceTanggalOrder"
                            type="text"
                            value="{{ \Carbon\Carbon::parse(
                                $order->tanggal_order
                            )->format('d-m-Y') }}"
                            readonly
                        >

                    </div>


                    {{-- NAMA KLIEN --}}

                    <div class="invoice-form-group">

                        <label for="invoiceNamaKlienOrder">
                            Nama Klien
                        </label>

                        <input
                            id="invoiceNamaKlienOrder"
                            type="text"
                            value="{{ $order->nama_klien ?? '-' }}"
                            readonly
                        >

                    </div>


                    {{-- TOTAL BIAYA ORDER --}}

                    <div class="invoice-form-group">

                        <label for="invoiceTotalBiayaOrder">
                            {{ $modeEdit ? 'Total Tagihan Tersimpan (Rp)' : 'Total Biaya Order (Rp)' }}
                        </label>

                        <input
                            id="invoiceTotalBiayaOrder"
                            type="text"
                            value="{{ number_format(
                                $order->total_biaya,
                                0,
                                ',',
                                '.'
                            ) }}"
                            readonly
                        >

                    </div>

                </div>

                <div class="invoice-form-note">

                    @if ($modeEdit)
Referensi Order tetap; identitas dan nominal menggunakan data Invoice tersimpan.
@else
Data referensi diambil secara otomatis
                    dari Order Pekerjaan yang dipilih.
@endif

                </div>

            </div>

        </details>
                {{-- =====================================
             BAGIAN 2 - INFORMASI INVOICE
        ===================================== --}}

        <details class="invoice-form-section" open>

            <summary class="invoice-section-title">

                <span>
                    2. Informasi Invoice
                </span>

                <span class="invoice-section-chevron">
                    &#9662;
                </span>

            </summary>


            <div class="invoice-section-content">

                <div class="invoice-form-grid">

                    {{-- NOMOR INVOICE --}}

                    <div class="invoice-form-group">

                        <label for="invoiceNomor">
                            Nomor Invoice
                        </label>

                        <input
                            id="invoiceNomor"
                            type="text"
                            value="{{ $modeEdit ? $invoice->nomor_invoice : 'Otomatis saat disimpan' }}"
                            readonly
                        >

                    </div>


                    {{-- TANGGAL INVOICE --}}

                    <div class="invoice-form-group">

                        <label for="invoiceTanggal">
                            Tanggal Invoice
                        </label>

                        <input
    id="invoiceTanggal"
    type="text"
    name="tanggal_invoice"
    value="{{ old(
        'tanggal_invoice',
        $modeEdit ? \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('Y-m-d') : now()->format('Y-m-d')
    ) }}"
    @if ($modeEdit)
        data-min-date="{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->startOfMonth()->format('Y-m-d') }}"
        data-max-date="{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->endOfMonth()->format('Y-m-d') }}"
    @endif
    placeholder="dd-mm-yyyy"
    autocomplete="off"
    required

                        >

                    </div>


                    {{-- DIBUAT OLEH --}}

                    <div class="invoice-form-group"
                         style="grid-column: 1 / -1;">

                        <label for="invoiceDibuatOleh">
                            Dibuat Oleh
                        </label>

                        <input
                            id="invoiceDibuatOleh"
                            type="text"
                            name="dibuat_oleh"
                            value="{{ $modeEdit ? $invoice->dibuat_oleh : (auth()->user()->name ?? '') }}"
                            readonly
                        >

                    </div>


                    {{-- KETERANGAN INVOICE --}}

                    <div class="invoice-form-group"
                         style="grid-column: 1 / -1;">

                        <label for="invoiceKeterangan">
                            Keterangan Invoice
                        </label>

                        <textarea
                            id="invoiceKeterangan"
                            name="keterangan"
                            maxlength="10000"
                            rows="4"
                            placeholder="Masukkan keterangan pekerjaan yang ditagihkan..."
                        >{{ old('keterangan', $modeEdit ? $invoice->keterangan : null) }}</textarea>

                    </div>

                </div>


                <div class="invoice-form-note">

                    @if ($modeEdit)
Nomor Invoice tetap. Tanggal hanya dapat diubah dalam bulan dan tahun yang sama.
@else
Nomor Invoice akan diterbitkan secara
                    otomatis oleh sistem setelah Invoice
                    berhasil disimpan.
@endif

                </div>

            </div>

        </details>
        {{-- =====================================
             BAGIAN 3 - IDENTITAS KLIEN
        ===================================== --}}

        <details class="invoice-form-section" open>

            <summary class="invoice-section-title">

                <span>
                    3. Identitas Klien
                </span>

                <span class="invoice-section-chevron">
                    &#9662;
                </span>

            </summary>


            <div class="invoice-section-content">

                <div class="invoice-form-grid">

                    {{-- NAMA KLIEN --}}

                    <div class="invoice-form-group">

                        <label for="invoiceNamaKlien">
                            Ditagihkan Kepada
                        </label>

                        <input
                            id="invoiceNamaKlien"
                            type="text"
                            name="nama_klien"
                            value="{{ $order->nama_klien ?? '' }}"
                            readonly
                        >

                    </div>


                    {{-- KONTAK KLIEN --}}

                    <div class="invoice-form-group">

                        <label for="invoiceKontakKlien">
                            Kontak
                        </label>

                        <input
                            id="invoiceKontakKlien"
                            type="text"
                            name="kontak_klien"
                            value="{{ $order->kontak_klien ?? '' }}"
                            readonly
                        >

                    </div>


                    {{-- EMAIL KLIEN --}}

                    <div class="invoice-form-group"
                         style="grid-column: 1 / -1;">

                        <label for="invoiceEmailKlien">
                            Email
                        </label>

                        <input
                            id="invoiceEmailKlien"
                            type="email"
                            name="email_klien"
                            value="{{ $order->email_klien ?? '' }}"
                            readonly
                        >

                    </div>


                    {{-- ALAMAT KLIEN --}}

                    <div class="invoice-form-group"
                         style="grid-column: 1 / -1;">

                        <label for="invoiceAlamatKlien">
                            Alamat
                        </label>

                        <textarea
                            id="invoiceAlamatKlien"
                            name="alamat_klien"
                            rows="3"
                            readonly
                        >{{ $order->alamat_klien ?? '' }}</textarea>

                    </div>

                </div>


                <div class="invoice-form-note">

                    @if ($modeEdit)
Identitas klien menggunakan data Invoice tersimpan.
@else
Identitas klien diambil secara otomatis
                    dari Order Pekerjaan yang dipilih.
@endif

                </div>

            </div>

        </details>
        {{-- =====================================
     BAGIAN 4 - DATA OBJEK
===================================== --}}

@if ($daftarObjek->isNotEmpty())

    <details class="invoice-form-section" open>

        <summary class="invoice-section-title">

            <span>4. Data Objek</span>

            <span class="invoice-section-chevron">
                &#9662;
            </span>

        </summary>

        <div class="invoice-section-content">

            <div class="invoice-daftar-kelompok">

                @foreach ($daftarObjek as $objek)

                    <div class="invoice-kelompok-card">

                        <div class="invoice-kelompok-header">

                            <div class="invoice-kelompok-nama">

                                Objek {{ $loop->iteration }}
                                — {{ $objek->alas_hak }}
                                No. {{ $objek->nomor }}

                            </div>

                        </div>

                        <div class="invoice-section-content">

                            <div class="invoice-form-grid">

                                @php

                                    $dataObjek = [

                                        'Alas Hak' =>
                                            $objek->alas_hak,

                                        'Nomor Alas Hak / Sertipikat' =>
                                            $objek->nomor,

                                        'Nama Pemegang Hak' =>
                                            $objek->pemegang_hak,

                                        'Luas Tanah' =>
    rtrim(rtrim(number_format(
        $objek->luas_tanah,
        2, ',', '.'
    ), '0'), ',') . ' m²',

'Luas Bangunan' =>
    rtrim(rtrim(number_format(
        $objek->luas_bangunan,
        2, ',', '.'
    ), '0'), ',') . ' m²',

                                        'Nilai NJOP (Rp)' =>
                                            number_format(
                                                $objek->njop,
                                                0, ',', '.'
                                            ),

                                        'Nilai Transaksi (Rp)' =>
                                            number_format(
                                                $objek->nilai_transaksi,
                                                0, ',', '.'
                                            ),

                                        'Provinsi' =>
                                            $objek->provinsi_nama,

                                        'Kabupaten / Kota' =>
                                            $objek->kabupaten_nama,

                                        'Kecamatan' =>
                                            $objek->kecamatan_nama,

                                        'Desa / Kelurahan' =>
                                            $objek->kelurahan_nama,

                                    ];

                                @endphp

                                @foreach ($dataObjek as $label => $nilai)

                                    <div class="invoice-form-group">

                                        <label>{{ $label }}</label>

                                        <input
                                            type="text"
                                            value="{{ $nilai ?? '-' }}"
                                            readonly
                                        >

                                    </div>

                                @endforeach

                                <div class="invoice-form-group"
                                     style="grid-column: 1 / -1;">

                                    <label>Lokasi Objek</label>

                                    <textarea
                                        rows="2"
                                        readonly
                                    >{{ $objek->lokasi ?? '-' }}</textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="invoice-form-note">

                @if ($modeEdit)
Data objek menggunakan data Invoice tersimpan.
@else
Seluruh data objek diambil secara otomatis
                dari Order Pekerjaan yang dipilih.
@endif

            </div>

        </div>

    </details>

@endif
        {{-- =====================================
     BAGIAN RINCIAN TAGIHAN
===================================== --}}

@php

    $banyakKelompok = count($kelompokTagihan) > 1;

    $selisihTagihan = round(
        $totalTagihan - $order->total_biaya,
        2
    );

@endphp

<details class="invoice-form-section" open>

    <summary class="invoice-section-title">

        <span>
            {{ $daftarObjek->isNotEmpty() ? 5 : 4 }}.
            Rincian Tagihan
        </span>

        <span class="invoice-section-chevron">
            &#9662;
        </span>

    </summary>

    <div class="invoice-section-content">

        {{-- DAFTAR RINCIAN TAGIHAN --}}

        <div id="invoiceDaftarKelompok"
             class="invoice-daftar-kelompok">

            @forelse ($kelompokTagihan as $index => $kelompok)

                <div class="invoice-kelompok-card">

                    {{-- HEADER HANYA UNTUK BEBERAPA KELOMPOK --}}

                    @if ($banyakKelompok)

                        <div class="invoice-kelompok-header">

                            <div class="invoice-kelompok-nama">

                                {{ chr(65 + $index) }}.
                                {{ data_get($kelompok, 'nama_kelompok') }}

                            </div>

                        </div>

                    @endif


                    {{-- TABEL RINCIAN TAGIHAN --}}

                    <div class="invoice-rincian-wrapper">

                        <table class="invoice-rincian-table">

                            <thead>

                                <tr>

                                    <th>No.</th>

                                    <th>Uraian Biaya</th>

                                    <th>Jumlah (Rp)</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach (data_get($kelompok, 'rincian') as $rincian)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ data_get($rincian, 'uraian_biaya') }}
                                        </td>

                                        <td>
                                            {{ number_format(
                                                data_get($rincian, 'jumlah'),
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>


                            {{-- SUBTOTAL HANYA UNTUK BEBERAPA KELOMPOK --}}

                            @if ($banyakKelompok)

                                <tfoot>

                                    <tr>

                                        <td colspan="2">

                                            Subtotal
                                            {{ chr(65 + $index) }}

                                        </td>

                                        <td>

                                            {{ number_format(
                                                data_get($kelompok, 'subtotal'),
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </td>

                                    </tr>

                                </tfoot>

                            @endif

                        </table>

                    </div>

                </div>

            @empty

                <div class="invoice-rincian-empty">

                    Belum terdapat rincian biaya
                    pada Order Pekerjaan ini.

                </div>

            @endforelse

        </div>


        {{-- TOTAL TAGIHAN --}}

        <div class="invoice-total-tagihan">

            <span class="invoice-total-label">

                TOTAL TAGIHAN (Rp)

            </span>

            <strong id="invoiceTotalRincian"
                    class="invoice-total-nominal">

                {{ number_format(
                    $totalTagihan,
                    0,
                    ',',
                    '.'
                ) }}

            </strong>

        </div>
{{-- =====================================
     TERBILANG TOTAL TAGIHAN
===================================== --}}

<div class="invoice-terbilang">

    <span class="invoice-terbilang-label">
        Terbilang
    </span>

    <div class="invoice-terbilang-text">
        {{ $terbilangTagihan }}
    </div>

</div>

        {{-- PERINGATAN APABILA TOTAL TIDAK SESUAI --}}

        @if ($selisihTagihan != 0)

            <div class="invoice-peringatan-tagihan">

                Rincian tagihan tidak sesuai dengan
                total biaya Order Pekerjaan.
                Periksa data sebelum menerbitkan Invoice.

            </div>

        @endif

    </div>

</details>

{{-- =========================================
     BAGIAN 6 - INFORMASI REKENING PEMBAYARAN
========================================= --}}

<details class="invoice-form-section invoice-rekening-section" open>

    <summary class="invoice-section-title">

        <span>
            6. Informasi Rekening Pembayaran
        </span>

        <span class="invoice-section-chevron">
            &#9662;
        </span>

    </summary>


    <div class="invoice-section-content">

        {{-- PANEL INPUT REKENING --}}

        <div class="invoice-rekening-panel">

            <div class="invoice-rekening-panel-header">

                <div class="invoice-rekening-icon">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="26"
                         height="26"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m3 10 9-7 9 7"/>
                        <path d="M3 10h18"/>
                        <path d="M5 10v8"/>
                        <path d="M10 10v8"/>
                        <path d="M14 10v8"/>
                        <path d="M19 10v8"/>
                        <path d="M3 18h18"/>
                        <path d="M2 21h20"/>

                    </svg>

                </div>

                <div>

                    <h3 id="invoiceJudulRekening">
                        Tambah Rekening Pembayaran
                    </h3>

                    <p>
                        Masukkan informasi rekening tujuan pembayaran.
                    </p>

                </div>

            </div>


            {{-- INPUT REKENING --}}

            <div class="invoice-form-grid invoice-rekening-grid">

                <div class="invoice-form-group">

                    <label for="invoiceNamaBank">
                        Nama Bank
                    </label>

                    <input type="text"
                           id="invoiceNamaBank"
                           maxlength="100"
                           placeholder="Contoh: Bank BCA"
                           autocomplete="off">

                </div>


                <div class="invoice-form-group">

                    <label for="invoiceNomorRekening">
                        Nomor Rekening
                    </label>

                    <input type="text"
                           id="invoiceNomorRekening"
                           maxlength="50"
                           inputmode="numeric"
                           placeholder="Masukkan nomor rekening"
                           autocomplete="off">

                </div>


                <div class="invoice-form-group">

                    <label for="invoiceAtasNama">
                        Atas Nama
                    </label>

                    <input type="text"
                           id="invoiceAtasNama"
                           maxlength="255"
                           placeholder="Nama pemilik rekening"
                           autocomplete="off">

                </div>

            </div>


            {{-- PESAN VALIDASI --}}

            <div id="invoicePesanRekening"
                 class="invoice-rekening-error"
                 role="alert"
                 hidden>

            </div>


            {{-- TOMBOL REKENING --}}

            <div class="invoice-rekening-actions">

                <button type="button"
                        id="invoiceBatalRekening"
                        class="invoice-btn-batal-rekening"
                        hidden>

                    Batal Edit

                </button>


                <button type="button"
                        id="invoiceTambahRekening"
                        class="invoice-btn-tambah-rekening">

                    <span id="invoiceIkonTambahRekening"
                          class="invoice-rekening-plus">
                        +
                    </span>

                    <span id="invoiceLabelTambahRekening">
                        Tambah Rekening
                    </span>

                </button>

            </div>

        </div>


        {{-- HEADER DAFTAR REKENING --}}

        <div class="invoice-rekening-list-header">

            <h3>
                Daftar Rekening Pembayaran
            </h3>

            <span id="invoiceJumlahRekening"
                  class="invoice-rekening-count">

                0 rekening

            </span>

        </div>


        {{-- TABEL REKENING --}}

        <div class="invoice-rekening-wrapper">

            <table class="invoice-rekening-table">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th>Nama Bank</th>

                        <th>Nomor Rekening</th>

                        <th>Atas Nama</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody id="invoiceDaftarRekening">

                    <tr>

                        <td colspan="5"
                            class="invoice-rekening-empty">

                            <div class="invoice-rekening-empty-content">

                                <div class="invoice-rekening-empty-icon">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         width="30"
                                         height="30"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.5"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">

                                        <rect x="3" y="5"
                                              width="18"
                                              height="14"
                                              rx="3"/>

                                        <path d="M3 10h18"/>

                                        <path d="M7 15h4"/>

                                    </svg>

                                </div>

                                <strong>
                                    Belum ada rekening pembayaran
                                </strong>

                                <p>
                                    Silakan tambahkan rekening melalui
                                    formulir di atas.
                                </p>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        {{-- PENAMPUNG DATA REKENING --}}

        <input type="hidden"
               id="invoiceDataRekening"
               name="rekening"
               value="{{ $modeEdit ? $daftarRekening->map(fn ($r) => ['nama_bank' => $r->nama_bank, 'nomor_rekening' => (string) $r->nomor_rekening, 'atas_nama' => $r->atas_nama])->values()->toJson() : '[]' }}">


        {{-- CATATAN --}}

        <div class="invoice-form-note invoice-rekening-note">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="19"
                 height="19"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round">

                <circle cx="12" cy="12" r="9"/>

                <path d="M12 11v5"/>

                <path d="M12 8h.01"/>

            </svg>

            <span>

                Rekening pembayaran yang ditambahkan akan
                dicantumkan pada dokumen Invoice.
                Anda dapat menambahkan lebih dari satu
                rekening pembayaran.

            </span>

        </div>

    </div>

</details>
{{-- =========================================
     BAGIAN 7 - PENYELESAIAN INVOICE
========================================= --}}

<section class="invoice-form-section invoice-penyelesaian">

    <div class="invoice-section-title">

        <span>7. Penyelesaian Invoice</span>

    </div>

    <div class="invoice-section-content">

        {{-- HEADER PENYELESAIAN --}}

        <div class="invoice-penyelesaian-header">

            <div class="invoice-penyelesaian-icon">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="28"
                     height="28"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="5" y="4"
                          width="14"
                          height="17"
                          rx="2"/>

                    <rect x="9" y="2"
                          width="6"
                          height="4"
                          rx="1"/>

                    <path d="m9 14 2 2 4-4"/>

                </svg>

            </div>

            <div>

                <h3>Siap Menyimpan Invoice</h3>

                <p>
                    Pastikan seluruh informasi Invoice
                    sudah benar sebelum disimpan.
                </p>

            </div>

        </div>


        {{-- RINGKASAN PENYELESAIAN --}}

        <div class="invoice-penyelesaian-ringkasan">

            <div class="invoice-penyelesaian-row">

                <span>Nomor Order</span>

                <strong>
                    {{ $order->nomor_order }}
                </strong>

            </div>

            <div class="invoice-penyelesaian-row">

                <span>Nomor Invoice</span>

                <strong>
                    {{ $modeEdit ? $invoice->nomor_invoice : 'Otomatis saat disimpan' }}
                </strong>

            </div>

            <div class="invoice-penyelesaian-row">

                <span>Ditagihkan Kepada</span>

                <strong>
                    {{ $order->nama_klien ?? '-' }}
                </strong>

            </div>


            {{-- TOTAL TAGIHAN --}}

            <div class="invoice-penyelesaian-total">

                <span>TOTAL TAGIHAN (Rp)</span>

                <strong>

                    {{ number_format(
                        $totalTagihan,
                        0,
                        ',',
                        '.'
                    ) }}

                </strong>

            </div>

        </div>


        {{-- CATATAN PENYELESAIAN --}}

        <div class="invoice-form-note">

            @if ($modeEdit)
Hanya tanggal, keterangan dan rekening pembayaran yang diperbarui. Nomor dan tagihan tetap.
@else
Invoice akan disimpan beserta seluruh
            rincian tagihan, pajak dan rekening pembayaran.

            Nomor Invoice akan diterbitkan secara
            otomatis oleh sistem.
@endif

        </div>


        {{-- TOMBOL PENYELESAIAN --}}

        <div class="invoice-penyelesaian-actions">

            <a href="{{ ($modeEdit ? route('order.invoice.show', $invoice->id) : route('order.invoice', ['tab' => 'order'])) }}"
               class="invoice-btn-batal-simpan">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="m12 19-7-7 7-7"/>

                    <path d="M5 12h14"/>

                </svg>

                Kembali

            </a>


            <button type="button"
        id="invoiceSimpan"
        class="invoice-btn-simpan">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M19 21H5a2 2 0 0 1-2-2V5
                             a2 2 0 0 1 2-2h12l4 4v12
                             a2 2 0 0 1-2 2z"/>

                    <path d="M17 21v-8H7v8"/>

                    <path d="M7 3v5h10"/>

                </svg>

                {{ $modeEdit ? 'Simpan Perubahan' : 'Simpan Invoice' }}

            </button>

        </div>

    </div>

</section>

    </form>

</div>

@endsection