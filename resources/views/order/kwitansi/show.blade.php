@extends('layouts.app')

@section('page-title', 'Detail Kwitansi')

@section('content')

@php

    $rupiah = function ($nilai) {

        $bagian = explode('.', (string) $nilai, 2);

        $nominal = preg_replace(
            '/\B(?=(\d{3})+(?!\d))/',
            '.',
            $bagian[0]
        );

        $desimal = rtrim($bagian[1] ?? '', '0');

        return $nominal
            . ($desimal !== '' ? ',' . $desimal : '');

    };

    $tanggal = fn ($nilai) => $nilai
        ? \Carbon\Carbon::parse($nilai)->format('d-m-Y')
        : '-';

    $metodePembayaran = match (
        $kwitansi->metode_pembayaran
    ) {
        'tunai' => 'Tunai',
        'transfer' => 'Transfer Bank',
        default => 'Tidak Diketahui',
    };

    $statusInvoice = match (
        $kwitansi->status_invoice
    ) {
        'belum_dibayar' => 'Belum Dibayar',
        'dibayar_sebagian' => 'Dibayar Sebagian',
        'lunas' => 'Lunas',
        default => 'Tidak Diketahui',
    };
$kwitansiAktif = $kwitansi->status === 'aktif';

$statusKwitansi = match ($kwitansi->status) {
    'aktif' => 'Aktif',
    'dibatalkan' => 'Dibatalkan',
    default => 'Tidak Diketahui',
};
@endphp

<div class="kwitansi-page">

    {{-- =========================================
         HEADER DETAIL KWITANSI
    ========================================= --}}

    <div class="kwitansi-header">

        <div class="kwitansi-header-info">

            <h1>Detail Kwitansi</h1>

            <p>
                {{ $kwitansi->nomor_kwitansi }}
                &mdash;
                {{ $kwitansi->nama_klien }}
            </p>

        </div>

        <div class="kwitansi-detail-header-actions">

            <a href="{{ route('order.kwitansi', $parameterKembali) }}"
               class="kwitansi-btn-kembali">

                {{ $labelKembali }}

            </a>

        </div>

    </div>


    <div class="kwitansi-detail">

        {{-- =========================================
             01. INFORMASI KWITANSI
        ========================================= --}}

        <details class="kwitansi-detail-section" open>

            <summary class="kwitansi-detail-section-title">

                <span>1. Informasi Kwitansi</span>

                <span class="kwitansi-detail-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-detail-section-content">

                <div class="kwitansi-detail-grid">

                    <div class="kwitansi-detail-field">

                        <label for="detailNomorKwitansi">
                            Nomor Kwitansi
                        </label>

                        <input
                            id="detailNomorKwitansi"
                            type="text"
                            value="{{ $kwitansi->nomor_kwitansi }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailTanggalKwitansi">
                            Tanggal Kwitansi
                        </label>

                        <input
                            id="detailTanggalKwitansi"
                            type="text"
                            value="{{ $tanggal($kwitansi->tanggal_kwitansi) }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailDibuatOleh">
                            Dibuat Oleh
                        </label>

                        <input
                            id="detailDibuatOleh"
                            type="text"
                            value="{{ $kwitansi->dibuat_oleh ?? '-' }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailNomorInvoice">
                            Nomor Invoice
                        </label>

                        <input
                            id="detailNomorInvoice"
                            type="text"
                                                        value="{{ $kwitansi->nomor_invoice }}"
                            readonly
                        >

                    </div>

                    {{-- STATUS KWITANSI --}}

                    <div class="kwitansi-detail-field">

                        <label for="detailStatusKwitansi">
                            Status Kwitansi
                        </label>

                        <input
                            id="detailStatusKwitansi"
                            type="text"
                            value="{{ $statusKwitansi }}"
                            readonly
                        >

                    </div>

                </div>

            </div>

        </details>


        {{-- =========================================
             02. INFORMASI PEMBAYARAN
        ========================================= --}}

        <details class="kwitansi-detail-section" open>

            <summary class="kwitansi-detail-section-title">

                <span>2. Informasi Pembayaran</span>

                <span class="kwitansi-detail-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-detail-section-content">

                <div class="kwitansi-detail-grid">

                    <div class="kwitansi-detail-field">

                        <label for="detailNamaKlien">
                            Nama Klien
                        </label>

                        <input
                            id="detailNamaKlien"
                            type="text"
                            value="{{ $kwitansi->nama_klien }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailDiterimaDari">
                            Diterima Dari
                        </label>

                        <input
                            id="detailDiterimaDari"
                            type="text"
                            value="{{ $kwitansi->diterima_dari }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailMetodePembayaran">
                            Metode Pembayaran
                        </label>

                        <input
                            id="detailMetodePembayaran"
                            type="text"
                            value="{{ $metodePembayaran }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailJumlahPembayaran">
                            Jumlah Pembayaran (Rp)
                        </label>

                        <input
                            id="detailJumlahPembayaran"
                            class="kwitansi-detail-nominal"
                            type="text"
                            value="{{ $rupiah($kwitansi->jumlah_pembayaran) }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field kwitansi-detail-full">

                        <label for="detailTerbilang">
                            Terbilang
                        </label>

                        <textarea
                            id="detailTerbilang"
                            rows="2"
                            readonly
                        >{{ $terbilangPembayaran ?? '-' }}</textarea>

                    </div>

                    <div class="kwitansi-detail-field kwitansi-detail-full">

                        <label for="detailKeterangan">
                            Keterangan
                        </label>

                        <textarea
                            id="detailKeterangan"
                            rows="3"
                            readonly
                        >{{ $kwitansi->keterangan ?? '-' }}</textarea>

                    </div>

                </div>

            </div>

        </details>


        {{-- =========================================
             03. INFORMASI PEMBAYARAN INVOICE
        ========================================= --}}

        <details class="kwitansi-detail-section" open>

            <summary class="kwitansi-detail-section-title">

                <span>3. Informasi Pembayaran Invoice</span>

                <span class="kwitansi-detail-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-detail-section-content">

                <div class="kwitansi-detail-grid">

                    <div class="kwitansi-detail-field">

                        <label for="detailTanggalInvoice">
                            Tanggal Invoice
                        </label>

                        <input
                            id="detailTanggalInvoice"
                            type="text"
                            value="{{ $tanggal($kwitansi->tanggal_invoice) }}"
                            readonly
                        >

                    </div>

                    <div class="kwitansi-detail-field">

                        <label for="detailStatusInvoice">
    Status Invoice Saat Kwitansi Diterbitkan
