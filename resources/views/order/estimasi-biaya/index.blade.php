
@extends('layouts.app')

@section('page-title', 'Estimasi Biaya')

@section('content')

<div class="estimasi-page">

    {{-- =========================================
         HEADER ESTIMASI BIAYA
    ========================================= --}}

    <div class="layanan-header estimasi-header">

        <div class="estimasi-header-info">

            <h1>Estimasi Biaya</h1>

            <p>
                Kelola data estimasi biaya layanan
                Notaris, PPAT, dan Instansi.
            </p>

        </div>

        <a href="{{ route('order') }}"
           class="estimasi-btn-kembali">
            Kembali ke Order
        </a>

    </div>


    {{-- =========================================
         RINGKASAN ESTIMASI BIAYA
    ========================================= --}}

    <div class="estimasi-statistik">

        <div class="estimasi-stat-card">

            <div class="estimasi-stat-label">
                Total Estimasi
            </div>

            <div class="estimasi-stat-number">
                {{ $totalEstimasi ?? 0 }}
            </div>

            <div class="estimasi-stat-description">
                Seluruh estimasi biaya
            </div>

        </div>


        <div class="estimasi-stat-card">

            <div class="estimasi-stat-label">
                Menunggu Konfirmasi
            </div>

            <div class="estimasi-stat-number">
                {{ $menungguKonfirmasi ?? 0 }}
            </div>

            <div class="estimasi-stat-description">
                Menunggu keputusan klien
            </div>

        </div>


        <div class="estimasi-stat-card">

            <div class="estimasi-stat-label">
                Disetujui
            </div>

            <div class="estimasi-stat-number">
                {{ $disetujui ?? 0 }}
            </div>

            <div class="estimasi-stat-description">
                Estimasi disetujui klien
            </div>

        </div>


        <div class="estimasi-stat-card">

            <div class="estimasi-stat-label">
                Tidak Dilanjutkan
            </div>

            <div class="estimasi-stat-number">
                {{ $tidakDilanjutkan ?? 0 }}
            </div>

            <div class="estimasi-stat-description">
                Estimasi tidak dilanjutkan
            </div>

        </div>

    </div>


   
{{-- =========================================
     TOOLBAR ESTIMASI BIAYA
========================================= --}}

<div class="estimasi-toolbar">

   

<form
    method="GET"
    action="{{ route('order.estimasi-biaya') }}"
    class="estimasi-form-pencarian estimasi-form-filter"
>
    <select name="bulan" aria-label="Filter bulan estimasi">
        <option value="semua" @selected($bulan === 'semua')>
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
                @selected((int) $bulan === (int) $angka && $bulan !== 'semua')
            >
                {{ $nama }}
            </option>
        @endforeach
    </select>

    <select name="tahun" aria-label="Filter tahun estimasi">
        @for ($y = (int) now()->year + 1; $y >= 2026; $y--)
            <option value="{{ $y }}" @selected((int) $tahun === $y)>
                {{ $y }}
            </option>
        @endfor
    </select>

    <input
        type="search"
        name="cari"
        value="{{ $pencarian ?? '' }}"
        placeholder="Cari No. Estimasi / Nama Klien..."
        aria-label="Cari estimasi biaya"
    >

    <button type="submit" class="estimasi-btn-filter">
    Terapkan
</button>

<a
    href="{{ route('order.estimasi-biaya') }}"
    class="estimasi-btn-reset-filter"
    title="Kembali ke bulan berjalan"
>
    Reset
</a>
</form>



    <div class="estimasi-toolbar-actions">

        <a href="{{ route('order.estimasi-biaya.arsip') }}"
           class="estimasi-btn-kembali">
            Lihat Arsip
        </a>

        <a href="{{ route('order.estimasi-biaya.create') }}"
           class="estimasi-btn-tambah">
            + Tambah Estimasi
        </a>

    </div>

</div>

    {{-- =========================================
         TABEL DATA ESTIMASI BIAYA
    ========================================= --}}

    <div class="estimasi-table-wrapper">

        <table class="estimasi-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Estimasi</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Layanan</th>
                    <th class="estimasi-kolom-nominal">Estimasi (Rp)</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

    @forelse ($daftarEstimasi as $estimasi)

        <tr>
            <td>
                {{ $daftarEstimasi->firstItem() + $loop->index }}
            </td>

            <td>
                {{ $estimasi->nomor_estimasi }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($estimasi->tanggal_estimasi)->format('d-m-Y') }}
            </td>

            <td>
                {{ $estimasi->nama_klien ?: '-' }}
            </td>

            <td>
                {{ $estimasi->nama_layanan ?: '-' }}
            </td>

            <td class="estimasi-kolom-nominal">
    {{ number_format($estimasi->total_estimasi, 0, ',', '.') }}
</td>

            <td>
                @switch($estimasi->status)

                    @case('menunggu_konfirmasi')
                        Menunggu Konfirmasi
                        @break

                    @case('disetujui')
                        Disetujui
                        @break

                    @case('tidak_dilanjutkan')
                        Tidak Dilanjutkan
                        @break

                    @default
                        {{ ucwords(str_replace('_', ' ', $estimasi->status)) }}

                @endswitch
            </td>

            



<td>
    <div class="estimasi-aksi">
        <a href="{{ route('order.estimasi-biaya.show', $estimasi->id) }}"
           class="estimasi-btn-detail">
            Detail
        </a>

        
@if ($estimasi->status === 'menunggu_konfirmasi')

    <a href="{{ route('order.estimasi-biaya.edit', $estimasi->id) }}"
       class="estimasi-btn-edit">
        Edit
    </a>

@elseif ($estimasi->status === 'disetujui')

    @if ($estimasi->order_id)

        @if ($estimasi->order_deleted_at)

            <button
                type="button"
                class="estimasi-btn-tindak-lanjut-tabel"
                disabled
            >
                Order Diarsipkan
            </button>

        @else

            <a
                href="{{ route('order.buat-order.show', $estimasi->order_id) }}"
                class="estimasi-btn-tindak-lanjut-tabel"
                title="{{ $estimasi->nomor_order }}"
            >
                Lihat Order
            </a>

        @endif

    @else

        <a
            href="{{ route('order.buat-order.create', ['estimasi_id' => $estimasi->id]) }}"
            class="estimasi-btn-tindak-lanjut-tabel"
        >
            Tindak Lanjut
        </a>

    @endif

@endif


        <button
            type="button"
            class="estimasi-btn-hapus"
            data-url="{{ route('order.estimasi-biaya.destroy', $estimasi->id) }}"
            data-nomor="{{ $estimasi->nomor_estimasi }}"
        >
            Hapus
        </button>
    </div>
</td>




        </tr>

    @empty

        <tr>
            <td colspan="8" class="text-center">
                Belum ada data estimasi biaya.
            </td>
        </tr>

    @endforelse

    

</tbody>

</table>

    </div>

</div>

@endsection
