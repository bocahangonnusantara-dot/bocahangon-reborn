
@extends('layouts.app')

@section('page-title',
    $invoiceRiwayat
        ? 'Riwayat Kwitansi'
        : ($tab === 'riwayat'
            ? 'Riwayat Pembayaran'
            : 'Kwitansi')
)

@section('content')

<div class="kwitansi-page">

    <div class="kwitansi-header">

    <div class="kwitansi-header-info">

        @if ($invoiceRiwayat)

            <h1>Riwayat Kwitansi</h1>

            <p>
                Riwayat penerimaan pembayaran
                berdasarkan Invoice.
            </p>

        @elseif ($tab === 'riwayat')

            <h1>Riwayat Pembayaran</h1>

            <p>
                Kelola riwayat penerimaan pembayaran
                seluruh klien.
            </p>

        @else

            <h1>Kwitansi</h1>

            <p>
                Kelola penerimaan pembayaran biaya pekerjaan
                Notaris, PPAT, dan Instansi.
            </p>

        @endif

    </div>


    {{-- TOMBOL KEMBALI --}}

    @if ($invoiceRiwayat)

        <a href="{{ route('order.kwitansi', [
                'tab' => 'invoice'
            ]) }}"
           class="kwitansi-btn-kembali">

            Kembali ke Daftar Invoice

        </a>

    @else

        <a href="{{ route('order') }}"
           class="kwitansi-btn-kembali">

            Kembali ke Order

        </a>

    @endif

</div>


    {{-- =========================================
     STATISTIK KWITANSI
========================================= --}}

@if (!$modeRiwayat)

        <div class="kwitansi-statistik">

        {{-- TOTAL INVOICE --}}

        <div class="kwitansi-stat-card">

            <div class="kwitansi-stat-label">
                Total Invoice
            </div>

            <div class="kwitansi-stat-number">
                {{ $totalInvoice }}
            </div>

            <div class="kwitansi-stat-description">
                Seluruh Invoice aktif
            </div>

        </div>


        {{-- TOTAL KWITANSI AKTIF --}}

<div class="kwitansi-stat-card">

    <div class="kwitansi-stat-label">
        Total Kwitansi Aktif
    </div>

    <div class="kwitansi-stat-number">
        {{ $totalKwitansi }}
    </div>

    <div class="kwitansi-stat-description">
        Seluruh Kwitansi berstatus aktif
    </div>

</div>


        {{-- TOTAL PENERIMAAN --}}

        <div class="kwitansi-stat-card">

            <div class="kwitansi-stat-label">
                Total Penerimaan (Rp)
            </div>

            <div class="kwitansi-stat-number">
                {{ number_format($totalPenerimaan, 0, ',', '.') }}
            </div>

            <div class="kwitansi-stat-description">
                Seluruh pembayaran yang diterima
            </div>

        </div>


        {{-- SISA TAGIHAN --}}

        <div class="kwitansi-stat-card">

            <div class="kwitansi-stat-label">
                Sisa Tagihan (Rp)
            </div>

            <div class="kwitansi-stat-number">
                {{ number_format($sisaTagihan, 0, ',', '.') }}
            </div>

            <div class="kwitansi-stat-description">
                Tagihan yang belum dibayar
            </div>

            </div>

</div>

@endif


<div id="kwitansiDashboardTabs"

     class="kwitansi-tabs {{ $invoiceRiwayat ? 'kwitansi-hidden' : '' }}">

    {{-- TAB DAFTAR INVOICE --}}

    <a href="{{ route('order.kwitansi', [
            'tab' => 'invoice'
        ]) }}"
       class="kwitansi-tab {{ $tab === 'invoice' ? 'active' : '' }}">

        Daftar Invoice

        <span class="kwitansi-tab-count">
            {{ $totalInvoice }}
        </span>

    </a>


    {{-- TAB DAFTAR KWITANSI --}}

    <a href="{{ route('order.kwitansi', [
            'tab' => 'kwitansi'
        ]) }}"
       class="kwitansi-tab {{ $tab === 'kwitansi' ? 'active' : '' }}">

        Daftar Kwitansi

