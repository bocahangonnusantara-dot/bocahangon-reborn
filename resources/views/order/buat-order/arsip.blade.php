@extends('layouts.app')

@section('page-title', 'Arsip Order Pekerjaan')

@section('content')

<div class="buat-order-page buat-order-arsip-page">

    {{-- =========================================
         HEADER ARSIP ORDER
    ========================================= --}}

    <div class="buat-order-header">

        <div class="buat-order-header-info">

            <h1>Arsip Order Pekerjaan</h1>

            <p>
                Kelola order pekerjaan yang telah diarsipkan.
            </p>

        </div>

        <a href="{{ route('order.buat-order') }}"
           class="buat-order-btn-kembali">

            Kembali ke Buat Order

        </a>

    </div>


    {{-- =========================================
         STATISTIK ARSIP
    ========================================= --}}

    <div class="buat-order-statistik">

        <div class="buat-order-stat-card">

            <div class="buat-order-stat-label">
                Total Arsip
            </div>

            <div class="buat-order-stat-number">
                {{ $totalArsip }}
            </div>

            <div class="buat-order-stat-description">
                Seluruh order yang diarsipkan
            </div>

        </div>

    </div>


    {{-- =========================================
         PENCARIAN ARSIP
    ========================================= --}}

    <div class="buat-order-toolbar">

        <form
            method="GET"
            action="{{ route('order.buat-order.arsip') }}"
            class="buat-order-filter"
        >

            <input
                type="search"
                name="cari"
                value="{{ $pencarian }}"
                placeholder="Cari No. Order / Nama Klien..."
                aria-label="Cari arsip order"
            >

            <button
                type="submit"
                class="buat-order-btn-filter"
            >
                Cari
            </button>

            <a
                href="{{ route('order.buat-order.arsip') }}"
                class="buat-order-btn-reset"
            >
                Reset
            </a>

        </form>

    </div>


    {{-- =========================================
         TABEL ARSIP ORDER
    ========================================= --}}

    <div class="buat-order-table-wrapper">

        <table class="buat-order-table">

            <thead>

                <tr>
                    <th>No</th>
                    <th>No. Order</th>
                    <th>Tanggal Order</th>
                    <th>Nama Klien</th>
                    <th>Total Biaya</th>
                    <th>Tanggal Dihapus</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($daftarArsip as $order)

                    <tr>

                        <td>
                            {{ $daftarArsip->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $order->nomor_order }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $order->tanggal_order
                            )->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $order->nama_klien ?? '-' }}
                        </td>

                        <td class="buat-order-arsip-nominal">

                            Rp {{ number_format(
                                $order->total_biaya,
                                0,
                                ',',
                                '.'
                            ) }}

                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $order->deleted_at
                            )->format('d-m-Y') }}
                        </td>

                        <td>

                            <div class="buat-order-aksi">

                                <button
    type="button"
    class="buat-order-btn-pulihkan"
    data-id="{{ $order->id }}"
    data-nomor="{{ $order->nomor_order }}"
    data-url="{{ route(
        'order.buat-order.restore',
        $order->id
    ) }}"
    data-token="{{ csrf_token() }}"
>
    Pulihkan
</button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="7"
                            class="buat-order-empty"
                        >

                            @if ($pencarian !== '')

                                Data arsip yang dicari tidak ditemukan.

                            @else

                                Belum ada order pekerjaan yang diarsipkan.

                            @endif

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- =========================================
         PAGINATION ARSIP
    ========================================= --}}

    @if ($daftarArsip->hasPages())

        <div class="buat-order-pagination">

            {{ $daftarArsip->links() }}

        </div>

    @endif

</div>

@endsection