</label>

                        <input
                            id="detailStatusInvoice"
                            type="text"
                            value="{{ $statusInvoice }}"
                            readonly
                        >

                    </div>

                </div>


                <div class="kwitansi-detail-ringkasan">

                    {{-- TAGIHAN SEBELUM PEMBAYARAN --}}

                    <div class="kwitansi-detail-card">

                        <span>Tagihan Sebelum Pembayaran (Rp)</span>

                        <strong>
                            {{ $rupiah($kwitansi->tagihan_sebelum_pembayaran) }}
                        </strong>

                    </div>


                    {{-- TOTAL DIBAYAR --}}

                    <div class="kwitansi-detail-card">

                        <span>Total Dibayar (Rp)</span>

                        <strong class="kwitansi-detail-dibayar">
                            {{ $rupiah($kwitansi->jumlah_pembayaran) }}
                        </strong>

                    </div>


                    {{-- SISA TAGIHAN --}}

                    <div class="kwitansi-detail-card">

                        <span>Sisa Tagihan (Rp)</span>

                        <strong class="{{
                            $kwitansi->sisa_tagihan_saat_kwitansi == 0
                                ? 'kwitansi-detail-dibayar'
                                : 'kwitansi-detail-sisa'
                        }}">

                            {{ $rupiah($kwitansi->sisa_tagihan_saat_kwitansi) }}

                        </strong>

                    </div>

                </div>

                <p class="kwitansi-detail-catatan">

                    Tagihan Sebelum Pembayaran adalah saldo tagihan sebelum Kwitansi ini. Total Dibayar adalah pembayaran pada Kwitansi ini. Sisa Tagihan adalah tagihan sebelum pembayaran dikurangi total dibayar. Saldo dan Status Invoice merupakan kondisi pembayaran pada saat Kwitansi diterbitkan yang tersimpan secara permanen dan tidak berubah akibat transaksi pembayaran berikutnya.

                </p>

            </div>

        </details>


        {{-- =========================================
     04. INFORMASI PEMBATALAN
========================================= --}}