<span class="kwitansi-tab-count">
    {{ $totalSeluruhKwitansi }}
</span>

    </a>


    {{-- TAB RIWAYAT PEMBAYARAN --}}

    <a href="{{ route('order.kwitansi', [
            'tab' => 'riwayat',
            'bulan' => 'semua',
            'tahun' => 'semua'
        ]) }}"
       class="kwitansi-tab {{ $tab === 'riwayat' ? 'active' : '' }}">

        Riwayat Pembayaran

    </a>

</div>

{{-- =========================================
     PANEL RIWAYAT KWITANSI
========================================= --}}

@if ($tab === 'kwitansi' && $invoiceRiwayat)

    <div class="kwitansi-riwayat-panel">

        {{-- HEADER PANEL --}}

        <div class="kwitansi-riwayat-header">

            <div>
              <h2 class="kwitansi-riwayat-title">
    Informasi Invoice
</h2>

<p class="kwitansi-riwayat-description">
    Identitas Invoice dan ringkasan pembayaran.
</p>
            </div>

            @php
                $statusRiwayat = match ($invoiceRiwayat->status) {
                    'lunas' => 'Lunas',
                    'dibayar_sebagian' => 'Dibayar Sebagian',
                    'belum_dibayar' => 'Belum Dibayar',
                    default => 'Tidak Diketahui',
                };
            @endphp

            <span
                class="kwitansi-riwayat-status"
                data-status="{{ $invoiceRiwayat->status }}"
            >
                {{ $statusRiwayat }}
            </span>

        </div>


        {{-- IDENTITAS INVOICE --}}

        <div class="kwitansi-riwayat-identitas">

            <div class="kwitansi-riwayat-field">
                <span>Nomor Invoice</span>

                <strong>
                    {{ $invoiceRiwayat->nomor_invoice }}
                </strong>
            </div>

            <div class="kwitansi-riwayat-field">
                <span>Nama Klien</span>

                <strong>
                    {{ $invoiceRiwayat->nama_klien }}
                </strong>
            </div>

            <div class="kwitansi-riwayat-field">
                <span>Tanggal Invoice</span>

                <strong>
                    {{ \Carbon\Carbon::parse(
                        $invoiceRiwayat->tanggal_invoice
                    )->format('d-m-Y') }}
                </strong>
            </div>

            <div class="kwitansi-riwayat-field">
                <span>Jumlah Kwitansi</span>

                <strong>
                    {{ $jumlahKwitansiRiwayat }} Kwitansi
                </strong>
            </div>

        </div>


        {{-- RINGKASAN PEMBAYARAN --}}

        <div class="kwitansi-riwayat-ringkasan">

            <div class="kwitansi-riwayat-card">

                <span>Total Tagihan (Rp)</span>

                <strong class="kwitansi-riwayat-nominal">
                    {{ rtrim(rtrim(number_format(
                        $invoiceRiwayat->total_tagihan,
                        2, ',', '.'
                    ), '0'), ',') }}
                </strong>

            </div>

            <div class="kwitansi-riwayat-card">

                <span>Total Dibayar (Rp)</span>

                <strong class="kwitansi-riwayat-nominal dibayar">
                    {{ rtrim(rtrim(number_format(
                        $invoiceRiwayat->total_dibayar,
                        2, ',', '.'
                    ), '0'), ',') }}
                </strong>

            </div>

            <div class="kwitansi-riwayat-card">

                <span>Sisa Tagihan (Rp)</span>

                <strong class="kwitansi-riwayat-nominal {{ $invoiceRiwayat->sisa_tagihan == 0 ? 'dibayar' : 'sisa' }}">
                    {{ rtrim(rtrim(number_format(
                        $invoiceRiwayat->sisa_tagihan,
                        2, ',', '.'
                    ), '0'), ',') }}
                </strong>

                        </div>

        </div>

    </div>

@endif

