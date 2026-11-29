
@extends('layouts.app')

@section('page-title', 'Detail Tanda Terima')

@section('content')

<div class="tanda-terima-detail-page">

    {{-- =========================================
         HEADER HALAMAN
    ========================================= --}}

    <div class="tt-detail-header">

        <div>

            <h1>Detail Tanda Terima</h1>

            <p>Informasi penerimaan dokumen Klien.</p>

        </div>

        <div class="tt-detail-header-actions">

            <a href="{{ route('order.tanda-terima') }}"
               class="tt-detail-btn tt-detail-btn-secondary">

                Kembali ke Daftar Tanda Terima

            </a>

            <a href="{{ route('order.tanda-terima.edit', $tandaTerima->id) }}"
   class="tt-detail-btn tt-detail-btn-primary">

    Edit

</a>

            <a href="{{ route(
    'order.tanda-terima.preview',
    $tandaTerima->id
) }}"
   class="tt-detail-btn tt-detail-btn-primary">

    Preview

</a>

            <a href="{{ route(
    'order.tanda-terima.pdf',
    $tandaTerima->id
) }}"
   class="tt-detail-btn tt-detail-btn-primary">

    Unduh PDF

</a>
            <a href="{{ route('order.tanda-terima.preview', [
    'tandaTerimaId' => $tandaTerima->id,
    'cetak' => 1
]) }}"
   class="tt-detail-btn tt-detail-btn-primary">

    Cetak

</a>

        </div>

    </div>


    {{-- =========================================
         1. INFORMASI TANDA TERIMA
    ========================================= --}}

    <section class="tt-detail-section">

        <h2>1. Informasi Tanda Terima</h2>

        <div class="tt-detail-grid">

            <div class="tt-detail-field">

                <label>Nomor Tanda Terima</label>

                <div class="tt-detail-number">

                    {{ $tandaTerima->nomor_tanda_terima }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Tanggal Tanda Terima</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->tanggal_tanda_terima->format('d-m-Y') }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Sumber Penerimaan Dokumen</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->order_pekerjaan_id
                        ? 'Dengan Order Pekerjaan'
                        : 'Tanpa Order Pekerjaan' }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Nomor Order</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->orderPekerjaan?->nomor_order ?? '—' }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         2. IDENTITAS KLIEN
    ========================================= --}}

    <section class="tt-detail-section">

        <h2>2. Identitas Klien</h2>

        <div class="tt-detail-grid">

            <div class="tt-detail-field">

                <label>Sumber Klien</label>

                <div class="tt-detail-value">

                    {{ $labelSumberKlien }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Jenis Klien</label>

                <div class="tt-detail-value">

                    {{ $labelJenisKlien }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Nama Klien / Perusahaan</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->nama_klien }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Nomor Kontak</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->kontak_klien ?: '—' }}

                </div>

            </div>

            <div class="tt-detail-field tt-detail-full">

                <label>Alamat Klien</label>

                <div class="tt-detail-value tt-detail-multiline">

                    {{ $tandaTerima->alamat_klien ?: '—' }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         3. INFORMASI PENYERAHAN DOKUMEN
    ========================================= --}}

    <section class="tt-detail-section">

        <h2>3. Informasi Penyerahan Dokumen</h2>

        <div class="tt-detail-grid">

            <div class="tt-detail-field">

                <label>Diserahkan Oleh</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->diserahkan_oleh }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Diterima Oleh</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->diterima_oleh }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
     4. RINCIAN DOKUMEN
========================================= --}}

