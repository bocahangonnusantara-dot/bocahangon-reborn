@extends('layouts.app')

@section('page-title', 'Invoice')

@section('content')

<div class="invoice-page">

    {{-- =========================================
         HEADER INVOICE
    ========================================= --}}

    <div class="invoice-header">

        <div class="invoice-header-info">

            <h1>Invoice</h1>

            <p>
                Kelola tagihan biaya pekerjaan Notaris,
                PPAT, dan Instansi.
            </p>

        </div>

        <a href="{{ route('order') }}"
           class="invoice-btn-kembali">

            Kembali ke Order

        </a>

    </div>


    {{-- =========================================
         STATISTIK INVOICE
    ========================================= --}}

    <div class="invoice-statistik">

        {{-- TOTAL INVOICE --}}

        <div class="invoice-stat-card">

            <div class="invoice-stat-label">
                Total Invoice
            </div>

            <div class="invoice-stat-number">
                {{ $totalInvoice }}
            </div>

            <div class="invoice-stat-description">
                Seluruh invoice yang diterbitkan
            </div>

        </div>


        {{-- BELUM DIBAYAR --}}

        <div class="invoice-stat-card">

            <div class="invoice-stat-label">
                Belum Dibayar
            </div>

            <div class="invoice-stat-number">
                {{ $belumDibayar }}
            </div>

            <div class="invoice-stat-description">
                Invoice menunggu pembayaran
            </div>

        </div>


        {{-- DIBAYAR SEBAGIAN --}}

        <div class="invoice-stat-card">

            <div class="invoice-stat-label">
                Dibayar Sebagian
            </div>

            <div class="invoice-stat-number">
                {{ $dibayarSebagian }}
            </div>

            <div class="invoice-stat-description">
                Invoice dibayar sebagian
            </div>

        </div>


        {{-- LUNAS --}}

        <div class="invoice-stat-card">

            <div class="invoice-stat-label">
                Lunas
            </div>

            <div class="invoice-stat-number">
                {{ $lunas }}
            </div>

            <div class="invoice-stat-description">
                Invoice telah dibayar seluruhnya
            </div>

        </div>

    </div>
{{-- =========================================
     TAB DASHBOARD INVOICE
========================================= --}}

<div id="invoiceDashboardTabs" class="invoice-tabs">

    <a
        href="{{ route('order.invoice', [
            'tab' => 'order',
            'bulan' => $bulan,
            'tahun' => $tahun
        ]) }}"
        class="invoice-tab {{ $tab === 'order' ? 'active' : '' }}"
    >

        Daftar Order Pekerjaan

        <span class="invoice-tab-count">
            {{ $totalOrder }}
        </span>

    </a>

    <a
        href="{{ route('order.invoice', [
            'tab' => 'invoice',
            'bulan' => $bulan,
            'tahun' => $tahun
        ]) }}"
        class="invoice-tab {{ $tab === 'invoice' ? 'active' : '' }}"
    >

        Daftar Invoice

        <span class="invoice-tab-count">
            {{ $totalInvoice }}
        </span>

    </a>

</div>

   <div class="invoice-toolbar">

    <form
        id="invoiceFilterForm"
        method="GET"
        action="{{ route('order.invoice') }}"
        class="invoice-filter"
    >

        <input type="hidden" name="tab" value="{{ $tab }}">

            {{-- FILTER BULAN --}}

            <select name="bulan" aria-label="Filter bulan">

                <option value="semua"
                    @selected($bulan === 'semua')>

                    Semua Bulan

                </option>

                @foreach ([
                    '01' => 'Januari',
                    '02' => 'Februari',
                    '03' => 'Maret',
                    '04' => 'April',
                    '05' => 'Mei',
                    '06' => 'Juni',
                    '07' => 'Juli',
                    '08' => 'Agustus',
                    '09' => 'September',
                    '10' => 'Oktober',
                    '11' => 'November',
                    '12' => 'Desember',
                ] as $angka => $nama)

                    <option
                        value="{{ $angka }}"
                        @selected(
                            (string) $bulan === (string) $angka
                        )
                    >

                        {{ $nama }}

                    </option>

                @endforeach

            </select>


            {{-- FILTER TAHUN --}}

            <select name="tahun" aria-label="Filter tahun">

                @for ($y = now()->year + 1; $y >= 2026; $y--)

                    <option
                        value="{{ $y }}"
                        @selected((int) $tahun === $y)
                    >

                        {{ $y }}

                    </option>

                @endfor

            </select>


           {{-- PENCARIAN --}}

<div class="invoice-search-wrapper">

    <svg
        class="invoice-search-icon"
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
    id="invoiceSearchInput"
    type="search"
    name="cari"
    class="invoice-search-input"
        value="{{ $pencarian }}"
        placeholder="{{ $tab === 'order'
            ? 'Cari No. Order / Nama Klien...'
            : 'Cari No. Invoice / Nama Klien...' }}"
        aria-label="Pencarian data"
    >

</div>






            {{-- TOMBOL RESET --}}

<a
    id="invoiceBtnReset"
    href="{{ route('order.invoice', ['tab' => $tab]) }}"
    class="invoice-btn-reset"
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
        {{-- TOMBOL LIHAT ARSIP --}}

@if ($tab === 'invoice')

    <a
        href="{{ route('order.invoice.arsip') }}"
        class="invoice-btn-reset"
    >
        Lihat Arsip
    </a>

@endif

    </form>



</div>


<div
    id="invoiceSearchStatus"
    class="invoice-search-status"
    role="status"
    aria-live="polite"
    hidden
></div>

<div id="invoiceDashboardResults">
{{-- =========================================
     TABEL DAFTAR ORDER PEKERJAAN
========================================= --}}

