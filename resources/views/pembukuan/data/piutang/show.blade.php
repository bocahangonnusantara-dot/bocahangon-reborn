@extends('layouts.app')

@section('page-title', 'Detail Data Piutang')

@section('content')

@php

    $rupiah = static fn ($nilai) =>
        'Rp ' . number_format($nilai ?? 0, 0, ',', '.');

    $daftarStatus = [
        'belum_dibayar' => 'Belum Dibayar',
        'dibayar_sebagian' => 'Dibayar Sebagian',
        'lunas' => 'Lunas',
    ];

    $status = $piutang->status_pelunasan;

@endphp

<div class="data-piutang-detail-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-piutang-detail-header">

        <div>

            <div class="data-piutang-detail-breadcrumb">

                Pembukuan / Data / Piutang / Detail

            </div>

            <h1>Detail Data Piutang</h1>

            <p>
                Informasi pencatatan, penerimaan,
                dan riwayat hak tagih kantor.
            </p>

        </div>

        <a href="{{ route('pembukuan.data.piutang') }}"
           class="data-piutang-detail-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. NOTIFIKASI
    ========================================== --}}

    @if (session('success'))

        <div class="data-piutang-detail-success"
             role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================
         03. IDENTITAS PIUTANG
    ========================================== --}}

    <div class="data-piutang-detail-identitas">

        <div>

            <span>Nomor Piutang</span>

            <h2>{{ $piutang->nomor_piutang }}</h2>

            <p>{{ $piutang->nama_debitur }}</p>

        </div>

        <div class="data-piutang-detail-status-group">

            <span class="data-piutang-detail-status
                         data-piutang-detail-status-{{ $status }}">

                {{ $daftarStatus[$status] ?? 'Tidak Diketahui' }}

            </span>

            @if ($piutang->is_jatuh_tempo)

                <span class="data-piutang-detail-overdue">

                    Lewat Jatuh Tempo

                </span>

            @endif

        </div>

    </div>


    {{-- =========================================
         04. RINGKASAN NOMINAL
    ========================================== --}}

    <div class="data-piutang-detail-ringkasan">

        <div class="data-piutang-detail-ringkasan-item">

            <span>Nominal Piutang</span>

            <strong>
                {{ $rupiah($piutang->nominal_piutang) }}
            </strong>

        </div>

        <div class="data-piutang-detail-ringkasan-item">

            <span>Total Penerimaan</span>

            <strong>
                {{ $rupiah($piutang->total_penerimaan) }}
            </strong>

        </div>

        <div class="data-piutang-detail-ringkasan-item
                    data-piutang-detail-ringkasan-sisa">

            <span>Sisa Piutang</span>

            <strong>
                {{ $rupiah($piutang->sisa_piutang) }}
            </strong>

        </div>

    </div>


    {{-- =========================================
         05. PROGRES PELUNASAN
    ========================================== --}}

    <div class="data-piutang-detail-progres">

        <div class="data-piutang-detail-progres-header">

            <span>Progres Pelunasan</span>

            <strong>

                {{ number_format(
                    $persentasePelunasan,
                    2,
                    ',',
                    '.'
                ) }}%

            </strong>

        </div>

        <div class="data-piutang-detail-progress-track"
             role="progressbar"
             aria-label="Progres Pelunasan"
             aria-valuemin="0"
             aria-valuemax="100"
             aria-valuenow="{{ $persentasePelunasan }}">

            <div class="data-piutang-detail-progress-fill"
                 style="width: {{ $persentasePelunasan }}%;">

            </div>

        </div>

    </div>


    {{-- =========================================
         06. INFORMASI PIUTANG DAN DEBITUR
    ========================================== --}}

    <div class="data-piutang-detail-grid">


        {{-- INFORMASI PIUTANG --}}

        <section class="data-piutang-detail-card">

            <h3>Informasi Piutang</h3>

            <div class="data-piutang-detail-fields">

                <div class="data-piutang-detail-field">

                    <span>Nomor Piutang</span>

                    <strong>
                        {{ $piutang->nomor_piutang }}
                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Tanggal Piutang</span>

                    <strong>
                        {{ $piutang->tanggal_piutang?->format('d-m-Y') ?? '-' }}
                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Akun Piutang</span>

                    <strong>

                        {{ $piutang->akun?->kode_akun }}
                        -
                        {{ $piutang->akun?->nama_akun }}

                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Tanggal Jatuh Tempo</span>

                    <strong>

                        {{ $piutang->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}

                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Nomor Referensi</span>

                    <strong>
                        {{ $piutang->nomor_referensi ?: '-' }}
                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Sumber Pencatatan</span>

                    <strong>

                        {{ ucfirst($piutang->sumber_pencatatan) }}

                    </strong>

                </div>

                @if ($piutang->sumber_modul)

                    <div class="data-piutang-detail-field">

                        <span>Modul Sumber</span>

                        <strong>
                            {{ $piutang->sumber_modul }}
                        </strong>

                    </div>

                @endif

                <div class="data-piutang-detail-field">

                    <span>Dicatat Oleh</span>

                    <strong>
                        {{ $piutang->pengguna?->name ?? '-' }}
                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Waktu Pencatatan</span>

                    <strong>

                        {{ $piutang->created_at?->format('d-m-Y H:i:s') ?? '-' }}

                    </strong>

                </div>

            </div>

        </section>


        {{-- INFORMASI DEBITUR --}}

        <section class="data-piutang-detail-card">

            <h3>Informasi Debitur</h3>

            <div class="data-piutang-detail-fields">

                <div class="data-piutang-detail-field">

                    <span>Nama Debitur</span>

                    <strong>
                        {{ $piutang->nama_debitur }}
                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Kontak Debitur</span>

                    <strong>
                        {{ $piutang->kontak_debitur ?: '-' }}
                    </strong>

                </div>

                <div class="data-piutang-detail-field">

                    <span>Alamat Debitur</span>

                   <div class="data-piutang-detail-multiline">{{ $piutang->alamat_debitur ?: '-' }}</div>

                </div>

            </div>

            <div class="data-piutang-detail-subsection">

                <h3>Uraian Piutang</h3>

                <div class="data-piutang-detail-multiline">{{ $piutang->uraian }}</div>

            </div>

            <div class="data-piutang-detail-subsection">

                <h3>Keterangan</h3>

                <div class="data-piutang-detail-multiline">{{ $piutang->keterangan ?: '-' }}</div>

            </div>

        </section>

    </div>


    {{-- =========================================
         07. RIWAYAT PENERIMAAN
    ========================================== --}}

    <section class="data-piutang-detail-card">

        <div class="data-piutang-detail-section-header">

            <div>

                <h3>Riwayat Penerimaan</h3>

                <p>
                    Daftar penerimaan yang telah dicatat
                    untuk piutang ini.
                </p>

            </div>

            <span class="data-piutang-detail-count">

                {{ $piutang->penerimaan->count() }}
                Penerimaan

            </span>

        </div>

        <div class="data-piutang-detail-table-wrapper">

            <table class="data-piutang-detail-table">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th>Tanggal</th>

                        <th>Nomor Referensi</th>

                        <th>
                            Penerimaan<br>(Rp)
                        </th>

                        <th>Keterangan</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($piutang->penerimaan as $penerimaan)

                        <tr>

                            <td class="data-piutang-detail-center">

                                {{ $loop->iteration }}

                            </td>

                            <td class="data-piutang-detail-center">

                                {{ $penerimaan->tanggal_penerimaan?->format('d-m-Y') ?? '-' }}

                            </td>

                            <td>

                                {{ $penerimaan->nomor_referensi ?: '-' }}

                            </td>

                            <td class="data-piutang-detail-nominal">

                                {{ number_format(
                                    $penerimaan->nominal_penerimaan,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </td>

                            <td>

                                {{ $penerimaan->keterangan ?: '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="data-piutang-detail-empty">

                                <strong>
                                    Belum Ada Penerimaan
                                </strong>

                                <span>
                                    Belum terdapat penerimaan
                                    yang dicatat untuk piutang ini.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

                <tfoot>

                    <tr>

                        <th colspan="3">

                            Total Penerimaan

                        </th>

                        <td class="data-piutang-detail-nominal">

                            {{ number_format(
                                $piutang->total_penerimaan,
                                0,
                                ',',
                                '.'
                            ) }}

                        </td>

                        <td></td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </section>


    {{-- =========================================
         08. RIWAYAT AKTIVITAS
    ========================================== --}}

    <section class="data-piutang-detail-card">

        <div class="data-piutang-detail-section-header">

            <div>

                <h3>Riwayat Aktivitas</h3>

                <p>
                    Catatan aktivitas administrasi
                    terhadap Data Piutang.
                </p>

            </div>

            <span class="data-piutang-detail-count">

                {{ $piutang->riwayat->count() }}
                Aktivitas

            </span>

        </div>

        <div class="data-piutang-detail-timeline">

            @forelse ($piutang->riwayat as $riwayat)

                <div class="data-piutang-detail-timeline-item">

                    <div class="data-piutang-detail-timeline-dot">
                    </div>

                    <div class="data-piutang-detail-timeline-content">

                        <strong>

                            {{ match ($riwayat->jenis_aktivitas) {
                                'buat' => 'Pencatatan Data Piutang',
                                'edit' => 'Perubahan Data Piutang',
                                'penerimaan' => 'Pencatatan Penerimaan Piutang',
                                default => ucfirst($riwayat->jenis_aktivitas),
                            } }}

                        </strong>

                        <p>

                            Oleh {{ $riwayat->nama_pengguna }}

                        </p>

                        @if ($riwayat->alasan)

                            <div class="data-piutang-detail-alasan">

                                <span>Alasan:</span>

                                {{ $riwayat->alasan }}

                            </div>

                        @endif

                        <small>

                            {{ $riwayat->created_at?->format('d-m-Y | H:i:s') ?? '-' }}

                        </small>

                    </div>

                </div>

            @empty

                <div class="data-piutang-detail-empty">

                    Belum ada riwayat aktivitas.

                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================================
         09. TOMBOL AKSI
    ========================================== --}}

    <div class="data-piutang-detail-actions">

        <a href="{{ route('pembukuan.data.piutang') }}"
           class="data-piutang-detail-btn-kembali">

            &larr; Kembali ke Daftar Piutang

        </a>

        <div class="data-piutang-detail-actions-right">

            <a href="{{ route('pembukuan.data.piutang.edit', ['piutangId' => $piutang->id]) }}"
   class="data-piutang-detail-btn-edit">

    Edit Piutang

</a>

            
@if ($piutang->status_pelunasan !== 'lunas')

    <a href="{{ route(
        'pembukuan.data.piutang.penerimaan.create',
        ['piutangId' => $piutang->id]
    ) }}"
       class="data-piutang-detail-btn-bayar">

        + Catat Penerimaan

    </a>

@else

    <button type="button"
            class="data-piutang-detail-btn-bayar"
            disabled>

        + Catat Penerimaan

    </button>

@endif


        </div>

    </div>

</div>

@endsection