@if ($kwitansi->status === 'dibatalkan')

    <details
        class="kwitansi-detail-section kwitansi-detail-pembatalan"
        open
    >

        <summary class="kwitansi-detail-section-title">

            <span>4. Informasi Pembatalan Kwitansi</span>

            <span class="kwitansi-detail-chevron">
                &#9662;
            </span>

        </summary>

        <div class="kwitansi-detail-section-content">

            <div class="kwitansi-detail-grid">

                {{-- WAKTU PEMBATALAN --}}

                <div class="kwitansi-detail-field">

                    <label for="detailWaktuPembatalan">
                        Tanggal dan Waktu Pembatalan
                    </label>

                    <input
                        id="detailWaktuPembatalan"
                        type="text"
                        value="{{ $kwitansi->dibatalkan_at
                            ? \Carbon\Carbon::parse(
                                $kwitansi->dibatalkan_at
                            )->format('d-m-Y H:i:s')
                            : '-' }}"
                        readonly
                    >

                </div>

                {{-- PENGGUNA PEMBATALAN --}}

                <div class="kwitansi-detail-field">

                    <label for="detailDibatalkanOleh">
                        Dibatalkan Oleh
                    </label>

                    <input
                        id="detailDibatalkanOleh"
                        type="text"
                        value="{{ $namaPembatal ?? '-' }}"
                        readonly
                    >

                </div>

                {{-- ALASAN PEMBATALAN --}}

                <div class="kwitansi-detail-field kwitansi-detail-full">

                    <label for="detailAlasanPembatalan">
                        Alasan Pembatalan
                    </label>

                    <textarea
                        id="detailAlasanPembatalan"
                        rows="3"
                        readonly
                    >{{ $kwitansi->alasan_pembatalan ?? '-' }}</textarea>

                </div>

            </div>

            <p class="kwitansi-detail-catatan">

                Kwitansi ini telah dibatalkan dan tidak
                berlaku sebagai bukti pembayaran aktif.
                Seluruh informasi pembayaran awal tetap
                tersimpan sebagai riwayat.

            </p>

        </div>

    </details>

@endif



    <details class="kwitansi-detail-section" open>
        <summary class="kwitansi-detail-section-title"><span>{{ $kwitansi->status === 'dibatalkan' ? 5 : 4 }}. Rincian Alokasi Pembayaran</span><span class="kwitansi-detail-chevron">&#9662;</span></summary>
        <div class="kwitansi-detail-section-content">
            @if ($alokasi)
                <p>Metode: {{ ['prioritas_titipan'=>'Prioritas Dana Titipan','proporsional'=>'Proporsional','khusus'=>'Alokasi Khusus','pelunasan'=>'Pelunasan'][$alokasi->metode] ?? $alokasi->metode }}</p>
                <div style="overflow-x:auto"><table class="kwitansi-alokasi-table kwitansi-alokasi-detail" style="width:100%;border-collapse:collapse">
                    <thead><tr><th>Rincian</th><th>Titipan</th><th>Sisa Sebelum (Rp)</th><th>Alokasi (Rp)</th><th>Sisa Sesudah (Rp)</th></tr></thead>
                    <tbody>@foreach ($rincianAlokasi as $r)
                        <tr><td>{{ $r->uraian_biaya }}</td><td>{{ $r->titipan_terkonfirmasi ? 'Ya' : 'Tidak' }}</td><td>{{ $rupiah($r->sisa_sebelum) }}</td><td>{{ $rupiah($r->jumlah) }}</td><td>{{ $rupiah($r->sisa_sesudah) }}</td></tr>
                    @endforeach</tbody>
                </table></div>
                <p>Total alokasi: Rp{{ $rupiah($alokasi->total_pembayaran) }}</p>
                <p>Jurnal otomatis belum diaktifkan.</p>
            @else
                <p>Kwitansi historis belum memiliki rincian alokasi.</p>
            @endif
        </div>
    </details>

{{-- =========================================
     05. TOMBOL AKSI DOKUMEN
========================================= --}}

        @if ($kwitansiAktif)

    <div class="kwitansi-detail-actions">

    {{-- PREVIEW KWITANSI --}}

    <a
        href="{{ route(
            'order.kwitansi.preview',
            array_merge(
                request()->only([
                    'tab',
                    'bulan',
                    'tahun',
                    'metode',
                    'cari',
                    'page',
                    'invoice_id'
                ]),
                ['kwitansiId' => $kwitansi->id]
            )
        ) }}"
        class="kwitansi-detail-btn"
        title="Preview Kwitansi"
    >
        Preview Kwitansi
    </a>


    {{-- UNDUH PDF --}}

    <a
        href="{{ route(
            'order.kwitansi.pdf',
            $kwitansi->id
        ) }}"
        class="kwitansi-detail-btn"
        title="Unduh PDF Kwitansi"
    >
        Unduh PDF
    </a>


    {{-- CETAK KWITANSI --}}

    <a
        href="{{ route(
            'order.kwitansi.preview',
            array_merge(
                request()->only([
                    'tab',
                    'bulan',
                    'tahun',
                    'metode',
                    'cari',
                    'page',
                    'invoice_id'
                ]),
                [
                    'kwitansiId' => $kwitansi->id,
                    'cetak' => 1
                ]
            )
        ) }}"
        class="kwitansi-detail-btn"
        title="Cetak Kwitansi"
    >
               Cetak Kwitansi
    </a>

</div>

@endif

    </div>

</div>

@endsection