<section class="tt-detail-section">

    <h2>4. Rincian Dokumen</h2>

    <div class="tt-detail-table-wrapper">

        <table class="tt-detail-table tt-detail-table-penguasaan">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Dokumen</th>
                    <th>Nomor Dokumen</th>
                    <th>Atas Nama</th>
                    <th>Jenis</th>
                    <th>Diterima</th>
                    <th>Diserahkan</th>
                    <th>Sisa</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Referensi Serah Terima</th>
                    <th>Keterangan</th>

                </tr>

            </thead>

            <tbody>

                @forelse ($tandaTerima->dokumen as $dokumen)

                    @php

                        $penguasaan =
                            $statusPenguasaanDokumen[$dokumen->id];

                        $labelStatus = match ($penguasaan['status']) {

                            'dalam_penguasaan' =>
                                'Dalam Penguasaan',

                            'sebagian_diserahkan' =>
                                'Sebagian Diserahkan',

                            'sudah_diserahkan' =>
                                'Sudah Diserahkan',

                            default =>
                                'Data Tidak Valid',

                        };

                    @endphp

                    <tr>

                        <td class="tt-detail-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $dokumen->nama_dokumen }}
                        </td>

                        <td>
                            {{ $dokumen->nomor_dokumen ?: '—' }}
                        </td>

                        <td>
                            {{ $dokumen->atas_nama ?: '—' }}
                        </td>

                        <td class="tt-detail-center">
                            {{ ucfirst($dokumen->jenis_dokumen) }}
                        </td>

                        <td class="tt-detail-center">
                            {{ number_format($penguasaan['jumlah_diterima'], 0, ',', '.') }}
                        </td>

                        <td class="tt-detail-center">
                            {{ number_format($penguasaan['jumlah_diserahkan'], 0, ',', '.') }}
                        </td>

                        <td class="tt-detail-center">
                            {{ number_format($penguasaan['sisa_dokumen'], 0, ',', '.') }}
                        </td>

                        <td class="tt-detail-center">
                            {{ ucfirst($dokumen->satuan) }}
                        </td>

                        <td class="tt-detail-center">

                            <span class="tt-detail-status tt-detail-status-{{ $penguasaan['status'] }}">

                                {{ $labelStatus }}

                            </span>

                        </td>

                        <td>

                            <div class="tt-detail-referensi-st">

                                @forelse ($penguasaan['referensi'] as $referensi)

                                    <a href="{{ route(
                                        'order.serah-terima.show',
                                        $referensi->serah_terima_id
                                    ) }}">

                                        {{ $referensi->nomor_serah_terima }}

                                    </a>

                                @empty

                                    —

                                @endforelse

                            </div>

                        </td>

                        <td>
                            {{ $dokumen->keterangan ?: '—' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="12"
                            class="tt-detail-empty">

                            Tidak ada rincian dokumen.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="tt-detail-total">

        <span>Total Item Dokumen:</span>

        <strong>

            {{ number_format($totalItemDokumen, 0, ',', '.') }}

        </strong>

    </div>

</section>


    {{-- =========================================
         5. KETERANGAN TANDA TERIMA
    ========================================= --}}

    <section class="tt-detail-section">

        <h2>5. Keterangan Tanda Terima</h2>

        <div class="tt-detail-value tt-detail-multiline">

            {{ $tandaTerima->keterangan ?: 'Tidak ada keterangan tambahan.' }}

        </div>

    </section>


    {{-- =========================================
         6. INFORMASI PENCATATAN
    ========================================= --}}

    <section class="tt-detail-section">

        <h2>6. Informasi Pencatatan</h2>

        <div class="tt-detail-grid">

            <div class="tt-detail-field">

                <label>Dibuat Oleh</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->riwayat
                        ->firstWhere('jenis_aktivitas', 'buat')
                        ?->nama_pengguna
                        ?? $tandaTerima->pengguna?->name
                        ?? '—' }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Waktu Pembuatan</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->created_at?->format('d-m-Y H:i:s') ?? '—' }}

                </div>

            </div>

            <div class="tt-detail-field">

                <label>Terakhir Diperbarui</label>

                <div class="tt-detail-value">

                    {{ $tandaTerima->updated_at?->format('d-m-Y H:i:s') ?? '—' }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         7. RIWAYAT AKTIVITAS
    ========================================= --}}

    <section class="tt-detail-section">

        <h2>7. Riwayat Aktivitas</h2>

        <div class="tt-detail-history">

            @forelse ($tandaTerima->riwayat as $riwayat)

                <div class="tt-detail-history-item">

                    <div class="tt-detail-history-marker"></div>

                    <div class="tt-detail-history-content">

                        <h3>

                            {{ match ($riwayat->jenis_aktivitas) {

                                'buat' => 'Pembuatan Tanda Terima',

                                'edit' => 'Perubahan Tanda Terima',

                                'hapus' => 'Penghapusan Tanda Terima',

                                default => ucfirst($riwayat->jenis_aktivitas),

                            } }}

                        </h3>

                        <div class="tt-detail-history-meta">

                            {{ $riwayat->nama_pengguna }}

                            &bull;

                            {{ $riwayat->created_at?->format('d-m-Y H:i:s') ?? '—' }}

                        </div>

                        @if ($riwayat->alasan)

                            <div class="tt-detail-history-reason">

                                <strong>Alasan:</strong>

                                {{ $riwayat->alasan }}

                            </div>

                        @endif
                        {{-- =========================================
     RINCIAN RIWAYAT PERUBAHAN
========================================= --}}

