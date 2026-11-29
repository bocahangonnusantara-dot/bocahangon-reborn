@extends('layouts.app')

@section('page-title', 'Arsip Invoice')

@section('content')

<div class="invoice-page">

    {{-- =========================================
         01. HEADER ARSIP INVOICE
    ========================================= --}}

    <div class="invoice-header">

        <div class="invoice-header-info">

            <h1>Arsip Invoice</h1>

            <p>
                Kelola invoice yang telah diarsipkan.
            </p>

        </div>

        <a
            href="{{ route('order.invoice', [
                'tab' => 'invoice'
            ]) }}"
            class="invoice-btn-kembali"
        >
            Kembali ke Invoice
        </a>

    </div>


    {{-- =========================================
         02. STATISTIK ARSIP
    ========================================= --}}

    <div class="invoice-statistik">

        <div class="invoice-stat-card">

            <div class="invoice-stat-label">
                Total Arsip
            </div>

            <div class="invoice-stat-number">
                {{ $totalArsip }}
            </div>

            <div class="invoice-stat-description">
                Seluruh invoice yang diarsipkan
            </div>

        </div>

    </div>


    {{-- =========================================
         03. PENCARIAN ARSIP INVOICE
    ========================================= --}}

    <div class="invoice-toolbar">

        <form
            method="GET"
            action="{{ route('order.invoice.arsip') }}"
            class="invoice-filter"
        >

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

                    <circle
                        cx="11"
                        cy="11"
                        r="8"
                    ></circle>

                    <path
                        d="m21 21-4.35-4.35"
                    ></path>

                </svg>

                <input
                    type="search"
                    name="cari"
                    class="invoice-search-input"
                    value="{{ $pencarian }}"
                    placeholder="Cari No. Invoice / No. Order / Nama Klien..."
                    aria-label="Pencarian arsip invoice"
                >

            </div>


            <button
                type="submit"
                class="invoice-btn-filter"
            >
                Cari
            </button>


            <a
                href="{{ route('order.invoice.arsip') }}"
                class="invoice-btn-reset"
            >
                Reset
            </a>

        </form>

    </div>


    {{-- =========================================
         04. TABEL ARSIP INVOICE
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

                    <th>Tanggal Dihapus</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

                @forelse ($daftarArsip as $invoice)

                    <tr>

                        {{-- NOMOR URUT --}}

                        <td>

                            {{ $daftarArsip->firstItem()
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


                        {{-- NOMOR ORDER --}}

                        <td>

                            {{ $invoice->nomor_order ?? '-' }}

                        </td>


                        {{-- NAMA KLIEN --}}

                        <td>

                            {{ $invoice->nama_klien ?? '-' }}

                        </td>


                        {{-- TOTAL TAGIHAN --}}

                        <td class="invoice-nominal">

                            {{ number_format(
                                $invoice->total_tagihan,
                                0,
                                ',',
                                '.'
                            ) }}

                        </td>


                        {{-- TANGGAL DIHAPUS --}}

                        <td>

                            {{ \Carbon\Carbon::parse(
                                $invoice->deleted_at
                            )->format('d-m-Y') }}

                        </td>


                        {{-- AKSI --}}

                        <td>

                            <div class="invoice-aksi">

                                <button
    type="button"
    class="invoice-btn-detail invoice-btn-restore"
    data-id="{{ $invoice->id }}"
    data-url="{{ route('order.invoice.restore', $invoice->id) }}"
    data-nomor="{{ $invoice->nomor_invoice }}"
    data-klien="{{ $invoice->nama_klien }}"
>
    Pulihkan
</button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="invoice-empty"
                        >

                            @if ($pencarian !== '')

                                Data arsip invoice tidak ditemukan.

                            @else

                                Belum ada invoice yang diarsipkan.

                            @endif

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- =========================================
         05. PAGINATION
    ========================================= --}}

    @if ($daftarArsip->hasPages())

        <div class="invoice-pagination">

            {{ $daftarArsip->links() }}

        </div>

    @endif

</div>

@endsection