{{-- =========================================
     TOOLBAR FILTER KWITANSI
========================================= --}}

<form
    id="kwitansiFilterForm"
    class="kwitansi-toolbar"
    method="GET"
    action="{{ route('order.kwitansi') }}"
>

    <input
        type="hidden"
        name="tab"
        value="{{ $tab }}"
    >
{{-- PERTAHANKAN INVOICE RIWAYAT --}}

@if ($invoiceId !== null)

    <input
        type="hidden"
        name="invoice_id"
        value="{{ $invoiceId }}"
    >

@endif

    {{-- FILTER BULAN --}}

    <select
        name="bulan"
        id="kwitansiFilterBulan"
        class="kwitansi-filter-select"
        aria-label="Filter bulan"
    >

        @foreach ($daftarBulan as $nilai => $nama)

            <option
                value="{{ $nilai }}"
                @selected((string) $bulan === (string) $nilai)
            >

                {{ $nama }}

            </option>

        @endforeach

    </select>


    {{-- FILTER TAHUN --}}

<select
    name="tahun"
    id="kwitansiFilterTahun"
    class="kwitansi-filter-select"
    aria-label="Filter tahun"
>

    @foreach ($daftarTahun as $itemTahun)

        <option
            value="{{ $itemTahun }}"
            @selected((string) $tahun === (string) $itemTahun)
        >

            {{ $itemTahun === 'semua'
                ? 'Semua Tahun'
                : $itemTahun }}

        </option>

    @endforeach

</select>
{{-- FILTER METODE PEMBAYARAN --}}

@if ($modeRiwayat)

    <select
        name="metode"
        id="kwitansiFilterMetode"
        class="kwitansi-filter-select"
        aria-label="Filter metode pembayaran"
    >

        <option
            value="semua"
            @selected($metode === 'semua')
        >
            Semua Metode
        </option>

        <option
            value="tunai"
            @selected($metode === 'tunai')
        >
            Tunai
        </option>

        <option
            value="transfer"
            @selected($metode === 'transfer')
        >
            Transfer Bank
        </option>

    </select>

@endif

    {{-- PENCARIAN --}}

    <div class="kwitansi-search-wrapper">

        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="18"
            height="18"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >

            <circle cx="11" cy="11" r="8"></circle>

            <path d="m21 21-4.35-4.35"></path>

        </svg>

        <input
            type="search"
            name="cari"
            id="kwitansiSearchInput"
            class="kwitansi-search-input"
            value="{{ $pencarian }}"
            placeholder="{{ $invoiceRiwayat
    ? 'Cari No. Kwitansi...'
    : ($tab === 'invoice'
        ? 'Cari No. Invoice / Nama Klien...'
        : 'Cari No. Kwitansi / No. Invoice / Nama Klien...') }}"
            aria-label="Pencarian"
            autocomplete="off"
        >

    </div>


    {{-- TOMBOL TERAPKAN --}}

    <button
        type="submit"
        id="kwitansiBtnTerapkan"
        class="kwitansi-btn-terapkan"
    >

        Terapkan

    </button>


    {{-- TOMBOL RESET --}}

    <a
        href="{{ route('order.kwitansi', array_merge(
    ['tab' => $tab],
    $invoiceId !== null
        ? ['invoice_id' => $invoiceId]
        : []
)) }}"
        id="kwitansiBtnReset"
        class="kwitansi-btn-reset"
    >

        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >

            <path d="M3 12a9 9 0 1 0 9-9"></path>

            <path d="M3 3v9h9"></path>

        </svg>

        Reset

    </a>

</form>

    {{-- =========================================
         HASIL DASHBOARD
    ========================================= --}}

    <div id="kwitansiDashboardResults">
        {{-- =========================================
     RINGKASAN RIWAYAT PEMBAYARAN
========================================= --}}

