
@extends('layouts.app')

@section('title', 'Buku Daftar Legalisasi')
@section('page-title', 'Buku Daftar Legalisasi')

@section('content')

<div class="buku-legalisasi-page">

    {{-- HEADER HALAMAN --}}
    <div class="page-header no-print">
        <h1>Buku Daftar Legalisasi</h1>
        <p>
            Buku register surat di bawah tangan yang disahkan oleh Notaris.
        </p>
    </div>

    {{-- TOOLBAR --}}
    <div class="buku-legalisasi-toolbar no-print">

        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn btn-light border">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-dark">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar Legalisasi
        </button>

    </div>

    {{-- AREA KERTAS --}}
    <div class="buku-legalisasi-container">

        <div class="buku-legalisasi-kertas">

            {{-- JUDUL SESUAI PDF --}}
            <h2>
                BUKU DAFTAR
                <span>SURAT DI BAWAH TANGAN YANG DISAHKAN</span>
            </h2>

            {{-- IDENTITAS KANTOR --}}
            <div class="buku-legalisasi-identitas">

                <div>
                    Nama Kantor Notaris:
                    <span>....................................................</span>
                </div>

                <div>
                    Tahun:
                    <span>....................</span>
                </div>

            </div>

            {{-- TABEL REGISTER --}}
            <div class="buku-legalisasi-table-wrapper">

                <table class="tabel-buku-legalisasi">

                    <thead>
                        <tr>
                            <th rowspan="2" class="kolom-nomor">
                                Nomor<br>Urut
                            </th>

                            <th rowspan="2" class="kolom-tanggal">
                                Tanggal
                            </th>

                            <th rowspan="2" class="kolom-sifat">
                                Sifat Surat
                            </th>

                            <th rowspan="2" class="kolom-penandatangan">
                                Nama yang Menandatangani
                                dan/atau yang Diwakili/Kuasa
                            </th>
                        </tr>
                        <tr></tr>
                    </thead>

                    <tbody>
                        @for ($i = 1; $i <= 10; $i++)
                            <tr>
                                <td class="text-center">{{ $i }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>

                </table>

            </div>

            {{-- CATATAN --}}
            <div class="buku-legalisasi-catatan">
                <strong>Catatan:</strong>

                <div>
                    ........................................................................................................................................................
                </div>

                <div>
                    ........................................................................................................................................................
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
