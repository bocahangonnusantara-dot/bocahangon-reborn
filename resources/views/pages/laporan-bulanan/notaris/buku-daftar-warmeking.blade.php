
@extends('layouts.app')

@section('title', 'Buku Daftar Warmeking')
@section('page-title', 'Buku Daftar Warmeking')

@section('content')

<div class="buku-warmeking-page">

    {{-- HEADER HALAMAN --}}
    <div class="page-header no-print">
        <h1>Buku Daftar Warmeking</h1>
        <p>
            Buku register surat di bawah tangan yang dibukukan oleh Notaris.
        </p>
    </div>

    {{-- TOOLBAR --}}
    <div class="buku-warmeking-toolbar no-print">

        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn btn-light border">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-dark">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar Warmeking
        </button>

    </div>

    {{-- AREA BUKU REGISTER --}}
    <div class="buku-warmeking-container">

        <div class="buku-warmeking-kertas">

            {{-- JUDUL BUKU --}}
            <h2>
                BUKU DAFTAR
                <span>SURAT DI BAWAH TANGAN YANG DIBUKUKAN</span>
            </h2>

            {{-- IDENTITAS KANTOR --}}
            <div class="buku-warmeking-identitas">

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
            <div class="buku-warmeking-table-wrapper">

                <table class="tabel-buku-warmeking">

                    <thead>
                        <tr>
                            <th rowspan="2" class="kolom-nomor">
                                Nomor<br>Urut
                            </th>

                            <th rowspan="2" class="kolom-tanggal-surat">
                                Tanggal<br>Surat
                            </th>

                            <th rowspan="2" class="kolom-tanggal-daftar">
                                Tanggal<br>Didaftarkan
                            </th>

                            <th rowspan="2" class="kolom-sifat">
                                Sifat Surat
                            </th>

                            <th rowspan="2" class="kolom-nama">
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
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>

                </table>

            </div>

            {{-- CATATAN --}}
            <div class="buku-warmeking-catatan">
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