@if ($tab === 'riwayat' && $statistikRiwayat)

    <div class="kwitansi-ringkasan-riwayat">

        <h2 class="kwitansi-ringkasan-title">
            Ringkasan Riwayat Pembayaran
        </h2>

        <div class="kwitansi-ringkasan-grid">

            {{-- JUMLAH INVOICE --}}

            <div class="kwitansi-stat-card">

                <div class="kwitansi-stat-label">
                    Jumlah Invoice
                </div>

                <div class="kwitansi-stat-number">
                    {{ number_format(
                        $statistikRiwayat->jumlah_invoice,
                        0,
                        ',',
                        '.'
                    ) }}
                </div>

                <div class="kwitansi-stat-description">
                    Invoice sesuai filter
                </div>

            </div>


            {{-- JUMLAH PEMBAYARAN --}}

            <div class="kwitansi-stat-card">

                <div class="kwitansi-stat-label">
                    Jumlah Pembayaran
                </div>

                <div class="kwitansi-stat-number">
                    {{ number_format(
                        $statistikRiwayat->jumlah_pembayaran,
                        0,
                        ',',
                        '.'
                    ) }}
                </div>

                <div class="kwitansi-stat-description">
                    Pembayaran sesuai filter
                </div>

            </div>


            {{-- TOTAL PENERIMAAN --}}

            <div class="kwitansi-stat-card">

                <div class="kwitansi-stat-label">
                    Total Penerimaan (Rp)
                </div>

                <div class="kwitansi-stat-number kwitansi-ringkasan-penerimaan">

                    @php
                        $nominalRiwayat = explode(
                            '.',
                            (string) $statistikRiwayat->total_penerimaan
                        );

                        $rupiahRiwayat = preg_replace(
                            '/\B(?=(\d{3})+(?!\d))/',
                            '.',
                            $nominalRiwayat[0]
                        );

                        $desimalRiwayat = rtrim(
                            $nominalRiwayat[1] ?? '',
                            '0'
                        );
                    @endphp

                    {{ $rupiahRiwayat }}{{ $desimalRiwayat !== '' ? ',' . $desimalRiwayat : '' }}

                </div>

                <div class="kwitansi-stat-description">
                    Penerimaan sesuai filter
                </div>

            </div>

        </div>

    </div>

@endif

        @if ($tab === 'invoice')

            {{-- =========================================
                 TABEL DAFTAR INVOICE
            ========================================= --}}

            <div class="kwitansi-table-wrapper">

                <table class="kwitansi-table kwitansi-table-invoice">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>No. Invoice</th>
                            <th>Tanggal Invoice</th>
                            <th>Nama Klien</th>
                            <th>Total Tagihan (Rp)</th>
                            <th>Total Dibayar (Rp)</th>
                            <th>Sisa Tagihan (Rp)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($daftarInvoice as $invoice)

                            <tr>

                                {{-- NOMOR URUT --}}

                                <td>
                                    {{ $daftarInvoice->firstItem()
                                        + $loop->index }}
                                </td>


                                {{-- NOMOR INVOICE --}}

                                <td>
                                    {{ $invoice->nomor_invoice }}
                                </td>


                                {{-- TANGGAL INVOICE --}}

                                <td>
                                    {{ \Carbon\Carbon::parse(
                                        $invoice->tanggal_invoice
                                    )->format('d-m-Y') }}
                                </td>


                                {{-- NAMA KLIEN --}}

                                <td>
                                    {{ $invoice->nama_klien ?? '-' }}
                                </td>


                                {{-- TOTAL TAGIHAN --}}

                                <td class="kwitansi-nominal">

                                    {{ number_format(
                                        $invoice->total_tagihan,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- TOTAL DIBAYAR --}}

                                <td class="kwitansi-nominal">

                                    {{ number_format(
                                        $invoice->total_dibayar,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- SISA TAGIHAN --}}

                                <td class="kwitansi-nominal">

                                    {{ number_format(
                                        $invoice->sisa_tagihan,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- STATUS PEMBAYARAN --}}

                                <td>

                                    @switch($invoice->status)

                                        @case('belum_dibayar')

                                            <span class="kwitansi-status-belum">
                                                Belum Dibayar
                                            </span>

                                            @break


                                        @case('dibayar_sebagian')

                                            <span class="kwitansi-status-sebagian">
                                                Dibayar Sebagian
                                            </span>

                                            @break


                                        @case('lunas')

                                            <span class="kwitansi-status-lunas">
                                                Lunas
                                            </span>

                                            @break


                                        @default

                                            {{ $invoice->status }}

                                    @endswitch

                                </td>


                                {{-- AKSI --}}

                                <td>

                                    <div class="kwitansi-aksi">

                                        @if (
                                            in_array($invoice->status, [
                                                'belum_dibayar',
                                                'dibayar_sebagian'
                                            ]) &&
                                            $invoice->sisa_tagihan > 0
                                        )

                                            <a
    href="{{ route('order.kwitansi.create', $invoice->id) }}"
    class="kwitansi-btn-buat"
    title="Buat Kwitansi"
>

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="15"
                                                    height="15"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true"
                                                >

                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16
                                                             a2 2 0 0 0 2 2h12
                                                             a2 2 0 0 0 2-2V8Z">
                                                    </path>

                                                    <path d="M14 2v6h6"></path>

                                                    <path d="M12 11v6"></path>

                                                    <path d="M9 14h6"></path>

                                                </svg>

                                                Buat Kwitansi

                                            </a>

                                        @endif


                                       

                                           @if ($invoice->jumlah_kwitansi > 0)

    <a
        href="{{ route('order.kwitansi', [
            'tab' => 'kwitansi',
            'invoice_id' => $invoice->id,
            'bulan' => 'semua',
            'tahun' => 'semua'
        ]) }}"
        class="kwitansi-btn-riwayat"
        title="Lihat Riwayat Kwitansi"
    >

        Riwayat Kwitansi

    </a>