@if ($riwayat->jenis_aktivitas === 'edit')

    @php

        $rincianPerubahan =
            $rincianRiwayat[$riwayat->id] ?? null;

    @endphp


    @if (
        $rincianPerubahan === null
        || !($rincianPerubahan['valid'] ?? false)
    )

        {{-- SNAPSHOT TIDAK TERSEDIA / TIDAK VALID --}}

        <div class="tt-detail-history-unavailable">

            {{ $rincianPerubahan['pesan']
                ?? 'Rincian perubahan tidak tersedia.' }}

        </div>

    @else

        {{-- =====================================
             RINGKASAN PERUBAHAN
        ===================================== --}}
<div class="tt-detail-history-summary">

    <h4 class="tt-detail-history-summary-title">

        Ringkasan Perubahan

    </h4>


    <div class="tt-detail-history-summary-grid">

        {{-- DATA UTAMA BERUBAH --}}

        <div class="tt-detail-history-summary-item">

            <span class="tt-detail-history-summary-label">

                Data Utama Berubah

            </span>

            <strong class="tt-detail-history-summary-value">

                {{ $rincianPerubahan['ringkasan']['data_utama'] }}

            </strong>

        </div>


        {{-- DOKUMEN DIPERBARUI --}}

        <div class="tt-detail-history-summary-item">

            <span class="tt-detail-history-summary-label">

                Dokumen Diperbarui

            </span>

            <strong class="tt-detail-history-summary-value">

                {{ $rincianPerubahan['ringkasan']['dokumen_diperbarui'] }}

            </strong>

        </div>


        {{-- DOKUMEN DITAMBAHKAN --}}

        <div class="tt-detail-history-summary-item">

            <span class="tt-detail-history-summary-label">

                Dokumen Ditambahkan

            </span>

            <strong class="tt-detail-history-summary-value">

                {{ $rincianPerubahan['ringkasan']['dokumen_ditambahkan'] }}

            </strong>

        </div>


        {{-- DOKUMEN DIHAPUS --}}

        <div class="tt-detail-history-summary-item">

            <span class="tt-detail-history-summary-label">

                Dokumen Dihapus

            </span>

            <strong class="tt-detail-history-summary-value">

                {{ $rincianPerubahan['ringkasan']['dokumen_dihapus'] }}

            </strong>

        </div>

    </div>

</div>

        {{-- =====================================
             RINCIAN PERUBAHAN
        ===================================== --}}
@php

    $totalPerubahan =
        array_sum($rincianPerubahan['ringkasan']);

@endphp


@if ($totalPerubahan > 0)

    <details class="tt-detail-history-details">

        <summary class="tt-detail-history-details-summary">

            Lihat Rincian Perubahan

        </summary>


        <div class="tt-detail-history-details-content">
@php

            $atributSnapshotDokumen = [

                'master_dokumen_id' =>
                    'Referensi Master Dokumen',

                'nama_dokumen' =>
                    'Nama Dokumen',

                'nomor_dokumen' =>
                    'Nomor Dokumen',

                'atas_nama' =>
                    'Atas Nama',

                'jenis_dokumen' =>
                    'Jenis Dokumen',

                'jumlah' =>
                    'Jumlah',

                'satuan' =>
                    'Satuan',

                'keterangan' =>
                    'Keterangan',

                'urutan' =>
                    'Urutan Dokumen',

            ];

        @endphp
            {{-- =====================================
                 PERUBAHAN DATA UTAMA
            ===================================== --}}

