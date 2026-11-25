
@extends('layouts.app')

@section('page-title', 'Arsip Estimasi Biaya')

@section('content')

<div class="estimasi-page">

    {{-- =========================================
         HEADER ARSIP ESTIMASI BIAYA
    ========================================= --}}

    <div class="layanan-header estimasi-header">

        <div class="estimasi-header-info">

            <h1>Arsip Estimasi Biaya</h1>

            <p>
                Daftar estimasi biaya yang telah
                dihapus sementara dan dapat dipulihkan.
            </p>

        </div>

        <a href="{{ route('order.estimasi-biaya') }}"
           class="estimasi-btn-kembali">
            Kembali ke Estimasi
        </a>

    </div>


    {{-- =========================================
         TOOLBAR ARSIP
    ========================================= --}}

    <form
        method="GET"
        action="{{ route('order.estimasi-biaya.arsip') }}"
        class="estimasi-toolbar"
    >

        <input
            type="search"
            name="cari"
            value="{{ $pencarian }}"
            placeholder="Cari No. Estimasi / Nama Klien..."
            aria-label="Cari arsip estimasi biaya"
        >

        <button type="submit" class="estimasi-btn-tambah">
            Cari Arsip
        </button>

    </form>


    {{-- =========================================
         TABEL ARSIP ESTIMASI BIAYA
    ========================================= --}}

    <div class="estimasi-table-wrapper">

        <table class="estimasi-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Estimasi</th>
                    <th>Tanggal Estimasi</th>
                    <th>Nama Klien</th>
                    <th>Total Estimasi</th>
                    <th>Tanggal Dihapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($daftarArsip as $estimasi)

                    <tr>

                        <td>
                            {{ $daftarArsip->firstItem() + $loop->index }}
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
                            Rp {{ number_format($estimasi->total_estimasi, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($estimasi->deleted_at)->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            <div class="estimasi-aksi">

                                <button
    type="button"
    class="estimasi-btn-pulihkan"
    data-url="{{ route('order.estimasi-biaya.restore', $estimasi->id) }}"
    data-nomor="{{ $estimasi->nomor_estimasi }}"
>
    Pulihkan
</button>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada estimasi biaya dalam arsip.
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

        <div class="estimasi-pagination">
            {{ $daftarArsip->links() }}
        </div>

    @endif

</div>

@endsection
