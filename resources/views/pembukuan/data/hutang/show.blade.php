@extends('layouts.app')

@section('page-title', 'Detail Data Hutang')

@section('content')

@php

    $rupiah = static fn ($nilai) =>
        'Rp ' . number_format($nilai ?? 0, 0, ',', '.');

    $daftarStatus = [
        'belum_dibayar' => 'Belum Dibayar',
        'dibayar_sebagian' => 'Dibayar Sebagian',
        'lunas' => 'Lunas',
    ];

    $status = $hutang->status_pelunasan;

@endphp

<div class="data-hutang-detail-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-hutang-detail-header">

        <div>

            <div class="data-hutang-detail-breadcrumb">

                Pembukuan / Data / Hutang / Detail

            </div>

            <h1>Detail Data Hutang</h1>

            <p>
                Informasi pencatatan, pembayaran,
                dan riwayat kewajiban kantor.
            </p>

        </div>

        <a href="{{ route('pembukuan.data.hutang') }}"
           class="data-hutang-detail-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. NOTIFIKASI
    ========================================== --}}

    @if (session('success'))

        <div class="data-hutang-detail-success"
             role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================
         03. IDENTITAS HUTANG
    ========================================== --}}

    <div class="data-hutang-detail-identitas">

        <div>

            <span>Nomor Hutang</span>

            <h2>{{ $hutang->nomor_hutang }}</h2>

            <p>{{ $hutang->nama_kreditur }}</p>

        </div>

        <div class="data-hutang-detail-status-group">

            <span class="data-hutang-detail-status
                         data-hutang-detail-status-{{ $status }}">

                {{ $daftarStatus[$status] ?? 'Tidak Diketahui' }}

            </span>

            @if ($hutang->is_jatuh_tempo)

                <span class="data-hutang-detail-overdue">

                    Lewat Jatuh Tempo

                </span>

            @endif

        </div>

    </div>


    {{-- =========================================
         04. RINGKASAN NOMINAL
    ========================================== --}}

    <div class="data-hutang-detail-ringkasan">

        <div class="data-hutang-detail-ringkasan-item">

            <span>Nominal Hutang</span>

            <strong>
                {{ $rupiah($hutang->nominal_hutang) }}
            </strong>

        </div>

        <div class="data-hutang-detail-ringkasan-item">

            <span>Total Pembayaran</span>

            <strong>
                {{ $rupiah($hutang->total_pembayaran) }}
            </strong>

        </div>

        <div class="data-hutang-detail-ringkasan-item
                    data-hutang-detail-ringkasan-sisa">

            <span>Sisa Hutang</span>

            <strong>
                {{ $rupiah($hutang->sisa_hutang) }}
            </strong>

        </div>

    </div>


    {{-- =========================================
         05. PROGRES PELUNASAN
    ========================================== --}}

    <div class="data-hutang-detail-progres">

        <div class="data-hutang-detail-progres-header">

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

        <div class="data-hutang-detail-progress-track"
             role="progressbar"
             aria-label="Progres Pelunasan"
             aria-valuemin="0"
             aria-valuemax="100"
             aria-valuenow="{{ $persentasePelunasan }}">

            <div class="data-hutang-detail-progress-fill"
                 style="width: {{ $persentasePelunasan }}%;">

            </div>

        </div>

    </div>


    {{-- =========================================
         06. INFORMASI HUTANG DAN KREDITUR
    ========================================== --}}

    <div class="data-hutang-detail-grid">


        {{-- INFORMASI HUTANG --}}

        <section class="data-hutang-detail-card">

            <h3>Informasi Hutang</h3>

            <div class="data-hutang-detail-fields">

                <div class="data-hutang-detail-field">

                    <span>Nomor Hutang</span>

                    <strong>
                        {{ $hutang->nomor_hutang }}
                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Tanggal Hutang</span>

                    <strong>
                        {{ $hutang->tanggal_hutang?->format('d-m-Y') ?? '-' }}
                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Akun Hutang</span>

                    <strong>

                        {{ $hutang->akun?->kode_akun }}
                        -
                        {{ $hutang->akun?->nama_akun }}

                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Tanggal Jatuh Tempo</span>

                    <strong>

                        {{ $hutang->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}

                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Nomor Referensi</span>

                    <strong>
                        {{ $hutang->nomor_referensi ?: '-' }}
                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Sumber Pencatatan</span>

                    <strong>

                        {{ ucfirst($hutang->sumber_pencatatan) }}

                    </strong>

                </div>

                @if ($hutang->sumber_modul)

                    <div class="data-hutang-detail-field">

                        <span>Modul Sumber</span>

                        <strong>
                            {{ $hutang->sumber_modul }}
                        </strong>

                    </div>

                @endif

                <div class="data-hutang-detail-field">

                    <span>Dicatat Oleh</span>

                    <strong>
                        {{ $hutang->pengguna?->name ?? '-' }}
                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Waktu Pencatatan</span>

                    <strong>

                        {{ $hutang->created_at?->format('d-m-Y H:i:s') ?? '-' }}

                    </strong>

                </div>

            </div>

        </section>


        {{-- INFORMASI KREDITUR --}}

        <section class="data-hutang-detail-card">

            <h3>Informasi Kreditur</h3>

            <div class="data-hutang-detail-fields">

                <div class="data-hutang-detail-field">

                    <span>Nama Kreditur</span>

                    <strong>
                        {{ $hutang->nama_kreditur }}
                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Kontak Kreditur</span>

                    <strong>
                        {{ $hutang->kontak_kreditur ?: '-' }}
                    </strong>

                </div>

                <div class="data-hutang-detail-field">

                    <span>Alamat Kreditur</span>

                   <div class="data-hutang-detail-multiline">{{ $hutang->alamat_kreditur ?: '-' }}</div>

                </div>

            </div>

            <div class="data-hutang-detail-subsection">

                <h3>Uraian Hutang</h3>

                <div class="data-hutang-detail-multiline">{{ $hutang->uraian }}</div>

            </div>

            <div class="data-hutang-detail-subsection">

                <h3>Keterangan</h3>

                <div class="data-hutang-detail-multiline">{{ $hutang->keterangan ?: '-' }}</div>

            </div>

        </section>

    </div>


    {{-- =========================================
         07. RIWAYAT PEMBAYARAN
    ========================================== --}}

    <section class="data-hutang-detail-card">

        <div class="data-hutang-detail-section-header">

            <div>

                <h3>Riwayat Pembayaran</h3>

                <p>
                    Daftar pembayaran yang telah dicatat
                    untuk hutang ini.
                </p>

            </div>

            <span class="data-hutang-detail-count">

                {{ $hutang->pembayaran->count() }}
                Pembayaran

            </span>

        </div>

        <div class="data-hutang-detail-table-wrapper">

            <table class="data-hutang-detail-table">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th>Tanggal</th>

                        <th>Nomor Referensi</th>

                        <th>
                            Pembayaran<br>(Rp)
                        </th>

                        <th>Keterangan</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($hutang->pembayaran as $pembayaran)

                        <tr>

                            <td class="data-hutang-detail-center">

                                {{ $loop->iteration }}

                            </td>

                            <td class="data-hutang-detail-center">

                                {{ $pembayaran->tanggal_pembayaran?->format('d-m-Y') ?? '-' }}

                            </td>

                            <td>

                                {{ $pembayaran->nomor_referensi ?: '-' }}

                            </td>

                            <td class="data-hutang-detail-nominal">

                                {{ number_format(
                                    $pembayaran->nominal_pembayaran,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </td>

                            <td>

                                {{ $pembayaran->keterangan ?: '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="data-hutang-detail-empty">

                                <strong>
                                    Belum Ada Pembayaran
                                </strong>

                                <span>
                                    Belum terdapat pembayaran
                                    yang dicatat untuk hutang ini.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

                <tfoot>

                    <tr>

                        <th colspan="3">

                            Total Pembayaran

                        </th>

                        <td class="data-hutang-detail-nominal">

                            {{ number_format(
                                $hutang->total_pembayaran,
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

    <section class="data-hutang-detail-card">

        <div class="data-hutang-detail-section-header">

            <div>

                <h3>Riwayat Aktivitas</h3>

                <p>
                    Catatan aktivitas administrasi
                    terhadap Data Hutang.
                </p>

            </div>

            <span class="data-hutang-detail-count">

                {{ $hutang->riwayat->count() }}
                Aktivitas

            </span>

        </div>

        <div class="data-hutang-detail-timeline">

            @forelse ($hutang->riwayat as $riwayat)

                <div class="data-hutang-detail-timeline-item">

                    <div class="data-hutang-detail-timeline-dot">
                    </div>

                    <div class="data-hutang-detail-timeline-content">

                        <strong>

                            {{ match ($riwayat->jenis_aktivitas) {
                                'buat' => 'Pencatatan Data Hutang',
                                'edit' => 'Perubahan Data Hutang',
                                'pembayaran' => 'Pencatatan Pembayaran Hutang',
                                default => ucfirst($riwayat->jenis_aktivitas),
                            } }}

                        </strong>

                        <p>

                            Oleh {{ $riwayat->nama_pengguna }}

                        </p>

                        @if ($riwayat->alasan)

                            <div class="data-hutang-detail-alasan">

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

                <div class="data-hutang-detail-empty">

                    Belum ada riwayat aktivitas.

                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================================
         09. TOMBOL AKSI
    ========================================== --}}

    <div class="data-hutang-detail-actions">

        <a href="{{ route('pembukuan.data.hutang') }}"
           class="data-hutang-detail-btn-kembali">

            &larr; Kembali ke Daftar Hutang

        </a>

        <div class="data-hutang-detail-actions-right">

            <a href="{{ route('pembukuan.data.hutang.edit', ['hutangId' => $hutang->id]) }}"
   class="data-hutang-detail-btn-edit">

    Edit Hutang

</a>

            
@if ($hutang->status_pelunasan !== 'lunas')

    <a href="{{ route(
        'pembukuan.data.hutang.pembayaran.create',
        ['hutangId' => $hutang->id]
    ) }}"
       class="data-hutang-detail-btn-bayar">

        + Catat Pembayaran

    </a>

@else

    <button type="button"
            class="data-hutang-detail-btn-bayar"
            disabled>

        + Catat Pembayaran

    </button>

@endif


        </div>

    </div>

</div>

@endsection