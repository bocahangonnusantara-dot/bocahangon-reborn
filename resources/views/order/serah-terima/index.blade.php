
@extends('layouts.app')

@section('page-title', 'Serah Terima')

@section('content')

<div class="serah-terima-page">

    {{-- =========================================
         HEADER DASHBOARD
    ========================================= --}}

    <div class="serah-terima-header">

        <div class="serah-terima-header-info">

            <h1>Serah Terima</h1>

            <p>
                Kelola penyerahan dokumen kepada Klien
                untuk pekerjaan Notaris, PPAT, dan Instansi.
            </p>

        </div>

        <div class="serah-terima-header-actions">

            <a href="{{ route('order') }}"
               class="serah-terima-btn-kembali">

                Kembali ke Order

            </a>

            <a href="{{ route('order.serah-terima.create') }}"
   class="serah-terima-btn-buat">

    + Buat Serah Terima

</a>

        </div>

    </div>


    {{-- =========================================
         STATISTIK SERAH TERIMA
    ========================================= --}}

    <div class="serah-terima-statistik">

        <div class="serah-terima-stat-card">

            <div class="serah-terima-stat-label">
                Total Serah Terima
            </div>

            <div class="serah-terima-stat-number">
                {{ number_format($totalSerahTerima, 0, ',', '.') }}
            </div>

            <div class="serah-terima-stat-description">
                Seluruh Serah Terima tercatat
            </div>

        </div>


        <div class="serah-terima-stat-card">

            <div class="serah-terima-stat-label">
                Total Dokumen Diserahkan
            </div>

            <div class="serah-terima-stat-number">
                {{ number_format($totalDokumenDiserahkan, 0, ',', '.') }}
            </div>

            <div class="serah-terima-stat-description">
                Seluruh item dokumen diserahkan
            </div>

        </div>


        <div class="serah-terima-stat-card">

            <div class="serah-terima-stat-label">
                Dokumen Dikembalikan
            </div>

            <div class="serah-terima-stat-number">
                {{ number_format($totalDokumenDikembalikan, 0, ',', '.') }}
            </div>

            <div class="serah-terima-stat-description">
                Item dokumen dari Tanda Terima
            </div>

        </div>


        <div class="serah-terima-stat-card">

            <div class="serah-terima-stat-label">
                Dokumen Hasil Pekerjaan
            </div>

            <div class="serah-terima-stat-number">
                {{ number_format($totalDokumenHasilPekerjaan, 0, ',', '.') }}
            </div>

            <div class="serah-terima-stat-description">
                Item dokumen hasil pekerjaan
            </div>

        </div>

    </div>


    {{-- =========================================
         JUDUL DAFTAR
    ========================================= --}}

    <div class="serah-terima-list-header">

        <h2>Daftar Serah Terima</h2>

        <span id="serahTerimaListCount"
      class="serah-terima-list-count">

    {{ $daftarSerahTerima->total() }} Data

</span>

    </div>


    {{-- =========================================
         TOOLBAR FILTER
    ========================================= --}}

    <form id="serahTerimaFilterForm"
          class="serah-terima-toolbar"
          method="GET"
          action="{{ route('order.serah-terima') }}">

        {{-- FILTER BULAN --}}

        <select name="bulan"
                id="serahTerimaFilterBulan"
                class="serah-terima-filter-select"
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
                id="serahTerimaFilterTahun"
                class="serah-terima-filter-select"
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

        <div class="serah-terima-search-wrapper">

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
                   id="serahTerimaSearchInput"
                   class="serah-terima-search-input"
                   value="{{ $pencarian }}"
                   placeholder="Cari No. Serah Terima / No. Order / Nama Klien..."
                   aria-label="Pencarian Serah Terima"
                   maxlength="150"
                   autocomplete="off">

        </div>


        {{-- TOMBOL TERAPKAN --}}

        <button type="submit"
        id="serahTerimaBtnTerapkan"
        class="serah-terima-btn-terapkan">

    Terapkan

</button>


        {{-- TOMBOL RESET --}}

        <a href="{{ route('order.serah-terima') }}"
   id="serahTerimaBtnReset"
   class="serah-terima-btn-reset">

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
         TABEL DAFTAR SERAH TERIMA
    ========================================= --}}

    <div id="serahTerimaDashboardResults">

        <div class="serah-terima-table-wrapper">

            <table class="serah-terima-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>No. Serah Terima</th>
                        <th>Tanggal</th>
                        <th>No. Order</th>
                        <th>Nama Klien</th>
                        <th>Penerima</th>
                        <th>Jumlah Dokumen</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($daftarSerahTerima as $serahTerima)

                        <tr>

                            <td>
                                {{ $daftarSerahTerima->firstItem()
                                    + $loop->index }}
                            </td>

                            <td>
                                {{ $serahTerima->nomor_serah_terima }}
                            </td>

                            <td>
                                {{ $serahTerima->tanggal_serah_terima
                                    ->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $serahTerima->orderPekerjaan
                                    ?->nomor_order ?? '—' }}
                            </td>

                            <td>
                                {{ $serahTerima->nama_klien }}
                            </td>

                            <td>{{ $serahTerima->diterima_oleh }}</td>
                            <td class="serah-terima-jumlah">
                                {{ $serahTerima->dokumen_count }}
                            </td>

                            <td>

                                <div class="serah-terima-aksi">

                                    <a href="{{ route('order.serah-terima.show', $serahTerima->id) }}" class="serah-terima-btn-detail">
    Detail
</a>

                                    <a href="{{ route('order.serah-terima.edit', $serahTerima->id) }}" class="serah-terima-btn-edit">Edit</a>

                                    <button
    type="button"
    class="serah-terima-btn-hapus"

    data-id="{{ $serahTerima->id }}"

    data-nomor="{{ $serahTerima->nomor_serah_terima }}"

    data-nama-klien="{{ $serahTerima->nama_klien }}"

    data-jumlah-dokumen="{{ $serahTerima->dokumen_count }}"

    data-versi-data="{{ $versiDataSerahTerima[$serahTerima->id] ?? '' }}"

    data-url="{{ route('order.serah-terima.destroy', $serahTerima->id) }}"

    @disabled(empty($versiDataSerahTerima[$serahTerima->id]))
>
    Hapus
</button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="serah-terima-empty">

                                Belum ada data Serah Terima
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

        <div class="serah-terima-pagination">

            <div class="serah-terima-pagination-info">

                Menampilkan
                {{ $daftarSerahTerima->firstItem() ?? 0 }}
                –
                {{ $daftarSerahTerima->lastItem() ?? 0 }}
                dari
                {{ $daftarSerahTerima->total() }}
                data Serah Terima.

            </div>

            @if ($daftarSerahTerima->hasPages())

                {{ $daftarSerahTerima->links() }}

            @endif

        </div>

    </div>

</div>

@endsection
