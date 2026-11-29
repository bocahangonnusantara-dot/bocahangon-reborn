
@extends('layouts.app')

@section('page-title', 'Tanda Terima')

@section('content')

<div class="tanda-terima-page">

    {{-- =========================================
         HEADER DASHBOARD
    ========================================= --}}

    <div class="tanda-terima-header">

        <div class="tanda-terima-header-info">

            <h1>Tanda Terima</h1>

            <p>
                Kelola penerimaan dokumen Klien
                untuk pekerjaan Notaris, PPAT, dan Instansi.
            </p>

        </div>

        <div class="tanda-terima-header-actions">

            <a href="{{ route('order') }}"
               class="tanda-terima-btn-kembali">

                Kembali ke Order

            </a>

            <a href="{{ route('order.tanda-terima.create') }}"
   class="tanda-terima-btn-buat">

    + Buat Tanda Terima

</a>

        </div>

    </div>


    {{-- =========================================
         STATISTIK TANDA TERIMA
    ========================================= --}}

    <div class="tanda-terima-statistik">

        <div class="tanda-terima-stat-card">

            <div class="tanda-terima-stat-label">
                Total Tanda Terima
            </div>

            <div class="tanda-terima-stat-number">
                {{ number_format($totalTandaTerima, 0, ',', '.') }}
            </div>

            <div class="tanda-terima-stat-description">
                Seluruh Tanda Terima tercatat
            </div>

        </div>


        <div class="tanda-terima-stat-card">

            <div class="tanda-terima-stat-label">
                Total Dokumen Diterima
            </div>

            <div class="tanda-terima-stat-number">
                {{ number_format($totalDokumenDiterima, 0, ',', '.') }}
            </div>

            <div class="tanda-terima-stat-description">
                Seluruh item dokumen diterima
            </div>

        </div>


        <div class="tanda-terima-stat-card">

            <div class="tanda-terima-stat-label">
                Dokumen Dalam Penguasaan
            </div>

            <div class="tanda-terima-stat-number">
                {{ $totalDokumenDalamPenguasaan === null
                    ? '—'
                    : number_format(
                        $totalDokumenDalamPenguasaan,
                        0, ',', '.'
                    ) }}
            </div>

            <div class="tanda-terima-stat-description">
                {{ $totalDokumenDalamPenguasaan === null
                    ? 'Menunggu integrasi Serah Terima'
                    : 'Dokumen masih berada di kantor' }}
            </div>

        </div>


        <div class="tanda-terima-stat-card">

            <div class="tanda-terima-stat-label">
                Dokumen Diserahkan
            </div>

            <div class="tanda-terima-stat-number">
                {{ $totalDokumenDiserahkan === null
                    ? '—'
                    : number_format(
                        $totalDokumenDiserahkan,
                        0, ',', '.'
                    ) }}
            </div>

            <div class="tanda-terima-stat-description">
                {{ $totalDokumenDiserahkan === null
                    ? 'Menunggu integrasi Serah Terima'
                    : 'Dokumen telah diserahkan' }}
            </div>

        </div>

    </div>


    {{-- =========================================
         JUDUL DAFTAR
    ========================================= --}}

    <div class="tanda-terima-list-header">

        <h2>Daftar Tanda Terima</h2>

        <span id="tandaTerimaListCount"
      class="tanda-terima-list-count">

    {{ $daftarTandaTerima->total() }} Data