@if (!empty($rincianPerubahan['data_utama']))

    <div class="tt-detail-history-change-group">

        <h4 class="tt-detail-history-change-title">

            Perubahan Data Utama
            ({{ $rincianPerubahan['ringkasan']['data_utama'] }})

        </h4>


        <div class="tt-detail-history-table-wrapper">

            <table class="tt-detail-history-change-table">

                <thead>

                    <tr>

                        <th>Atribut</th>

                        <th>Sebelum</th>

                        <th>Sesudah</th>

                    </tr>

                </thead>


                <tbody>

                    @foreach (
                        $rincianPerubahan['data_utama']
                        as $perubahan
                    )

                        @php

                            $nilaiTampilan = [];

                            foreach (
                                ['sebelum', 'sesudah']
                                as $posisi
                            ) {

                                $nilai =
                                    $perubahan[$posisi] ?? null;

                                if (
                                    $nilai === null
                                    || (
                                        is_string($nilai)
                                        && trim($nilai) === ''
                                    )
                                ) {

                                    $nilaiTampilan[$posisi] =
                                        'Kosong';

                                    continue;

                                }

                                $nilaiTampilan[$posisi] =
                                    match ($perubahan['kolom']) {

                                        'sumber_klien' =>
                                            match ($nilai) {

                                                'order' =>
                                                    'Order Pekerjaan',

                                                'terdaftar' =>
                                                    'Klien Terdaftar',

                                                'manual' =>
                                                    'Input Manual',

                                                default =>
                                                    $nilai,

                                            },

                                        'jenis_klien' =>
                                            match ($nilai) {

                                                'perorangan' =>
                                                    'Perorangan',

                                                'badan_hukum' =>
                                                    'Badan Hukum',

                                                default =>
                                                    $nilai,

                                            },

                                        'tanggal_tanda_terima' =>
                                            preg_match(
                                                '/^\d{4}-\d{2}-\d{2}$/D',
                                                (string) $nilai
                                            )
                                            ? implode(
                                                '-',
                                                array_reverse(
                                                    explode(
                                                        '-',
                                                        (string) $nilai
                                                    )
                                                )
                                            )
                                            : $nilai,

                                        default =>
                                            $nilai,

                                    };

                            }

                        @endphp


                        <tr>

                            <td>

                                {{ $perubahan['label'] }}

                            </td>


                            <td class="tt-detail-history-before">

                                {{ $nilaiTampilan['sebelum'] }}

                            </td>


                            <td class="tt-detail-history-after">

                                {{ $nilaiTampilan['sesudah'] }}

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endif
            {{-- =====================================
                 DOKUMEN DIPERBARUI
            ===================================== --}}
