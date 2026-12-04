@extends('layouts.app')

@section('page-title', 'Data Hutang')

@section('content')

@php

    $rupiah = static fn ($nilai) =>
        'Rp ' . number_format($nilai ?? 0, 0, ',', '.');

    $persentase = max(
        0,
        min(100, (float) $statistik['persentase_pelunasan'])
    );

    $warnaKomposisi = [
        '#387e70',
        '#6488b5',
        '#b69a65',
        '#8b7bb5',
        '#6296a4',
        '#b77e79',
    ];

@endphp

<div class="data-hutang-page">

    {{-- =========================================
         HEADER DATA HUTANG
    ========================================= --}}

    <header class="data-hutang-header">

        <div class="data-hutang-header-info">

            <div class="data-hutang-breadcrumb">
                Pembukuan / Data / Hutang
            </div>

            <h1>Data Hutang</h1>

            <p>
                Pengelolaan kewajiban keuangan
                kantor Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan.data') }}"
           class="data-hutang-btn-kembali">

            ← Kembali ke Data

        </a>

    </header>


    {{-- NOTIFIKASI SUKSES --}}

    @if (session('success'))

        <div class="data-hutang-notifikasi-sukses"
             role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================
         FINANCIAL OVERVIEW
    ========================================= --}}

    <section class="data-hutang-overview">

        {{-- RINGKASAN UTAMA --}}

        <div class="data-hutang-summary">

            <div class="data-hutang-summary-header">

                <span>Total Sisa Kewajiban</span>

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     aria-hidden="true">

                    <rect x="3" y="5"
                          width="18" height="15"
                          rx="3"/>

                    <path d="M3 9h18"/>

                    <path d="M15 13h6v4h-6z"/>

                </svg>

            </div>

            <div class="data-hutang-summary-nilai">

                {{ $rupiah($statistik['sisa_hutang']) }}

            </div>


            {{-- PROGRESS PELUNASAN --}}

            <div class="data-hutang-progress">

                <div class="data-hutang-progress-track"
                     role="progressbar"
                     aria-label="Persentase pelunasan"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="{{ $persentase }}">

                    <div class="data-hutang-progress-fill"
                         style="width: {{ $persentase }}%">

                    </div>

                </div>

                <div class="data-hutang-progress-label">

                    @if ($statistik['total_hutang'] > 0)

                        <span>
                            {{ number_format($persentase, 1, ',', '.') }}%
                            telah dibayarkan
                        </span>

                        <span>
                            {{ number_format(100 - $persentase, 1, ',', '.') }}%
                            tersisa
                        </span>

                    @else

                        <span>
                            Belum ada kewajiban tercatat
                        </span>

                    @endif

                </div>

            </div>


            {{-- RINCIAN TOTAL --}}

            <div class="data-hutang-summary-rincian">

                <div>

                    <span>Total Hutang</span>

                    <strong>
                        {{ $rupiah($statistik['total_hutang']) }}
                    </strong>

                </div>

                <div>

                    <span>Total Pembayaran</span>

                    <strong>
                        {{ $rupiah($statistik['total_pembayaran']) }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- INFORMASI JATUH TEMPO --}}

        <div class="data-hutang-alert-grid">

            <div class="data-hutang-alert
                        data-hutang-alert-danger">

                <div class="data-hutang-alert-header">

                    <span>Lewat Jatuh Tempo</span>

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="M12 7v6"/>

                        <path d="M12 16h.01"/>

                    </svg>

                </div>

                <strong>

                    {{ $rupiah($statistik['hutang_jatuh_tempo']) }}

                </strong>

                <div class="data-hutang-alert-footer">

                    <span>
                        {{ $statistik['jumlah_lewat_jatuh_tempo'] }}
                        kewajiban
                    </span>

                    <a href="{{ route('pembukuan.data.hutang', [
                        'jatuh_tempo' => 'lewat'
                    ]) }}#daftarDataHutang">

                        Lihat daftar →

                    </a>

                </div>

            </div>


            <div class="data-hutang-alert
                        data-hutang-alert-warning">

                <div class="data-hutang-alert-header">

                    <span>Jatuh Tempo 7 Hari</span>

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         aria-hidden="true">

                        <rect x="3" y="5"
                              width="18" height="16"
                              rx="2"/>

                        <path d="M7 3v4M17 3v4M3 10h18"/>

                        <path d="M8 15h3M14 15h2"/>

                    </svg>

                </div>

                <strong>

                    {{ $rupiah($statistik['jatuh_tempo_7_hari']) }}

                </strong>

                <div class="data-hutang-alert-footer">

                    <span>
                        {{ $statistik['jumlah_jatuh_tempo_7_hari'] }}
                        kewajiban
                    </span>

                    <span>Termasuk hari ini</span>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         KOMPOSISI SISA HUTANG
    ========================================= --}}

    <section class="data-hutang-komposisi">

        <div class="data-hutang-section-header">

            <div>

                <h2>Komposisi Sisa Hutang</h2>

                <p>
                    Distribusi kewajiban berdasarkan
                    akun pembukuan.
                </p>

            </div>

            <span class="data-hutang-komposisi-count">

                {{ $komposisiHutang->count() }} akun

            </span>

        </div>

        @if ($komposisiHutang->isNotEmpty())

            <div class="data-hutang-komposisi-grid">

                @foreach ($komposisiHutang as $komposisi)

                    @php

                        $warna = $warnaKomposisi[
                            $loop->index % count($warnaKomposisi)
                        ];

                    @endphp

                    <div class="data-hutang-komposisi-item">

                        <div class="data-hutang-komposisi-info">

                            <span>
                                {{ $komposisi->kode_akun }}
                                ·
                                {{ $komposisi->nama_akun }}
                            </span>

                            <strong>
                                {{ $rupiah($komposisi->sisa_hutang) }}
                            </strong>

                        </div>

                        <div class="data-hutang-komposisi-track">

                            <div class="data-hutang-komposisi-fill"
                                 style="
                                    width: {{ max(0, min(100, $komposisi->persentase)) }}%;
                                    background: {{ $warna }};
                                 ">

                            </div>

                        </div>

                        <div class="data-hutang-komposisi-detail">

                            <span>
                                {{ $komposisi->jumlah_hutang }}
                                kewajiban
                            </span>

                            <span>
                                {{ number_format($komposisi->persentase, 1, ',', '.') }}%
                            </span>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="data-hutang-komposisi-empty">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     aria-hidden="true">

                    <path d="M4 4v16h16"/>

                    <path d="M8 16v-4M12 16V8M16 16v-6"/>

                </svg>

                <span>
                    Belum ada sisa kewajiban untuk ditampilkan.
                </span>

            </div>

        @endif

    </section>


    {{-- =========================================
         DAFTAR DATA HUTANG
    ========================================= --}}

    <section class="data-hutang-panel"
             id="daftarDataHutang">

        <div class="data-hutang-section-header">

            <div>

                <h2>Daftar Data Hutang</h2>

                <p>
                    Pencatatan dan pemantauan
                    penyelesaian kewajiban kantor.
                </p>

            </div>

            <a href="{{ route('pembukuan.data.hutang.create') }}"
   class="data-hutang-btn-tambah">

    + Tambah Hutang