</span>

    </div>


    {{-- =========================================
         TOOLBAR FILTER
    ========================================= --}}

    <form id="tandaTerimaFilterForm"
          class="tanda-terima-toolbar"
          method="GET"
          action="{{ route('order.tanda-terima') }}">

        {{-- FILTER BULAN --}}

        <select name="bulan"
                id="tandaTerimaFilterBulan"
                class="tanda-terima-filter-select"
                aria-label="Filter bulan">

            @foreach ($daftarBulan as $nilai => $nama)

                <option value="{{ $nilai }}"
                    @selected((string) $bulan === (string) $nilai)>

                    {{ $nama }}

                </option>

            @endforeach

        </select>


        {{-- FILTER TAHUN --}}

        <select name="tahun"
                id="tandaTerimaFilterTahun"
                class="tanda-terima-filter-select"
                aria-label="Filter tahun">

            @foreach ($daftarTahun as $itemTahun)

                <option value="{{ $itemTahun }}"
                    @selected((string) $tahun === (string) $itemTahun)>

                    {{ $itemTahun === 'semua'
                        ? 'Semua Tahun'
                        : $itemTahun }}

                </option>

            @endforeach

        </select>


        {{-- PENCARIAN --}}

        <div class="tanda-terima-search-wrapper">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18"
                 height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <circle cx="11" cy="11" r="8"></circle>

                <path d="m21 21-4.35-4.35"></path>

            </svg>

            <input type="search"
                   name="cari"
                   id="tandaTerimaSearchInput"
                   class="tanda-terima-search-input"
                   value="{{ $pencarian }}"
                   placeholder="Cari No. Tanda Terima / No. Order / Nama Klien..."
                   aria-label="Pencarian Tanda Terima"
                   maxlength="150"
                   autocomplete="off">

        </div>


        {{-- TOMBOL TERAPKAN --}}

        <button type="submit"
        id="tandaTerimaBtnTerapkan"
        class="tanda-terima-btn-terapkan">

    Terapkan

</button>


        {{-- TOMBOL RESET --}}

        <a href="{{ route('order.tanda-terima') }}"
   id="tandaTerimaBtnReset"
   class="tanda-terima-btn-reset">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="16"
                 height="16"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M3 12a9 9 0 1 0 9-9"></path>

                <path d="M3 3v9h9"></path>

            </svg>

            Reset

        </a>

    </form>


    {{-- =========================================
         TABEL DAFTAR TANDA TERIMA
    ========================================= --}}

    <div id="tandaTerimaDashboardResults">

        <div class="tanda-terima-table-wrapper">

            <table class="tanda-terima-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>No. Tanda Terima</th>
                        <th>Tanggal</th>
                        <th>No. Order</th>
                        <th>Nama Klien</th>
                        <th>Jumlah Dokumen</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($daftarTandaTerima as $tandaTerima)

                        <tr>

                            <td>
                                {{ $daftarTandaTerima->firstItem()
                                    + $loop->index }}
                            </td>

                            <td>
                                {{ $tandaTerima->nomor_tanda_terima }}
                            </td>

                            <td>
                                {{ $tandaTerima->tanggal_tanda_terima
                                    ->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $tandaTerima->orderPekerjaan
                                    ?->nomor_order ?? '—' }}
                            </td>

                            <td>
                                {{ $tandaTerima->nama_klien }}
                            </td>

                            <td class="tanda-terima-jumlah">
                                {{ $tandaTerima->dokumen_count }}
                            </td>

                            <td>

                                <div class="tanda-terima-aksi">

                                    <a href="{{ route('order.tanda-terima.show', $tandaTerima->id) }}"
   class="tanda-terima-btn-detail">
    Detail
</a>

                                    <a href="{{ route('order.tanda-terima.edit', $tandaTerima->id) }}"
   class="tanda-terima-btn-edit">
    Edit
</a>

                                    <button
    type="button"
    class="tanda-terima-btn-hapus"

    data-id="{{ $tandaTerima->id }}"

    data-nomor="{{ $tandaTerima->nomor_tanda_terima }}"

    data-nama-klien="{{ $tandaTerima->nama_klien }}"

    data-jumlah-dokumen="{{ $tandaTerima->dokumen_count }}"

    data-versi-data="{{ $versiDataTandaTerima[$tandaTerima->id] ?? '' }}"

    data-url="{{ route('order.tanda-terima.destroy', $tandaTerima->id) }}"

    @disabled(empty($versiDataTandaTerima[$tandaTerima->id]))
>
    Hapus
</button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="tanda-terima-empty">

                                Belum ada data Tanda Terima
                                sesuai filter.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =========================================
             PAGINATION
        ========================================= --}}

        <div class="tanda-terima-pagination">

            <div class="tanda-terima-pagination-info">

                Menampilkan
                {{ $daftarTandaTerima->firstItem() ?? 0 }}
                –
                {{ $daftarTandaTerima->lastItem() ?? 0 }}
                dari
                {{ $daftarTandaTerima->total() }}
                data Tanda Terima.

            </div>

            @if ($daftarTandaTerima->hasPages())

                {{ $daftarTandaTerima->links() }}

            @endif

        </div>

    </div>

</div>

@endsection
