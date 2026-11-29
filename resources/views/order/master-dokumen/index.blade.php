@extends('layouts.app')

@section('page-title', 'Master Dokumen')

@section('content')

<div class="master-dokumen-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================= --}}

    <div class="md-header">

        <div class="md-header-info">

            <h1>Master Dokumen</h1>

            <p>
                Pengelolaan referensi dokumen untuk
                Tanda Terima dan Serah Terima.
            </p>

        </div>

        <div class="md-header-actions">

            <a href="{{ route('order.master-dokumen.create') }}"
               class="md-btn-tambah">

                + Tambah Master Dokumen

            </a>

            <a href="{{ url('/order') }}"
               class="md-btn-kembali">

                Kembali ke Order

            </a>

        </div>

    </div>


    {{-- =========================================
         02. NOTIFIKASI
    ========================================= --}}

    @if(session('success'))

        <div class="md-alert-success" role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================
         03. DAFTAR MASTER DOKUMEN
    ========================================= --}}

    <div class="md-card">

        <div class="md-card-header">

            <h2>Daftar Master Dokumen</h2>

            <span id="masterDokumenListCount"
                  class="md-list-count">

                {{ number_format($daftarDokumen->total(), 0, ',', '.') }}
                Dokumen

            </span>

        </div>


        {{-- =========================================
             04. PENCARIAN
        ========================================= --}}

        <form id="masterDokumenFilterForm"
              method="GET"
              action="{{ route('order.master-dokumen') }}"
              class="md-filter-form">

            <div class="md-search-wrapper">

                <input type="search"
                       id="masterDokumenSearchInput"
                       name="cari"
                       value="{{ $cari }}"
                       maxlength="255"
                       placeholder="Cari nama atau singkatan dokumen..."
                       aria-label="Cari Master Dokumen"
                       autocomplete="off">

            </div>

            <button type="submit"
                    id="masterDokumenBtnCari"
                    class="md-btn-cari">

                Cari

            </button>

            <a href="{{ route('order.master-dokumen') }}"
               id="masterDokumenBtnReset"
               class="md-btn-reset">

                Reset

            </a>

        </form>


        {{-- =========================================
             05. HASIL DAFTAR DOKUMEN
        ========================================= --}}

        <div id="masterDokumenResults"
             class="md-results">

            <div class="md-table-wrapper">

                <table class="md-table">

                    <thead>

                        <tr>

                            <th class="md-col-no">
                                No
                            </th>

                            <th class="md-col-nama">
                                Nama Dokumen
                            </th>

                            <th class="md-col-singkatan">
                                Singkatan
                            </th>

                            <th class="md-col-satuan">
                                Satuan
                            </th>

                            <th class="md-col-aksi">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($daftarDokumen as $dokumen)

                            <tr>

                                <td class="md-col-no">

                                    {{ $daftarDokumen->firstItem() + $loop->index }}

                                </td>

                                <td class="md-col-nama">

                                    {{ $dokumen->nama_dokumen }}

                                </td>

                                <td class="md-col-singkatan">

                                    {{ $dokumen->singkatan ?: '—' }}

                                </td>

                                <td class="md-col-satuan">

                                    {{ $daftarSatuan[$dokumen->satuan_default] ?? $dokumen->satuan_default }}

                                </td>

                                <td class="md-col-aksi">

                                    <a href="{{ route('order.master-dokumen.edit', $dokumen->id) }}"
                                       class="md-btn-edit">

                                        Edit

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="md-empty">

                                    @if($cari !== '')

                                        Dokumen yang Anda cari tidak ditemukan.

                                    @else

                                        Belum ada Master Dokumen.

                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- =========================================
                 06. PAGINATION
            ========================================= --}}

            <div class="md-pagination">

                <div class="md-pagination-info">

                    @if($daftarDokumen->total() > 0)

                        Menampilkan
                        {{ $daftarDokumen->firstItem() }}
                        –
                        {{ $daftarDokumen->lastItem() }}
                        dari
                        {{ number_format($daftarDokumen->total(), 0, ',', '.') }}
                        dokumen

                    @else

                        Menampilkan 0 dokumen

                    @endif

                </div>

                @if($daftarDokumen->hasPages())

                    <nav class="md-pagination-links"
                         aria-label="Halaman Master Dokumen">

                        {{-- HALAMAN SEBELUMNYA --}}

                        @if($daftarDokumen->onFirstPage())

                            <span class="md-page-disabled">
                                &lsaquo;
                            </span>

                        @else

                            <a href="{{ $daftarDokumen->previousPageUrl() }}"
                               class="md-page-link"
                               aria-label="Halaman sebelumnya">

                                &lsaquo;

                            </a>

                        @endif


                        {{-- NOMOR HALAMAN --}}

                        @php

                            $halamanAktif = $daftarDokumen->currentPage();

                            $halamanTerakhir = $daftarDokumen->lastPage();

                            $halamanAwal = max(1, $halamanAktif - 2);

                            $halamanAkhir = min(
                                $halamanTerakhir,
                                $halamanAktif + 2
                            );

                        @endphp

                        @if($halamanAwal > 1)

                            <a href="{{ $daftarDokumen->url(1) }}"
                               class="md-page-link">

                                1

                            </a>

                            @if($halamanAwal > 2)

                                <span class="md-page-dots">
                                    ...
                                </span>

                            @endif

                        @endif

                        @for($halaman = $halamanAwal; $halaman <= $halamanAkhir; $halaman++)

                            @if($halaman === $halamanAktif)

                                <span class="md-page-active"
                                      aria-current="page">

                                    {{ $halaman }}

                                </span>

                            @else

                                <a href="{{ $daftarDokumen->url($halaman) }}"
                                   class="md-page-link">

                                    {{ $halaman }}

                                </a>

                            @endif

                        @endfor

                        @if($halamanAkhir < $halamanTerakhir)

                            @if($halamanAkhir < $halamanTerakhir - 1)

                                <span class="md-page-dots">
                                    ...
                                </span>

                            @endif

                            <a href="{{ $daftarDokumen->url($halamanTerakhir) }}"
                               class="md-page-link">

                                {{ $halamanTerakhir }}

                            </a>

                        @endif


                        {{-- HALAMAN BERIKUTNYA --}}

                        @if($daftarDokumen->hasMorePages())

                            <a href="{{ $daftarDokumen->nextPageUrl() }}"
                               class="md-page-link"
                               aria-label="Halaman berikutnya">

                                &rsaquo;

                            </a>

                        @else

                            <span class="md-page-disabled">
                                &rsaquo;
                            </span>

                        @endif

                    </nav>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection