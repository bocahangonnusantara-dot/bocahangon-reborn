@extends('layouts.app')

@section('page-title', 'Data Piutang')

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

<div class="data-piutang-page">

    {{-- =========================================
         HEADER DATA PIUTANG
    ========================================= --}}

    <header class="data-piutang-header">

        <div class="data-piutang-header-info">

            <div class="data-piutang-breadcrumb">
                Pembukuan / Data / Piutang
            </div>

            <h1>Data Piutang</h1>

            <p>
                Pengelolaan hak tagih keuangan
                kantor Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan.data') }}"
           class="data-piutang-btn-kembali">

            ← Kembali ke Data

        </a>

    </header>


    {{-- NOTIFIKASI SUKSES --}}

    @if (session('success'))

        <div class="data-piutang-notifikasi-sukses"
             role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================
         FINANCIAL OVERVIEW
    ========================================= --}}

    <section class="data-piutang-overview">

        {{-- RINGKASAN UTAMA --}}

        <div class="data-piutang-summary">

            <div class="data-piutang-summary-header">

                <span>Total Sisa Hak tagih</span>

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

            <div class="data-piutang-summary-nilai">

                {{ $rupiah($statistik['sisa_piutang']) }}

            </div>


            {{-- PROGRESS PELUNASAN --}}

            <div class="data-piutang-progress">

                <div class="data-piutang-progress-track"
                     role="progressbar"
                     aria-label="Persentase pelunasan"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="{{ $persentase }}">

                    <div class="data-piutang-progress-fill"
                         style="width: {{ $persentase }}%">

                    </div>

                </div>

                <div class="data-piutang-progress-label">

                    @if ($statistik['total_piutang'] > 0)

                        <span>
                            {{ number_format($persentase, 1, ',', '.') }}%
                            telah diterima
                        </span>

                        <span>
                            {{ number_format(100 - $persentase, 1, ',', '.') }}%
                            tersisa
                        </span>

                    @else

                        <span>
                            Belum ada hak tagih tercatat
                        </span>

                    @endif

                </div>

            </div>


            {{-- RINCIAN TOTAL --}}

            <div class="data-piutang-summary-rincian">

                <div>

                    <span>Total Piutang</span>

                    <strong>
                        {{ $rupiah($statistik['total_piutang']) }}
                    </strong>

                </div>

                <div>

                    <span>Total Penerimaan</span>

                    <strong>
                        {{ $rupiah($statistik['total_penerimaan']) }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- INFORMASI JATUH TEMPO --}}

        <div class="data-piutang-alert-grid">

            <div class="data-piutang-alert
                        data-piutang-alert-danger">

                <div class="data-piutang-alert-header">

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

                    {{ $rupiah($statistik['piutang_jatuh_tempo']) }}

                </strong>

                <div class="data-piutang-alert-footer">

                    <span>
                        {{ $statistik['jumlah_lewat_jatuh_tempo'] }}
                        hak tagih
                    </span>

                    <a href="{{ route('pembukuan.data.piutang', [
                        'jatuh_tempo' => 'lewat'
                    ]) }}#daftarDataPiutang">

                        Lihat daftar →

                    </a>

                </div>

            </div>


            <div class="data-piutang-alert
                        data-piutang-alert-warning">

                <div class="data-piutang-alert-header">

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

                <div class="data-piutang-alert-footer">

                    <span>
                        {{ $statistik['jumlah_jatuh_tempo_7_hari'] }}
                        hak tagih
                    </span>

                    <span>Termasuk hari ini</span>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         KOMPOSISI SISA PIUTANG
    ========================================= --}}

    <section class="data-piutang-komposisi">

        <div class="data-piutang-section-header">

            <div>

                <h2>Komposisi Sisa Piutang</h2>

                <p>
                    Distribusi hak tagih berdasarkan
                    akun pembukuan.
                </p>

            </div>

            <span class="data-piutang-komposisi-count">

                {{ $komposisiPiutang->count() }} akun

            </span>

        </div>

        @if ($komposisiPiutang->isNotEmpty())

            <div class="data-piutang-komposisi-grid">

                @foreach ($komposisiPiutang as $komposisi)

                    @php

                        $warna = $warnaKomposisi[
                            $loop->index % count($warnaKomposisi)
                        ];

                    @endphp

                    <div class="data-piutang-komposisi-item">

                        <div class="data-piutang-komposisi-info">

                            <span>
                                {{ $komposisi->kode_akun }}
                                ·
                                {{ $komposisi->nama_akun }}
                            </span>

                            <strong>
                                {{ $rupiah($komposisi->sisa_piutang) }}
                            </strong>

                        </div>

                        <div class="data-piutang-komposisi-track">

                            <div class="data-piutang-komposisi-fill"
                                 style="
                                    width: {{ max(0, min(100, $komposisi->persentase)) }}%;
                                    background: {{ $warna }};
                                 ">

                            </div>

                        </div>

                        <div class="data-piutang-komposisi-detail">

                            <span>
                                {{ $komposisi->jumlah_piutang }}
                                hak tagih
                            </span>

                            <span>
                                {{ number_format($komposisi->persentase, 1, ',', '.') }}%
                            </span>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="data-piutang-komposisi-empty">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     aria-hidden="true">

                    <path d="M4 4v16h16"/>

                    <path d="M8 16v-4M12 16V8M16 16v-6"/>

                </svg>

                <span>
                    Belum ada sisa hak tagih untuk ditampilkan.
                </span>

            </div>

        @endif

    </section>


    {{-- =========================================
         DAFTAR DATA PIUTANG
    ========================================= --}}

    <section class="data-piutang-panel" id="tagihanInvoice">
        <div class="data-piutang-section-header">
            <div>
                <h2>Tagihan Invoice Klien</h2>
                <p>Otomatis dari Invoice dan Kwitansi. Terpisah dari saldo piutang jurnal; jangan dijumlahkan dengan saldo tersebut.</p>
                <p>Total sisa tagihan: <strong>{{ $rupiah($totalTagihanInvoice) }}</strong></p>
            </div>
        </div>
        <div class="data-piutang-table-wrapper">
            <table class="data-piutang-table">
                <thead><tr><th>Nomor Invoice</th><th>Tanggal</th><th>Klien</th><th>Total Tagihan</th><th>Dibayar</th><th>Sisa Tagihan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($tagihanInvoice as $invoice)
                    <tr>
                        <td>{{ $invoice->nomor_invoice }}</td>
                        <td>{{ $invoice->tanggal_invoice?->format('d-m-Y') }}</td>
                        <td>{{ $invoice->nama_klien }}</td>
                        <td>{{ $rupiah($invoice->total_tagihan) }}</td>
                        <td>{{ $rupiah($invoice->total_dibayar) }}</td>
                        <td>{{ $rupiah($invoice->sisa_tagihan) }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($invoice->status)) }}</td>
                        <td><a class="data-piutang-btn-detail" href="{{ route('order.invoice.show', $invoice->id) }}">Detail Invoice</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8">Tidak ada Invoice dengan sisa tagihan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($tagihanInvoice->hasPages())
            <div class="data-piutang-table-footer">{{ $tagihanInvoice->links() }}</div>
        @endif
    </section>

    <section class="data-piutang-panel"
             id="daftarDataPiutang">

        <div class="data-piutang-section-header">

            <div>

                <h2>Daftar Data Piutang</h2>

                <p>
                    Pencatatan dan pemantauan
                    penyelesaian hak tagih kantor.
                </p>

            </div>

            <a href="{{ route('pembukuan.data.piutang.create') }}"
   class="data-piutang-btn-tambah">

    + Tambah Piutang

</a>

        </div>


        {{-- PENCARIAN DAN FILTER --}}

        <form method="GET"
              action="{{ route('pembukuan.data.piutang') }}#daftarDataPiutang"
              class="data-piutang-filter">

            <div class="data-piutang-search">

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
                       aria-label="Pencarian data piutang"
                       placeholder="Cari nomor, debitur, uraian...">

            </div>


            <select name="akun_id"
                    aria-label="Filter akun piutang">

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


            <div class="data-piutang-filter-aksi">

                <button type="submit"
                        class="data-piutang-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.data.piutang') }}#daftarDataPiutang"
                   class="data-piutang-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- =========================================
             TABEL DATA PIUTANG
        ========================================= --}}

        <div class="data-piutang-table-wrapper">

            <table class="data-piutang-table">

                                <thead>

                    <tr>

                        <th>No. Urut</th>

                        <th>No. Piutang</th>

                        <th class="data-piutang-kolom-tanggal">
                            Tanggal
                        </th>

                        <th>Debitur</th>

                        <th>Akun / Uraian</th>

                        <th class="data-piutang-kolom-tanggal">
                            Jatuh Tempo
                        </th>

                        <th class="data-piutang-nominal">
                            Nominal Piutang<br>
                            (Rp)
                        </th>

                        <th class="data-piutang-nominal">
                            Penerimaan<br>
                            (Rp)
                        </th>

                        <th class="data-piutang-nominal">
                            Sisa Piutang<br>
                            (Rp)
                        </th>

                        <th class="data-piutang-kolom-status">
                            Status
                        </th>

                        <th class="data-piutang-kolom-aksi">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($daftarPiutang as $piutang)

                        <tr>

                            <td>
                                {{ $daftarPiutang->firstItem() + $loop->index }}
                            </td>

                                                        <td class="data-piutang-kolom-nomor">

                                <strong class="data-piutang-primary-text">
                                    {{ $piutang->nomor_piutang }}
                                </strong>

                            </td>


                            <td class="data-piutang-kolom-tanggal">

                                {{ $piutang->tanggal_piutang->format('d-m-Y') }}

                            </td>


                            <td class="data-piutang-kolom-debitur">

                                {{ $piutang->nama_debitur }}

                            </td>

                            <td>

                                <strong class="data-piutang-primary-text">

                                    {{ $piutang->akun->kode_akun }}
                                    -
                                    {{ $piutang->akun->nama_akun }}

                                </strong>

                                <span class="data-piutang-secondary-text
                                             data-piutang-uraian"
                                      title="{{ $piutang->uraian }}">

                                    {{ Str::limit($piutang->uraian, 80) }}

                                </span>

                            </td>

                                                        <td class="data-piutang-kolom-tanggal">

                                <span @class([
                                    'data-piutang-tanggal-lewat'
                                        => $piutang->is_jatuh_tempo
                                ])>

                                    {{ $piutang->tanggal_jatuh_tempo?->format('d-m-Y') ?? '—' }}

                                </span>

                                @if ($piutang->is_jatuh_tempo)

                                    <span class="data-piutang-overdue-label">

                                        Lewat Jatuh Tempo

                                    </span>

                                @endif

                            </td>

                            <td class="data-piutang-nominal">

                                {{ number_format($piutang->nominal_piutang, 0, ',', '.') }}

                            </td>

                            <td class="data-piutang-nominal">

                                {{ number_format($piutang->total_penerimaan, 0, ',', '.') }}

                            </td>

                            <td class="data-piutang-nominal
                                       data-piutang-sisa">

                                {{ number_format($piutang->sisa_piutang, 0, ',', '.') }}

                            </td>

                                                        <td class="data-piutang-kolom-status">

                                @switch($piutang->status_pelunasan)

                                    @case('lunas')

                                        <span class="data-piutang-status
                                                     data-piutang-status-lunas">

                                            Lunas

                                        </span>

                                        @break

                                    @case('dibayar_sebagian')

                                        <span class="data-piutang-status
                                                     data-piutang-status-sebagian">

                                            Dibayar Sebagian

                                        </span>

                                        @break

                                    @default

                                        <span class="data-piutang-status
                                                     data-piutang-status-belum">

                                            Belum Dibayar

                                        </span>

                                @endswitch

                            </td>

                                                        <td class="data-piutang-kolom-aksi">

                                <a href="{{ route('pembukuan.data.piutang.show', $piutang->id) }}"
   class="data-piutang-btn-detail"
   title="Lihat Detail Piutang">

    Detail

</a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="11">

                                <div class="data-piutang-empty">

                                    <div class="data-piutang-empty-icon">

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
                                        Belum ada data piutang
                                    </h3>

                                    <p>
                                        Tidak ada data piutang yang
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

        <div class="data-piutang-table-footer">

            <span>

                @if ($daftarPiutang->count() > 0)

                    Menampilkan
                    {{ $daftarPiutang->firstItem() }}
                    –
                    {{ $daftarPiutang->lastItem() }}
                    dari
                    {{ $daftarPiutang->total() }}
                    data piutang.

                @else

                    0 data piutang ditemukan.

                @endif

            </span>

            @if ($daftarPiutang->hasPages())

                <div class="data-piutang-pagination">

                    {{ $daftarPiutang->links() }}

                </div>

            @endif

        </div>

    </section>

</div>

@endsection