@if (!empty($rincianPerubahan['dokumen_diperbarui']))

    <div class="tt-detail-history-change-group">

        <h4 class="tt-detail-history-change-title">

            Dokumen Diperbarui
            ({{ $rincianPerubahan['ringkasan']['dokumen_diperbarui'] }})

        </h4>


        @foreach (
            $rincianPerubahan['dokumen_diperbarui']
            as $dokumenPerubahan
        )

            <div class="tt-detail-history-document">

                {{-- IDENTITAS DOKUMEN --}}

                <h5 class="tt-detail-history-document-title">

                    {{ $loop->iteration }}.
                    {{ $dokumenPerubahan['nama_dokumen'] }}

                </h5>


                <div class="tt-detail-history-document-meta">

                    {{ count($dokumenPerubahan['perubahan']) }}
                    atribut diperbarui

                </div>


                {{-- TABEL PERBANDINGAN ATRIBUT --}}

                <div class="tt-detail-history-table-wrapper">

                    <table class="tt-detail-history-change-table">

                        <thead>

                            <tr>

                                <th>Atribut</th>

                                <th>Sebelum</th>

                                <th>Sesudah</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach (
                                $dokumenPerubahan['perubahan']
                                as $perubahan
                            )

                                @php

                                    $nilaiTampilan = [];

                                    foreach (
                                        ['sebelum', 'sesudah']
                                        as $posisi
                                    ) {

                                        $nilai =
                                            $perubahan[$posisi] ?? null;

                                        if (
                                            $nilai === null
                                            || (
                                                is_string($nilai)
                                                && trim($nilai) === ''
                                            )
                                        ) {

                                            $nilaiTampilan[$posisi] =
                                                'Kosong';

                                            continue;

                                        }

                                        $nilaiTampilan[$posisi] =
                                            match ($perubahan['kolom']) {

                                                'jenis_dokumen' =>
                                                    match ($nilai) {

                                                        'asli' =>
                                                            'Asli',

                                                        'fotokopi' =>
                                                            'Fotokopi',

                                                        'legalisir' =>
                                                            'Legalisir',

                                                        'salinan' =>
                                                            'Salinan',

                                                        'lainnya' =>
                                                            'Lainnya',

                                                        default =>
                                                            $nilai,

                                                    },

                                                'satuan' =>
                                                    match ($nilai) {

                                                        'lembar' =>
                                                            'Lembar',

                                                        'berkas' =>
                                                            'Berkas',

                                                        'buah' =>
                                                            'Buah',

                                                        default =>
                                                            $nilai,

                                                    },

                                                default =>
                                                    $nilai,

                                            };

                                    }

                                @endphp


                                <tr>

                                    <td>

                                        {{ $perubahan['label'] }}

                                    </td>


                                    <td class="tt-detail-history-before">

                                        {{ $nilaiTampilan['sebelum'] }}

                                    </td>


                                    <td class="tt-detail-history-after">

                                        {{ $nilaiTampilan['sesudah'] }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @endforeach

    </div>

@endif

            {{-- =====================================
                 DOKUMEN DITAMBAHKAN
            ===================================== --}}
@if (!empty($rincianPerubahan['dokumen_ditambahkan']))

    <div class="tt-detail-history-change-group">

        <h4 class="tt-detail-history-change-title">

            Dokumen Ditambahkan
            ({{ $rincianPerubahan['ringkasan']['dokumen_ditambahkan'] }})

        </h4>


        


        @foreach (
            $rincianPerubahan['dokumen_ditambahkan']
            as $dokumenTambahan
        )

            <div class="tt-detail-history-document">

                {{-- IDENTITAS DOKUMEN --}}

                <h5 class="tt-detail-history-document-title">

                    {{ $loop->iteration }}.
                    {{ $dokumenTambahan['nama_dokumen'] }}

                </h5>


                <div class="tt-detail-history-document-meta
                            tt-detail-history-added">

                    Dokumen baru ditambahkan

                </div>


                {{-- TABEL SNAPSHOT DOKUMEN BARU --}}

                <div class="tt-detail-history-table-wrapper">

                    <table class="tt-detail-history-change-table">

                        <thead>

                            <tr>

                                <th>Atribut</th>

                                <th>Data Dokumen Baru</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach (
                                $atributSnapshotDokumen
                                as $kolom => $label
                            )

                                @php

                                    $nilai =
                                        $dokumenTambahan['data'][$kolom]
                                        ?? null;

                                    if (
                                        $nilai === null
                                        || (
                                            is_string($nilai)
                                            && trim($nilai) === ''
                                        )
                                    ) {

                                        $nilaiTampilan = 'Kosong';

                                    } else {

                                        $nilaiTampilan =
                                            match ($kolom) {

                                                'jenis_dokumen' =>
                                                    match ($nilai) {

                                                        'asli' =>
                                                            'Asli',

                                                        'fotokopi' =>
                                                            'Fotokopi',

                                                        'legalisir' =>
                                                            'Legalisir',

                                                        'salinan' =>
                                                            'Salinan',

                                                        'lainnya' =>
                                                            'Lainnya',

                                                        default =>
                                                            $nilai,

                                                    },

                                                'satuan' =>
                                                    match ($nilai) {

                                                        'lembar' =>
                                                            'Lembar',

                                                        'berkas' =>
                                                            'Berkas',

                                                        'buah' =>
                                                            'Buah',

                                                        default =>
                                                            $nilai,

                                                    },

                                                default =>
                                                    $nilai,

                                            };

                                    }

                                @endphp


                                <tr>

                                    <td>

                                        {{ $label }}

                                    </td>


                                    <td class="tt-detail-history-after">

                                        {{ $nilaiTampilan }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @endforeach

    </div>

@endif

            {{-- =====================================
                 DOKUMEN DIHAPUS
            ===================================== --}}
@if (!empty($rincianPerubahan['dokumen_dihapus']))

    <div class="tt-detail-history-change-group">

        <h4 class="tt-detail-history-change-title">

            Dokumen Dihapus
            ({{ $rincianPerubahan['ringkasan']['dokumen_dihapus'] }})

        </h4>


        @foreach (
            $rincianPerubahan['dokumen_dihapus']
            as $dokumenDihapus
        )

            <div class="tt-detail-history-document">

                {{-- IDENTITAS DOKUMEN --}}

                <h5 class="tt-detail-history-document-title">

                    {{ $loop->iteration }}.
                    {{ $dokumenDihapus['nama_dokumen'] }}

                </h5>


                <div class="tt-detail-history-document-meta
                            tt-detail-history-removed">

                    Dokumen dihapus dari rincian Tanda Terima

                </div>


                {{-- TABEL SNAPSHOT SEBELUM DIHAPUS --}}

                <div class="tt-detail-history-table-wrapper">

                    <table class="tt-detail-history-change-table">

                        <thead>

                            <tr>

                                <th>Atribut</th>

                                <th>Data Sebelum Dihapus</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach (
                                $atributSnapshotDokumen
                                as $kolom => $label
                            )

                                @php

                                    $nilai =
                                        $dokumenDihapus['data'][$kolom]
                                        ?? null;

                                    if (
                                        $nilai === null
                                        || (
                                            is_string($nilai)
                                            && trim($nilai) === ''
                                        )
                                    ) {

                                        $nilaiTampilan = 'Kosong';

                                    } else {

                                        $nilaiTampilan =
                                            match ($kolom) {

                                                'jenis_dokumen' =>
                                                    match ($nilai) {

                                                        'asli' =>
                                                            'Asli',

                                                        'fotokopi' =>
                                                            'Fotokopi',

                                                        'legalisir' =>
                                                            'Legalisir',

                                                        'salinan' =>
                                                            'Salinan',

                                                        'lainnya' =>
                                                            'Lainnya',

                                                        default =>
                                                            $nilai,

                                                    },

                                                'satuan' =>
                                                    match ($nilai) {

                                                        'lembar' =>
                                                            'Lembar',

                                                        'berkas' =>
                                                            'Berkas',

                                                        'buah' =>
                                                            'Buah',

                                                        default =>
                                                            $nilai,

                                                    },

                                                default =>
                                                    $nilai,

                                            };

                                    }

                                @endphp


                                <tr>

                                    <td>

                                        {{ $label }}

                                    </td>


                                    <td class="tt-detail-history-before">

                                        {{ $nilaiTampilan }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @endforeach

    </div>

@endif
        </div>

    </details>

@else

    <div class="tt-detail-history-no-changes">

        Tidak terdapat perubahan atribut yang
        dapat ditampilkan pada riwayat ini.

    </div>

@endif
    @endif

@endif

                    </div>

                </div>

            @empty

                <div class="tt-detail-empty">

                    Belum ada riwayat aktivitas.

                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================================
         FOOTER HALAMAN
    ========================================= --}}

    <div class="tt-detail-footer">

        <a href="{{ route('order.tanda-terima') }}"
           class="tt-detail-btn tt-detail-btn-secondary">

            Kembali ke Daftar Tanda Terima

        </a>

    </div>

</div>

@endsection
