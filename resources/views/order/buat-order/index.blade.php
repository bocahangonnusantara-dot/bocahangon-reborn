@extends('layouts.app')

@section('page-title', 'Buat Order')

@section('content')

<div class="buat-order-page">

    {{-- =========================================
         HEADER BUAT ORDER
    ========================================= --}}

    <div class="buat-order-header">

        <div class="buat-order-header-info">

            <h1>Buat Order</h1>

            <p>
                Kelola order pekerjaan Notaris, PPAT, dan Instansi.
            </p>

        </div>

        <a href="{{ route('order') }}"
           class="buat-order-btn-kembali">
            Kembali ke Order
        </a>

    </div>


    {{-- =========================================
         STATISTIK ORDER
    ========================================= --}}

    <div class="buat-order-statistik">

        <div class="buat-order-stat-card">

            <div class="buat-order-stat-label">
                Total Order
            </div>

            <div class="buat-order-stat-number">
                {{ $totalOrder ?? 0 }}
            </div>

            <div class="buat-order-stat-description">
                Seluruh order pekerjaan
            </div>

        </div>


        <div class="buat-order-stat-card">

            <div class="buat-order-stat-label">
                Order Baru
            </div>

            <div class="buat-order-stat-number">
                {{ $orderBaru ?? 0 }}
            </div>

            <div class="buat-order-stat-description">
                Order yang baru diterima
            </div>

        </div>


        <div class="buat-order-stat-card">

            <div class="buat-order-stat-label">
                Dalam Proses
            </div>

            <div class="buat-order-stat-number">
                {{ $dalamProses ?? 0 }}
            </div>

            <div class="buat-order-stat-description">
                Order sedang dikerjakan
            </div>

        </div>


        <div class="buat-order-stat-card">

            <div class="buat-order-stat-label">
                Selesai
            </div>

            <div class="buat-order-stat-number">
                {{ $orderSelesai ?? 0 }}
            </div>

            <div class="buat-order-stat-description">
                Order telah selesai
            </div>

        </div>

    </div>


    {{-- =========================================
         TOOLBAR BUAT ORDER
    ========================================= --}}

    <div class="buat-order-toolbar">

        <form
            method="GET"
            action="{{ route('order.buat-order') }}"
            class="buat-order-filter"
        >

            <select name="bulan" aria-label="Filter bulan">

                <option value="semua"
                    @selected(request('bulan') === 'semua')>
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
                            (string) request('bulan', now()->format('m'))
                            === (string) $angka
                        )
                    >
                        {{ $nama }}
                    </option>

                @endforeach

            </select>


            <select name="tahun" aria-label="Filter tahun">

                @for ($y = now()->year + 1; $y >= 2026; $y--)

                    <option
                        value="{{ $y }}"
                        @selected(
                            (int) request('tahun', now()->year) === $y
                        )
                    >
                        {{ $y }}
                    </option>

                @endfor

            </select>


            <input
                type="search"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari No. Order / Nama Klien..."
                aria-label="Cari order"
            >


            <button
                type="submit"
                class="buat-order-btn-filter"
            >
                Terapkan
            </button>


            <a href="{{ route('order.buat-order') }}"
               class="buat-order-btn-reset">
                Reset
            </a>

        </form>


        <div class="buat-order-toolbar-actions">

            <a
    href="{{ route('order.buat-order.arsip') }}"
    class="buat-order-btn-arsip"
>
    Lihat Arsip
</a>

            <a href="{{ route('order.buat-order.create') }}"
   class="buat-order-btn-tambah">

    + Buat Order

</a>

        </div>

    </div>


    {{-- =========================================
         TABEL DAFTAR ORDER
    ========================================= --}}

    <div class="buat-order-table-wrapper">

        <table class="buat-order-table">

            <thead>

                <tr>
                    <th>No</th>
                    <th>No. Order</th>
                    <th>Tanggal</th>
                    <th>Nama Klien</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

    @forelse ($daftarOrder as $order)

        <tr>

            {{-- NOMOR URUT --}}

            <td>
                {{ $daftarOrder->firstItem() + $loop->index }}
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


            {{-- LAYANAN --}}

            <td>

                <div>
                    {{ $order->nama_layanan ?? '-' }}
                </div>

                @if ($order->jumlah_layanan > 1)

                    <small>
                        + {{ $order->jumlah_layanan - 1 }}
                        layanan lainnya
                    </small>

                @endif

            </td>


            {{-- STATUS ORDER --}}

            <td>

                @switch($order->status)

                    @case('baru')
                        Baru
                        @break

                    @case('dalam_proses')
                        Dalam Proses
                        @break

                    @case('selesai')
                        Selesai
                        @break

                    @default
                        {{ $order->status }}

                @endswitch

            </td>


            

            {{-- AKSI ORDER --}}

<td>

    <div class="buat-order-aksi">

        {{-- DETAIL ORDER --}}

        <a
            href="{{ route('order.buat-order.show', $order->id) }}"
            class="buat-order-btn-detail"
        >
            Detail
        </a>


        {{-- EDIT ORDER --}}

        <a
    href="{{ route('order.buat-order.edit', $order->id) }}"
    class="buat-order-btn-edit"
>
    Edit
</a>


        {{-- HAPUS ORDER --}}

        <button
    type="button"
    class="buat-order-btn-hapus"
    data-id="{{ $order->id }}"
    data-nomor="{{ $order->nomor_order }}"
    data-url="{{ route('order.buat-order.destroy', $order->id) }}"
    data-token="{{ csrf_token() }}"
    @disabled($order->status !== 'baru')
>
    Hapus
</button>

    </div>

</td>

        </tr>

    @empty

        <tr>

            <td colspan="7"
                class="buat-order-empty">

                @if ($pencarian !== '')
                    Data order yang dicari tidak ditemukan.
                @else
                    Belum ada data order pekerjaan.
                @endif

            </td>

        </tr>

    @endforelse

</tbody>

                </table>

    </div>


    {{-- =========================================
         PAGINATION DAFTAR ORDER
    ========================================= --}}

    @if ($daftarOrder->hasPages())

        <div class="buat-order-pagination">

            {{ $daftarOrder->links() }}

        </div>

    @endif

</div>

@endsection