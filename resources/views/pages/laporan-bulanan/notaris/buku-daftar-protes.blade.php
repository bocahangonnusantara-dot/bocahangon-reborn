
@extends('layouts.app')

@section('title', 'Buku Daftar Protes')
@section('page-title', 'Buku Daftar Protes')

@section('content')

<div class="buku-protes-page">

    {{-- HEADER HALAMAN --}}
    <div class="page-header no-print">
        <h1>Buku Daftar Protes</h1>
        <p>
            Buku register pencatatan akta protes wesel dan cheque.
        </p>
    </div>

    {{-- TOOLBAR --}}
    <div class="buku-protes-toolbar no-print">

        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn btn-light border">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-dark">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar Protes
        </button>

    </div>

    {{-- AREA KERTAS --}}
    <div class="buku-protes-container">

        <div class="buku-protes-kertas">

            {{-- JUDUL --}}
            <h2>BUKU DAFTAR PROTES</h2>

            {{-- IDENTITAS KANTOR --}}
            <div class="buku-protes-identitas">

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
            <div class="buku-protes-table-wrapper">

                <table class="tabel-buku-protes">

                    <thead>
                        <tr>
                            <th rowspan="2" class="kolom-urut">
                                Nomor<br>Urut
                            </th>

                            <th rowspan="2" class="kolom-nomor-akta">
                                Nomor<br>Akta
                            </th>

                            <th rowspan="2" class="kolom-tanggal">
                                Tanggal
                            </th>

                            <th rowspan="2" class="kolom-yang-ditagih">
                                Yang Ditagih
                            </th>

                            <th rowspan="2" class="kolom-yang-menagih">
                                Yang Menagih
                            </th>

                            <th rowspan="2" class="kolom-tanggal-wesel">
                                Tanggal<br>Wesel/Cheque
                            </th>

                            <th rowspan="2" class="kolom-jatuh-tempo">
                                Tanggal Jatuh Tempo<br>Wesel/Cheque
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
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor

                    </tbody>

                </table>

            </div>

            {{-- CATATAN --}}
            <div class="buku-protes-catatan">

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
