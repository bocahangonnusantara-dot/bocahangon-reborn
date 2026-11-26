
@extends('layouts.app')

@section('title', 'Laporan Bulanan Akta Notaris')
@section('page-title', 'Laporan Bulanan Akta Notaris')

@section('content')

@php
    $daftarBulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $bulanAktif = now()->month;
    $tahunAktif = now()->year;
@endphp

<div class="laporan-akta-notaris-page">

    {{-- ==================================================
         HEADER HALAMAN
    =================================================== --}}
    <div class="page-header">
        <h1>Laporan Bulanan Akta Notaris</h1>
        <p>
            Pengelolaan dan pencatatan laporan bulanan akta
            Notaris berdasarkan periode pembukuan.
        </p>
    </div>


    {{-- ==================================================
         TOOLBAR
    =================================================== --}}
    <div class="laporan-akta-notaris-toolbar">

        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn btn-light border">

            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>

        </a>

    </div>


    {{-- ==================================================
         PENGATURAN LAPORAN
    =================================================== --}}
    <div class="laporan-akta-notaris-panel">

        <div class="laporan-akta-notaris-panel-header">

            <div>
                <h3>
                    <i class="fas fa-calendar-alt"></i>
                    Pengaturan Laporan
                </h3>

                <p>
                    Tentukan bulan dan tahun laporan yang ingin ditampilkan.
                </p>
            </div>

        </div>


        <div class="laporan-akta-notaris-filter">

            {{-- PILIH BULAN --}}
            <div class="form-group">

                <label for="bulanLaporan">
                    Bulan Laporan
                </label>

                <select
                    id="bulanLaporan"
                    name="bulan"
                    class="form-select"
                >

                    @foreach ($daftarBulan as $nomor => $nama)
                        <option
                            value="{{ $nomor }}"
                            {{ $nomor == $bulanAktif ? 'selected' : '' }}
                        >
                            {{ $nama }}
                        </option>
                    @endforeach

                </select>

            </div>


            {{-- PILIH TAHUN --}}
            <div class="form-group">

                <label for="tahunLaporan">
                    Tahun Laporan
                </label>

                <select
                    id="tahunLaporan"
                    name="tahun"
                    class="form-select"
                >

                    @for ($tahun = $tahunAktif; $tahun >= $tahunAktif - 10; $tahun--)
                        <option
                            value="{{ $tahun }}"
                            {{ $tahun == $tahunAktif ? 'selected' : '' }}
                        >
                            {{ $tahun }}
                        </option>
                    @endfor

                </select>

            </div>


            {{-- TOMBOL AKSI --}}
            <div class="form-group laporan-akta-notaris-filter-action">

                <button
                    type="button"
                    id="btnTampilkanLaporan"
                    class="btn btn-primary"
                >

                    <i class="fas fa-search"></i>
                    Tampilkan Laporan

                </button>


                <button
                    type="button"
                    id="btnCetakLaporan"
                    class="btn btn-dark"
                >

                    <i class="fas fa-print"></i>
                    Cetak Laporan

                </button>

            </div>

        </div>

    </div>


    {{-- ==================================================
         HASIL LAPORAN
    =================================================== --}}
    <div class="laporan-akta-notaris-panel">

        {{-- JUDUL AREA LAPORAN --}}
        <div class="laporan-akta-notaris-panel-header">

            <div>

                <h3>
                    <i class="fas fa-file-alt"></i>
                    Daftar Laporan Bulanan Akta Notaris
                </h3>

                <p id="periodeLaporan">
                    Periode:
                    {{ $daftarBulan[$bulanAktif] }}
                    {{ $tahunAktif }}
                </p>

            </div>

        </div>


        {{-- AREA DOKUMEN --}}
        <div
            id="areaLaporanAktaNotaris"
            class="laporan-akta-notaris-document"
        >

            {{-- KEPALA DOKUMEN --}}
            <div class="laporan-akta-notaris-document-header">

                <h2>
                    LAPORAN BULANAN AKTA NOTARIS
                </h2>

                <p id="periodeDokumen">
                    PERIODE
                    {{ strtoupper($daftarBulan[$bulanAktif]) }}
                    {{ $tahunAktif }}
                </p>

            </div>


            {{-- ISI LAPORAN --}}
            <div
                id="isiLaporanAktaNotaris"
                class="laporan-akta-notaris-document-body"
            >

                <div class="laporan-akta-notaris-empty">

                    <i class="fas fa-file-alt"></i>

                    <h4>
                        Belum Ada Data Laporan
                    </h4>

                    <p>
                        Data laporan bulanan akta Notaris akan
                        ditampilkan di bagian ini setelah tersedia.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