@if ($tab === 'order')

    <div class="invoice-table-wrapper">

        <table class="invoice-table invoice-table-order">

            <thead>

                <tr>
                    <th>No</th>
                    <th>No. Order</th>
                    <th>Tanggal Order</th>
                    <th>Nama Klien</th>
                    <th>Total Biaya (Rp)</th>
                    <th>Status Invoice</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($daftarOrder as $order)

                    <tr>

                        {{-- NOMOR URUT --}}

                        <td>

                            {{ $daftarOrder->firstItem()
                                + $loop->index }}

                        </td>


                        {{-- NOMOR ORDER --}}

                        <td>

                            {{ $order->nomor_order }}

                        </td>


                        {{-- TANGGAL ORDER --}}

                        <td>

                            {{ \Carbon\Carbon::parse(
                                $order->tanggal_order
                            )->format('d-m-Y') }}

                        </td>


                        {{-- NAMA KLIEN --}}

                        <td>

                            {{ $order->nama_klien ?? '-' }}

                        </td>


                        {{-- TOTAL BIAYA ORDER --}}

                        <td class="invoice-nominal">

    {{ number_format(
        $order->total_biaya,
        0,
        ',',
        '.'
    ) }}

</td>


                        {{-- STATUS INVOICE --}}

<td>

    @if (!$order->invoice_id)

        <span class="invoice-status-belum">
            Belum Dibuat
        </span>

    @elseif ($order->invoice_deleted_at)

        <span class="invoice-status-arsip">
            Diarsipkan
        </span>

    @else

        <span class="invoice-status-sudah">
            Sudah Dibuat
        </span>

    @endif

</td>


                        {{-- AKSI ORDER --}}

<td>

    <div class="invoice-aksi">

        @if (!$order->invoice_id)

            <a
                href="{{ route('order.invoice.create', [
                    'id' => $order->id
                ]) }}"
                class="invoice-btn-buat"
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

                Buat Invoice

            </a>

        @elseif ($order->invoice_deleted_at)

            @elseif ($order->invoice_deleted_at)

    <a
        href="{{ route('order.invoice.arsip') }}"
        class="invoice-btn-arsip"
    >
        Lihat Arsip
    </a>

        @else

            <a
    href="{{ route('order.invoice.show', $order->invoice_id) }}"
    class="invoice-btn-detail"
>
    Lihat Invoice
</a>

        @endif

    </div>

</td>


                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="invoice-empty">
                            Belum ada data Order Pekerjaan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION DAFTAR ORDER --}}

    @if ($daftarOrder->hasPages())

        <div class="invoice-pagination">

            {{ $daftarOrder->links() }}

        </div>

    @endif

@else
    {{-- =========================================
         TABEL DAFTAR INVOICE
    ========================================= --}}

    <div class="invoice-table-wrapper">

        <table class="invoice-table">

            <thead>

                <tr>
                    <th>No</th>
                    <th>No. Invoice</th>
                    <th>Tanggal Invoice</th>
                    <th>No. Order</th>
                    <th>Nama Klien</th>
                    <th>Total Tagihan (Rp)</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($daftarInvoice as $invoice)

    <tr>

        <td>
            {{ $daftarInvoice->firstItem() + $loop->index }}
        </td>

                        <td>
                            {{ $invoice->nomor_invoice }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $invoice->tanggal_invoice
                            )->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $invoice->nomor_order ?? '-' }}
                        </td>

                        <td>
                            {{ $invoice->nama_klien ?? '-' }}
                        </td>

                        <td class="invoice-nominal">

    {{ number_format(
        $invoice->total_tagihan,
        0,
        ',',
        '.'
    ) }}

</td>

                        <td>

                            @switch($invoice->status)

                                @case('belum_dibayar')
                                    Belum Dibayar
                                    @break

                                @case('dibayar_sebagian')
                                    Dibayar Sebagian
                                    @break

                                @case('lunas')
                                    Lunas
                                    @break

                                @default
                                    {{ $invoice->status }}

                            @endswitch

                        </td>

                        <td>

                            <div class="invoice-aksi">

                                <a
    href="{{ route('order.invoice.show', $invoice->id) }}"
    class="invoice-btn-detail"
>
    Detail
</a>

                                @if (
    $invoice->status === 'belum_dibayar' &&
    (float) $invoice->total_dibayar === 0.0
)

    <a
        href="{{ route('order.invoice.edit', $invoice->id) }}"
        class="invoice-btn-edit"
    >
        Edit
    </a>

@else

    <button
        type="button"
        class="invoice-btn-edit"
        title="Invoice yang sudah menerima pembayaran tidak dapat diedit"
        disabled
    >
        Edit
    </button>

@endif
                                @if (
    $invoice->status === 'belum_dibayar' &&
    (float) $invoice->total_dibayar === 0.0
)

    <button
        type="button"
        class="invoice-btn-hapus"
        data-url="{{ route('order.invoice.destroy', $invoice->id) }}"
        data-nomor="{{ $invoice->nomor_invoice }}"
        data-klien="{{ $invoice->nama_klien }}"
    >
        Hapus
    </button>

@else

    <button
        type="button"
        class="invoice-btn-hapus"
        title="Invoice yang sudah menerima pembayaran tidak dapat dihapus"
        disabled
    >
        Hapus
    </button>

@endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="invoice-empty">

                            Belum ada data Invoice.

                        </td>

                    </tr>

                                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION DAFTAR INVOICE --}}

    @if ($daftarInvoice->hasPages())

        <div class="invoice-pagination">

            {{ $daftarInvoice->links() }}

        </div>

    @endif

@endif

</div>

</div>

@endsection
