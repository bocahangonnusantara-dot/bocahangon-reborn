
@extends('layouts.app')

@section('page-title', 'Buat Kwitansi')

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
@endphp

<div class="kwitansi-page">

    {{-- =========================================
         HEADER BUAT KWITANSI
    ========================================= --}}

    <div class="kwitansi-header">

        <div class="kwitansi-header-info">

            <h1>Buat Kwitansi</h1>

            <p>
                Catat penerimaan pembayaran biaya pekerjaan
                Notaris, PPAT, dan Instansi berdasarkan Invoice.
            </p>

        </div>

        <a href="{{ route('order.kwitansi', ['tab' => 'invoice']) }}"
           class="kwitansi-btn-kembali">

            Kembali ke Kwitansi

        </a>

    </div>


    {{-- =========================================
         FORMULIR BUAT KWITANSI
    ========================================= --}}

    <form id="formBuatKwitansi"
      class="kwitansi-form"
      method="POST"
      action="{{ route('order.kwitansi.store', ['invoiceId' => $invoice->id]) }}"
      data-total-tagihan="{{ $invoice->total_tagihan }}"
      data-total-dibayar="{{ $invoice->total_dibayar }}"
      data-sisa-tagihan="{{ $invoice->sisa_tagihan }}">

        @csrf
        {{-- IDENTITAS UNIK PERMINTAAN PENYIMPANAN --}}

<input
    type="hidden"
    id="kwitansiRequestId"
    name="request_id"
    value="{{ (string) \Illuminate\Support\Str::uuid() }}"
>

        <input
            type="hidden"
            name="invoice_id"
            value="{{ $invoice->id }}"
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

                        <label for="kwitansiNomorInvoice">
                            Nomor Invoice
                        </label>

                        <input
                            id="kwitansiNomorInvoice"
                            type="text"
                            value="{{ $invoice->nomor_invoice }}"
                            readonly
                        >

                    </div>


                    {{-- TANGGAL INVOICE --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiTanggalInvoice">
                            Tanggal Invoice
                        </label>

                        <input
                            id="kwitansiTanggalInvoice"
                            type="text"
                            value="{{ \Carbon\Carbon::parse(
                                $invoice->tanggal_invoice
                            )->format('d-m-Y') }}"
                            readonly
                        >

                    </div>


                    {{-- NOMOR ORDER --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiNomorOrder">
                            Nomor Order
                        </label>

                        <input
                            id="kwitansiNomorOrder"
                            type="text"
                            value="{{ $invoice->nomor_order ?? '-' }}"
                            readonly
                        >

                    </div>


                    {{-- NAMA KLIEN --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiNamaKlien">
                            Nama Klien
                        </label>

                        <input
                            id="kwitansiNamaKlien"
                            type="text"
                            value="{{ $invoice->nama_klien }}"
                            readonly
                        >

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Data referensi diambil secara otomatis
                    dari Invoice yang dipilih.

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

                        <label for="kwitansiNomor">
                            Nomor Kwitansi
                        </label>

                        <input
                            id="kwitansiNomor"
                            type="text"
                            value="Otomatis saat disimpan"
                            readonly
                        >

                    </div>


                    {{-- TANGGAL KWITANSI --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiTanggal">
                            Tanggal Kwitansi
                        </label>

                        <input
                            id="kwitansiTanggal"
                            name="tanggal_kwitansi"
                            type="date"
                            value="{{ old(
                                'tanggal_kwitansi',
                                $tanggalKwitansi
                            ) }}"
                            required
                        >

                    </div>


                    {{-- DIBUAT OLEH --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiDibuatOleh">
                            Dibuat Oleh
                        </label>

                        <input
                            id="kwitansiDibuatOleh"
                            type="text"
                            value="{{ $dibuatOleh }}"
                            readonly
                        >

                    </div>


                    {{-- DITERIMA DARI --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiDiterimaDari">
                            Diterima Dari
                        </label>

                        <input
                            id="kwitansiDiterimaDari"
                            name="diterima_dari"
                            type="text"
                            value="{{ old(
                                'diterima_dari',
                                $diterimaDari
                            ) }}"
                            maxlength="255"
                            required
                        >

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Nama pihak yang membayar dapat disesuaikan
                    apabila berbeda dengan nama klien.

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 3 - RINGKASAN TAGIHAN
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>3. Ringkasan Tagihan</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-tagihan-grid">

                    {{-- TOTAL TAGIHAN --}}

                    <div class="kwitansi-tagihan-card">

                        <div class="kwitansi-tagihan-label">
                            Total Tagihan (Rp)
                        </div>

                        <div class="kwitansi-tagihan-nominal">

                            {{ $formatNominal(
                                $invoice->total_tagihan
                            ) }}

                        </div>

                    </div>


                    {{-- TOTAL DIBAYAR SEBELUMNYA --}}

                    <div class="kwitansi-tagihan-card">

                        <div class="kwitansi-tagihan-label">
                            Total Dibayar Sebelumnya (Rp)
                        </div>

                        <div class="kwitansi-tagihan-nominal
                                    kwitansi-nominal-dibayar">

                            {{ $formatNominal(
                                $invoice->total_dibayar
                            ) }}

                        </div>

                    </div>


                    {{-- SISA TAGIHAN --}}

                    <div class="kwitansi-tagihan-card">

                        <div class="kwitansi-tagihan-label">
                            Sisa Tagihan (Rp)
                        </div>

                        <div class="kwitansi-tagihan-nominal
                                    kwitansi-nominal-sisa">

                            {{ $formatNominal(
                                $invoice->sisa_tagihan
                            ) }}

                        </div>

                    </div>

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 4 - PENERIMAAN PEMBAYARAN
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>4. Penerimaan Pembayaran</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-form-grid">

                    {{-- JUMLAH PEMBAYARAN --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiJumlahPembayaran">
                            Jumlah Pembayaran (Rp)
                        </label>

                        <input
                            id="kwitansiJumlahPembayaran"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            placeholder="0"
                            required
                        >

                        <input
                            id="kwitansiJumlahPembayaranAsli"
                            name="jumlah_pembayaran"
                            type="hidden"
                            value=""
                        >

                        <small
                            id="kwitansiPesanPembayaran"
                            class="kwitansi-pesan-validasi"
                            aria-live="polite"
                        ></small>

                    </div>


                    {{-- METODE PEMBAYARAN --}}

                    <div class="kwitansi-form-group">

                        <label for="kwitansiMetodePembayaran">
                            Metode Pembayaran
                        </label>

                        <select
                            id="kwitansiMetodePembayaran"
                            name="metode_pembayaran"
                            required
                        >

                            <option value="">
                                Pilih Metode Pembayaran
                            </option>

                            @foreach ($metodePembayaran as $nilai => $label)

                                <option
                                    value="{{ $nilai }}"
                                    @selected(old('metode_pembayaran') === $nilai)
                                >
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- KETERANGAN PEMBAYARAN --}}

                    <div class="kwitansi-form-group
                                kwitansi-form-group-full">

                        <label for="kwitansiKeterangan">
                            Keterangan Pembayaran
                        </label>

                        <textarea
                            id="kwitansiKeterangan"
                            name="keterangan"
                            rows="4"
                            maxlength="10000"
                            placeholder="Masukkan keterangan pembayaran apabila diperlukan..."
                        >{{ old('keterangan') }}</textarea>

                    </div>

                </div>

                <div class="kwitansi-form-note">

                    Jumlah pembayaran harus lebih dari nol
                    dan tidak boleh melebihi sisa tagihan Invoice.

                </div>

            </div>

        </details>


        {{-- =====================================
             BAGIAN 5 - RINGKASAN PEMBAYARAN
        ===================================== --}}

        <details class="kwitansi-form-section" open>

            <summary class="kwitansi-section-title">

                <span>5. Ringkasan Pembayaran</span>

                <span class="kwitansi-section-chevron">
                    &#9662;
                </span>

            </summary>

            <div class="kwitansi-section-content">

                <div class="kwitansi-ringkasan">

                    {{-- PEMBAYARAN SAAT INI --}}

                    <div class="kwitansi-ringkasan-row">

                        <span>
                            Pembayaran Saat Ini (Rp)
                        </span>

                        <strong id="kwitansiRingkasanPembayaran">
                            0
                        </strong>

                    </div>


                    {{-- TOTAL DIBAYAR --}}

                    <div class="kwitansi-ringkasan-row">

                        <span>
                            Total Dibayar (Rp)
                        </span>

                        <strong id="kwitansiRingkasanTotalDibayar">

                            {{ $formatNominal(
                                $invoice->total_dibayar
                            ) }}

                        </strong>

                    </div>


                    {{-- SISA TAGIHAN SETELAH PEMBAYARAN --}}

                    <div class="kwitansi-ringkasan-row
                                kwitansi-ringkasan-sisa">

                        <span>
                            Sisa Tagihan Setelah Pembayaran (Rp)
                        </span>

                        <strong id="kwitansiRingkasanSisaTagihan">

                            {{ $formatNominal(
                                $invoice->sisa_tagihan
                            ) }}

                        </strong>

                    </div>


                    {{-- STATUS INVOICE --}}

                    <div class="kwitansi-ringkasan-row">

                        <span>Status Invoice</span>

                        <strong
                            id="kwitansiRingkasanStatus"
                            class="kwitansi-ringkasan-status"
                            data-status="{{ $invoice->status }}"
                        >

                            {{ $labelStatus[$invoice->status]
                                ?? $invoice->status }}

                        </strong>

                    </div>

                </div>


                {{-- CATATAN PENYELESAIAN --}}

                <div class="kwitansi-form-note">

                    Nomor Kwitansi akan diterbitkan secara
                    otomatis saat pembayaran berhasil disimpan.

                    Total pembayaran, sisa tagihan, dan status
                    Invoice akan diperbarui oleh sistem.

                </div>


        <details class="kwitansi-form-section" open id="kwitansiAlokasi">
            <summary class="kwitansi-section-title"><span>6. Alokasi Pembayaran</span><span class="kwitansi-section-chevron">&#9662;</span></summary>
            <div style="padding:16px">
                @if ($alokasi['error'])
                    <p role="alert">{{ $alokasi['error'] }}</p>
                @else
                    <p>Konfirmasi apakah setiap rincian merupakan dana titipan klien. Pilihan ini belum menentukan akun pendapatan atau jurnal.</p>
                    <div class="kwitansi-form-group kwitansi-alokasi-metode"><label for="kwitansiMetodeAlokasi">Metode Alokasi</label>
                    <select id="kwitansiMetodeAlokasi">
                        <option value="prioritas_titipan">Prioritas Dana Titipan</option>
                        <option value="proporsional">Proporsional</option>
                        <option value="khusus">Alokasi Khusus</option>
                        <option value="pelunasan" disabled>Pelunasan Otomatis</option>
                    </select></div>
                    <div style="overflow-x:auto;margin-top:12px">
                        <table style="width:100%;border-collapse:collapse" class="kwitansi-alokasi-table kwitansi-alokasi-create">
                            <thead><tr><th>Rincian Pekerjaan</th><th>Sisa Tagihan (Rp)</th><th>Konfirmasi Titipan</th><th>Alokasi (Rp)</th><th>Sisa Setelah (Rp)</th></tr></thead>
                            <tbody>
                            @foreach ($alokasi['rincian'] as $r)
                                <tr data-id="{{ $r['id'] }}" data-sisa="{{ $r['sisa'] }}">
                                    <td>{{ $r['uraian'] }}</td><td>{{ $formatNominal($r['sisa']) }}</td>
                                    <td><select class="alokasi-klasifikasi" aria-label="Klasifikasi {{ $r['uraian'] }}"><option value="">Pilih</option><option value="titipan">Dana titipan</option><option value="bukan_titipan">Bukan titipan</option></select></td>
                                    <td><input class="alokasi-nominal" aria-label="Alokasi {{ $r['uraian'] }}" type="text" inputmode="decimal" value="0" readonly></td><td class="alokasi-sisa">—</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p id="kwitansiAlokasiStatus" aria-live="polite"></p>
                @endif
                <input type="hidden" name="alokasi_payload" id="kwitansiAlokasiPayload" data-versi="{{ $alokasi['versi'] }}" value="">
            </div>
        </details>

{{-- STATUS KELENGKAPAN FORM --}}

<div
    id="kwitansiValidasiForm"
    class="kwitansi-validasi-form"
    data-status="belum_lengkap"
    role="status"
    aria-live="polite"
>
    Lengkapi data pembayaran terlebih dahulu.
</div>
                {{-- TOMBOL PENYELESAIAN --}}

                <div class="kwitansi-penyelesaian-actions">

                    <a href="{{ route(
                        'order.kwitansi',
                        ['tab' => 'invoice']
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
    id="kwitansiSimpan"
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

                        Simpan Kwitansi

                    </button>

                </div>

            </div>

        </details>

    </form>

</div>

@endsection
