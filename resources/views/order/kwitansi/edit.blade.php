
@extends('layouts.app')

@section('page-title', 'Edit Kwitansi')

@section('content')

@php
    $formatNominal = static function ($nilai) {
        $bagian = explode('.', (string) $nilai, 2);

        $rupiah = preg_replace(
            '/\B(?=(\d{3})+(?!\d))/',
            '.',
            $bagian[0]
        );

        $sen = rtrim($bagian[1] ?? '', '0');

        return $rupiah . ($sen !== '' ? ',' . $sen : '');
    };

    $labelStatus = [
        'belum_dibayar' => 'Belum Dibayar',
        'dibayar_sebagian' => 'Dibayar Sebagian',
        'lunas' => 'Lunas',
    ];

    $statusSnapshot = $kwitansi->status_invoice_saat_kwitansi;
@endphp

<div class="kwitansi-page">

    {{-- =========================================
         HEADER EDIT KWITANSI
    ========================================= --}}

    <div class="kwitansi-header">

        <div class="kwitansi-header-info">

            <h1>Edit Kwitansi</h1>

            <p>
                Perubahan administratif Kwitansi tanpa
                mengubah nominal dan riwayat pembayaran.
            </p>

        </div>

        <a href="{{ route('order.kwitansi', $parameterKembali) }}"
           class="kwitansi-btn-kembali">

            Kembali ke Daftar Kwitansi

        </a>

    </div>


    {{-- =========================================
         FORMULIR EDIT KWITANSI
    ========================================= --}}

    <form
        id="formEditKwitansi"
        class="kwitansi-form"
        method="POST"
        action="{{ route(
            'order.kwitansi.update',
            array_merge(
                ['kwitansiId' => $kwitansi->id],
                $parameterKembali
            )
        ) }}"
    >

        @csrf
        @method('PUT')

        {{-- VERSI DATA KWITANSI --}}

        <input
            type="hidden"
            id="kwitansiEditVersiData"
            name="versi_data"
            value="{{ $versiData }}"
        >


        {{-- =====================================
             BAGIAN 1 - REFERENSI INVOICE
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>1. Referensi Invoice</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-form-grid">

                    {{-- NOMOR INVOICE --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditNomorInvoice">
                            Nomor Invoice
                        </label>

                        <input
                            id="kwitansiEditNomorInvoice"
                            type="text"
                            value="{{ $kwitansi->nomor_invoice }}"
                            readonly
                        >

                    </div>


                    {{-- TANGGAL INVOICE --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditTanggalInvoice">
                            Tanggal Invoice
                        </label>

                        <input
                            id="kwitansiEditTanggalInvoice"
                            type="text"
                            value="{{ \Carbon\Carbon::parse(
                                $kwitansi->tanggal_invoice
                            )->format('d-m-Y') }}"
                            readonly
                        >

                    </div>


                    {{-- NAMA KLIEN --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditNamaKlien">
                            Nama Klien
                        </label>

                        <input
                            id="kwitansiEditNamaKlien"
                            type="text"
                            value="{{ $kwitansi->nama_klien }}"
                            readonly
                        >

                    </div>


                    {{-- TOTAL TAGIHAN --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditTotalTagihan">
                            Total Tagihan (Rp)
                        </label>

                        <input
                            id="kwitansiEditTotalTagihan"
                            type="text"
                            value="{{ $formatNominal(
                                $kwitansi->total_tagihan
                            ) }}"
                            readonly
                        >

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Data referensi Invoice tidak dapat diubah
                    melalui fitur Edit Kwitansi.

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 2 - INFORMASI KWITANSI
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>2. Informasi Kwitansi</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-form-grid">

                    {{-- NOMOR KWITANSI --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditNomor">
                            Nomor Kwitansi
                        </label>

                        <input
                            id="kwitansiEditNomor"
                            type="text"
                            value="{{ $kwitansi->nomor_kwitansi }}"
                            readonly
                        >

                    </div>


                    {{-- TANGGAL KWITANSI --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditTanggal">
                            Tanggal Kwitansi
                        </label>

                        <input
                            id="kwitansiEditTanggal"
                            name="tanggal_kwitansi"
                            type="date"
                            value="{{ \Carbon\Carbon::parse(
                                $kwitansi->tanggal_kwitansi
                            )->format('Y-m-d') }}"
                            min="{{ $tanggalMinimum }}"
                            max="{{ $tanggalMaksimum }}"
                            required
                        >

                        <small
                            id="kwitansiEditPesanTanggal"
                            class="kwitansi-pesan-validasi"
                            aria-live="polite"
                        ></small>

                    </div>


                    {{-- DIBUAT OLEH --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditDibuatOleh">
                            Dibuat Oleh
                        </label>

                        <input
                            id="kwitansiEditDibuatOleh"
                            type="text"
                            value="{{ $kwitansi->dibuat_oleh }}"
                            readonly
                        >

                    </div>


                    {{-- DITERIMA DARI --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditDiterimaDari">
                            Diterima Dari
                        </label>

                        <input
                            id="kwitansiEditDiterimaDari"
                            name="diterima_dari"
                            type="text"
                            value="{{ $kwitansi->diterima_dari }}"
                            maxlength="255"
                            required
                        >

                        <small
                            id="kwitansiEditPesanDiterimaDari"
                            class="kwitansi-pesan-validasi"
                            aria-live="polite"
                        ></small>

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Nomor Kwitansi dan identitas pembuat
                    tidak dapat diubah.

                    Perubahan tanggal hanya diperbolehkan
                    dalam bulan dan tahun yang sama dengan
                    periode nomor Kwitansi.

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 3 - RINGKASAN PEMBAYARAN
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>3. Ringkasan Pembayaran</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-tagihan-grid">

                    {{-- TAGIHAN SEBELUM PEMBAYARAN --}}

                    <div class="kwitansi-tagihan-card">

                        <div class="kwitansi-tagihan-label">
                            Tagihan Sebelum Pembayaran (Rp)
                        </div>

                        <div class="kwitansi-tagihan-nominal">

                            {{ $formatNominal(
                                $kwitansi->tagihan_sebelum_pembayaran
                            ) }}

                        </div>

                    </div>


                    {{-- JUMLAH PEMBAYARAN --}}

                    <div class="kwitansi-tagihan-card">

                        <div class="kwitansi-tagihan-label">
                            Jumlah Pembayaran (Rp)
                        </div>

                        <div class="kwitansi-tagihan-nominal
                                    kwitansi-nominal-dibayar">

                            {{ $formatNominal(
                                $kwitansi->jumlah_pembayaran
                            ) }}

                        </div>

                    </div>


                    {{-- SISA TAGIHAN SAAT KWITANSI --}}

                    <div class="kwitansi-tagihan-card">

                        <div class="kwitansi-tagihan-label">
                            Sisa Tagihan Saat Kwitansi (Rp)
                        </div>

                        <div class="kwitansi-tagihan-nominal
                            {{ $statusSnapshot === 'lunas'
                                ? 'kwitansi-nominal-dibayar'
                                : 'kwitansi-nominal-sisa' }}">

                            {{ $formatNominal(
                                $kwitansi->sisa_tagihan_saat_kwitansi
                            ) }}

                        </div>

                    </div>

                </div>


                {{-- TERBILANG DAN STATUS SNAPSHOT --}}

                <div class="kwitansi-ringkasan
                            kwitansi-edit-ringkasan">

                    <div class="kwitansi-ringkasan-row">

                        <span>Terbilang</span>

                        <strong>
                            {{ $terbilangPembayaran }}
                        </strong>

                    </div>

                    <div class="kwitansi-ringkasan-row">

                        <span>Status Invoice Saat Kwitansi</span>

                        <strong
                            class="kwitansi-ringkasan-status"
                            data-status="{{ $statusSnapshot }}"
                        >

                            {{ $labelStatus[$statusSnapshot]
                                ?? $statusSnapshot }}

                        </strong>

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Ringkasan pembayaran merupakan snapshot
                    pada saat Kwitansi diterbitkan.

                    Nominal pembayaran, saldo historis,
                    dan status Invoice saat penerbitan
                    tidak dapat diubah melalui fitur Edit.

                    Apabila terdapat kesalahan nominal,
                    gunakan mekanisme pembatalan Kwitansi
                    setelah fitur tersebut tersedia.

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 4 - DATA ADMINISTRATIF
             PEMBAYARAN
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>4. Data Administratif Pembayaran</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-form-grid">

                    {{-- METODE PEMBAYARAN --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiEditMetodePembayaran">
                            Metode Pembayaran
                        </label>

                        <select
                            id="kwitansiEditMetodePembayaran"
                            name="metode_pembayaran"
                            required
                        >

                            <option value="">
                                Pilih Metode Pembayaran
                            </option>

                            @foreach ($metodePembayaran as $nilai => $label)

                                <option
                                    value="{{ $nilai }}"
                                    @selected(
                                        $kwitansi->metode_pembayaran
                                        === $nilai
                                    )
                                >
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                        <small
                            id="kwitansiEditPesanMetode"
                            class="kwitansi-pesan-validasi"
                            aria-live="polite"
                        ></small>

                    </div>


                    {{-- KETERANGAN PEMBAYARAN --}}

                    <div class="kwitansi-form-group
                                kwitansi-form-group-full">

                        <label for="kwitansiEditKeterangan">
                            Keterangan Pembayaran
                        </label>

                        <textarea
                            id="kwitansiEditKeterangan"
                            name="keterangan"
                            rows="4"
                            maxlength="10000"
                            placeholder="Masukkan keterangan pembayaran apabila diperlukan..."
                        >{{ $kwitansi->keterangan }}</textarea>

                        <small
                            id="kwitansiEditPesanKeterangan"
                            class="kwitansi-pesan-validasi"
                            aria-live="polite"
                        ></small>

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Metode pembayaran dan keterangan dapat
                    disesuaikan apabila terdapat kesalahan
                    pencatatan administratif.

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 5 - ALASAN PERUBAHAN
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>5. Alasan Perubahan</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-form-grid">

                    <div class="kwitansi-form-group
                                kwitansi-form-group-full">

                        <label for="kwitansiEditAlasan">
                            Alasan Perubahan *
                        </label>

                        <textarea
                            id="kwitansiEditAlasan"
                            name="alasan"
                            rows="4"
                            maxlength="10000"
                            placeholder="Masukkan alasan perubahan Kwitansi..."
                            required
                        ></textarea>

                        <small
                            id="kwitansiEditPesanAlasan"
                            class="kwitansi-pesan-validasi"
                            aria-live="polite"
                        ></small>

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Alasan perubahan wajib diisi.

                    Sistem akan mencatat data sebelum
                    perubahan, data sesudah perubahan,
                    alasan, pengguna, dan waktu perubahan
                    dalam riwayat Kwitansi.

                    Perubahan administratif tidak akan
                    menambah pembayaran, mengubah saldo
                    Invoice, atau menerbitkan nomor
                    Kwitansi baru.

                </div>


                {{-- STATUS KELENGKAPAN FORM --}}

                <div
                    id="kwitansiEditValidasiForm"
                    class="kwitansi-validasi-form"
                    data-status="belum_lengkap"
                    role="status"
                    aria-live="polite"
                >

                    Lakukan perubahan administratif dan
                    lengkapi alasan perubahan terlebih dahulu.

                </div>


                {{-- TOMBOL PENYELESAIAN --}}

                <div class="kwitansi-penyelesaian-actions">

                    <a href="{{ route(
                        'order.kwitansi',
                        $parameterKembali
                    ) }}"
                       class="kwitansi-btn-batal-simpan">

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


                    <button
                        type="submit"
                        id="kwitansiEditSimpan"
                        class="kwitansi-btn-simpan"
                        disabled
                    >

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

                        Simpan Perubahan

                    </button>

                </div>

            </div>

        </details>

    </form>

</div>

@endsection