</a>

        </div>


        {{-- PENCARIAN DAN FILTER --}}

        <form method="GET"
              action="{{ route('pembukuan.data.hutang') }}#daftarDataHutang"
              class="data-hutang-filter">

            <div class="data-hutang-search">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     aria-hidden="true">

                    <circle cx="10.5" cy="10.5" r="6.5"/>

                    <path d="m16 16 4 4"/>

                </svg>

                <input type="search"
                       name="pencarian"
                       value="{{ $pencarian }}"
                       maxlength="150"
                       aria-label="Pencarian data hutang"
                       placeholder="Cari nomor, kreditur, uraian...">

            </div>


            <select name="akun_id"
                    aria-label="Filter akun hutang">

                <option value="">
                    Semua Akun
                </option>

                @foreach ($daftarAkun as $akun)

                    <option value="{{ $akun->id }}"
                            @selected((string) $akunId === (string) $akun->id)>

                        {{ $akun->kode_akun }}
                        -
                        {{ $akun->nama_akun }}

                        {{ !$akun->is_active ? '(Nonaktif)' : '' }}

                    </option>

                @endforeach

            </select>


            <select name="status"
                    aria-label="Filter status pelunasan">

                <option value="">
                    Semua Status
                </option>

                <option value="belum_dibayar"
                        @selected($status === 'belum_dibayar')>

                    Belum Dibayar

                </option>

                <option value="dibayar_sebagian"
                        @selected($status === 'dibayar_sebagian')>

                    Dibayar Sebagian

                </option>

                <option value="lunas"
                        @selected($status === 'lunas')>

                    Lunas

                </option>

            </select>


            <select name="jatuh_tempo"
                    aria-label="Filter jatuh tempo">

                <option value="">
                    Semua Jatuh Tempo
                </option>

                <option value="lewat"
                        @selected($jatuhTempo === 'lewat')>

                    Lewat Jatuh Tempo

                </option>

                <option value="belum_lewat"
                        @selected($jatuhTempo === 'belum_lewat')>

                    Belum Lewat

                </option>

                <option value="tanpa_jatuh_tempo"
                        @selected($jatuhTempo === 'tanpa_jatuh_tempo')>

                    Tanpa Jatuh Tempo

                </option>

            </select>


            <div class="data-hutang-filter-aksi">

                <button type="submit"
                        class="data-hutang-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.data.hutang') }}#daftarDataHutang"
                   class="data-hutang-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- =========================================
             TABEL DATA HUTANG
        ========================================= --}}

        <div class="data-hutang-table-wrapper">

            <table class="data-hutang-table">

                                <thead>

                    <tr>

                        <th>No. Urut</th>

                        <th>No. Hutang</th>

                        <th class="data-hutang-kolom-tanggal">
                            Tanggal
                        </th>

                        <th>Kreditur</th>

                        <th>Akun / Uraian</th>

                        <th class="data-hutang-kolom-tanggal">
                            Jatuh Tempo
                        </th>

                        <th class="data-hutang-nominal">
                            Nominal Hutang<br>
                            (Rp)
                        </th>

                        <th class="data-hutang-nominal">
                            Pembayaran<br>
                            (Rp)
                        </th>

                        <th class="data-hutang-nominal">
                            Sisa Hutang<br>
                            (Rp)
                        </th>

                        <th class="data-hutang-kolom-status">
                            Status
                        </th>

                        <th class="data-hutang-kolom-aksi">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($daftarHutang as $hutang)

                        <tr>

                            <td>
                                {{ $daftarHutang->firstItem() + $loop->index }}
                            </td>

                                                        <td class="data-hutang-kolom-nomor">

                                <strong class="data-hutang-primary-text">
                                    {{ $hutang->nomor_hutang }}
                                </strong>

                            </td>


                            <td class="data-hutang-kolom-tanggal">

                                {{ $hutang->tanggal_hutang->format('d-m-Y') }}

                            </td>


                            <td class="data-hutang-kolom-kreditur">

                                {{ $hutang->nama_kreditur }}

                            </td>

                            <td>

                                <strong class="data-hutang-primary-text">

                                    {{ $hutang->akun->kode_akun }}
                                    -
                                    {{ $hutang->akun->nama_akun }}

                                </strong>

                                <span class="data-hutang-secondary-text
                                             data-hutang-uraian"
                                      title="{{ $hutang->uraian }}">

                                    {{ Str::limit($hutang->uraian, 80) }}

                                </span>

                            </td>

                                                        <td class="data-hutang-kolom-tanggal">

                                <span @class([
                                    'data-hutang-tanggal-lewat'
                                        => $hutang->is_jatuh_tempo
                                ])>

                                    {{ $hutang->tanggal_jatuh_tempo?->format('d-m-Y') ?? '—' }}

                                </span>

                                @if ($hutang->is_jatuh_tempo)

                                    <span class="data-hutang-overdue-label">

                                        Lewat Jatuh Tempo

                                    </span>

                                @endif

                            </td>

                            <td class="data-hutang-nominal">

                                {{ number_format($hutang->nominal_hutang, 0, ',', '.') }}

                            </td>

                            <td class="data-hutang-nominal">

                                {{ number_format($hutang->total_pembayaran, 0, ',', '.') }}

                            </td>

                            <td class="data-hutang-nominal
                                       data-hutang-sisa">

                                {{ number_format($hutang->sisa_hutang, 0, ',', '.') }}

                            </td>

                                                        <td class="data-hutang-kolom-status">

                                @switch($hutang->status_pelunasan)

                                    @case('lunas')

                                        <span class="data-hutang-status
                                                     data-hutang-status-lunas">

                                            Lunas

                                        </span>

                                        @break

                                    @case('dibayar_sebagian')

                                        <span class="data-hutang-status
                                                     data-hutang-status-sebagian">

                                            Dibayar Sebagian

                                        </span>

                                        @break

                                    @default

                                        <span class="data-hutang-status
                                                     data-hutang-status-belum">

                                            Belum Dibayar

                                        </span>

                                @endswitch

                            </td>

                                                        <td class="data-hutang-kolom-aksi">

                                <a href="{{ route('pembukuan.data.hutang.show', $hutang->id) }}"
   class="data-hutang-btn-detail"
   title="Lihat Detail Hutang">

    Detail

</a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="11">

                                <div class="data-hutang-empty">

                                    <div class="data-hutang-empty-icon">

                                        <svg viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             aria-hidden="true">

                                            <rect x="5" y="4"
                                                  width="14" height="17"
                                                  rx="2"/>

                                            <path d="M9 4V2h6v2"/>

                                            <path d="M9 10h6M9 14h6M9 18h4"/>

                                        </svg>

                                    </div>

                                    <h3>
                                        Belum ada data hutang
                                    </h3>

                                    <p>
                                        Tidak ada data hutang yang
                                        sesuai dengan pencarian
                                        atau filter saat ini.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- INFORMASI DATA DAN PAGINATION --}}

        <div class="data-hutang-table-footer">

            <span>

                @if ($daftarHutang->count() > 0)

                    Menampilkan
                    {{ $daftarHutang->firstItem() }}
                    –
                    {{ $daftarHutang->lastItem() }}
                    dari
                    {{ $daftarHutang->total() }}
                    data hutang.

                @else

                    0 data hutang ditemukan.

                @endif

            </span>

            @if ($daftarHutang->hasPages())

                <div class="data-hutang-pagination">

                    {{ $daftarHutang->links() }}

                </div>

            @endif

        </div>

    </section>

</div>

@endsection