@endif             

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="kwitansi-empty">

                                    Belum ada data Invoice.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION DAFTAR INVOICE --}}

            @if ($daftarInvoice->hasPages())

                <div class="kwitansi-pagination">

                    {{ $daftarInvoice->links() }}

                </div>

            @endif


        @else

            {{-- =========================================
     TABEL DAFTAR KWITANSI
========================================= --}}

@if ($modeRiwayat)

    <h2 class="kwitansi-riwayat-tabel-title">
        Daftar Riwayat Pembayaran
    </h2>

@endif

<div class="kwitansi-table-wrapper">

                <table class="kwitansi-table">

                    <thead>

                        <tr>

    <th>No</th>

    <th>No. Kwitansi</th>

    <th>Tanggal Kwitansi</th>

    @if ($invoiceId === null)

        <th>No. Invoice</th>

        <th>Nama Klien</th>

    @endif

    <th>Jumlah Pembayaran (Rp)</th>

<th>Metode Pembayaran</th>

<th>Status</th>

<th>Aksi</th>

</tr>

                    </thead>

                    <tbody>

    @forelse ($daftarKwitansi as $kwitansi)

        <tr>

            {{-- NOMOR URUT --}}

            <td>
                {{ $daftarKwitansi->firstItem()
                    + $loop->index }}
            </td>


            {{-- NOMOR KWITANSI --}}

            <td>
                {{ $kwitansi->nomor_kwitansi }}
            </td>


            {{-- TANGGAL KWITANSI --}}

            <td>
                {{ \Carbon\Carbon::parse(
                    $kwitansi->tanggal_kwitansi
                )->format('d-m-Y') }}
            </td>


           @if ($invoiceId === null)

    {{-- NOMOR INVOICE --}}

    <td>
        {{ $kwitansi->nomor_invoice }}
    </td>


    {{-- NAMA KLIEN --}}

    <td>
        {{ $kwitansi->nama_klien }}
    </td>

@endif


            {{-- JUMLAH PEMBAYARAN --}}

            <td class="kwitansi-nominal">

                @php
                    $bagianNominal = explode(
                        '.',
                        (string) $kwitansi->jumlah_pembayaran
                    );

                    $rupiah = preg_replace(
                        '/\B(?=(\d{3})+(?!\d))/',
                        '.',
                        $bagianNominal[0]
                    );

                    $desimal = rtrim(
                        $bagianNominal[1] ?? '',
                        '0'
                    );
                @endphp

                {{ $rupiah }}{{ $desimal !== ''
                    ? ',' . $desimal
                    : '' }}

            </td>


            {{-- METODE PEMBAYARAN --}}

            <td>

                @switch($kwitansi->metode_pembayaran)

                    @case('tunai')
                        Tunai
                        @break

                    @case('transfer')
                        Transfer Bank
                        @break

                    @default
                        {{ $kwitansi->metode_pembayaran }}

                @endswitch

            </td>


            {{-- AKSI --}}
{{-- STATUS KWITANSI --}}

<td>

    @if ($kwitansi->status === 'aktif')

        <span class="kwitansi-status-aktif">
            Aktif
        </span>

    @elseif ($kwitansi->status === 'dibatalkan')

        <span class="kwitansi-status-dibatalkan">
            Dibatalkan
        </span>

    @else

        <span class="kwitansi-status-tidak-dikenal">
            Tidak Dikenal
        </span>

    @endif

</td>
            <td>

                <div class="kwitansi-aksi">

                    <a
                        href="{{ route('order.kwitansi.show', array_merge([
                            'kwitansiId' => $kwitansi->id,
                            'tab' => $tab,
                            'bulan' => $bulan,
                            'tahun' => $tahun,
                            'metode' => $metode,
                            'cari' => $pencarian,
                            'page' => $daftarKwitansi->currentPage(),
                        ], $invoiceId !== null ? ['invoice_id' => $invoiceId] : [])) }}"
                        class="kwitansi-btn-riwayat"
                        title="Lihat Detail Kwitansi"
                    >
                        Detail
                    </a>

                    @if ($kwitansi->status === 'aktif')

    <a
        href="{{ route('order.kwitansi.edit', array_merge([
            'kwitansiId' => $kwitansi->id,
            'tab' => $tab,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'metode' => $metode,
            'cari' => $pencarian,
            'page' => $daftarKwitansi->currentPage(),
        ], $invoiceId !== null ? ['invoice_id' => $invoiceId] : [])) }}"
        class="kwitansi-btn-edit"
        title="Edit Kwitansi"
    >
        Edit
    </a>

    <button
        type="button"
        class="kwitansi-btn-batalkan"
        title="Batalkan Kwitansi"

        data-url="{{ route('order.kwitansi.batalkan', array_merge([
            'kwitansiId' => $kwitansi->id,
            'tab' => $tab,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'metode' => $metode,
            'cari' => $pencarian,
            'page' => $daftarKwitansi->currentPage(),
        ], $invoiceId !== null ? ['invoice_id' => $invoiceId] : [])) }}"

        data-nomor-kwitansi="{{ $kwitansi->nomor_kwitansi }}"
        data-nomor-invoice="{{ $kwitansi->nomor_invoice }}"
        data-nama-klien="{{ $kwitansi->nama_klien }}"
        data-jumlah-pembayaran="{{ $kwitansi->jumlah_pembayaran }}"
        data-csrf="{{ csrf_token() }}"
    >
        Batalkan
    </button>

@endif

                </div>

            </td>

        </tr>

    @empty

    <tr>

        <td
            colspan="{{ $invoiceId !== null ? 7 : 9 }}"
            class="kwitansi-empty"
        >

            @if ($modeRiwayat)

                Tidak ada riwayat pembayaran
                sesuai filter yang dipilih.

            @else

                Belum ada data Kwitansi.

            @endif

        </td>

    </tr>

@endforelse

</tbody>

                                </table>

            </div>


            {{-- PAGINATION DAFTAR KWITANSI --}}

            @if ($daftarKwitansi->hasPages())

                <div class="kwitansi-pagination">

                    {{ $daftarKwitansi->links() }}

                </div>

            @endif

        @endif

    </div>

</div>

@endsection
