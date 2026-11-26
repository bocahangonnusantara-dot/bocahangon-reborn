
@extends('layouts.app')

@section('title', 'Buku Daftar PT')
@section('page-title', 'Buku Daftar PT')

@section('content')

<div class="buku-pt-page">

    {{-- HEADER HALAMAN --}}
    <div class="page-header no-print">
        <h1>Buku Daftar Perseroan Terbatas</h1>
        <p>
            Buku register pencatatan akta pendirian dan perubahan
            Perseroan Terbatas.
        </p>
    </div>

    {{-- TOOLBAR --}}
    <div class="buku-pt-toolbar no-print">
        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn btn-light border">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" onclick="window.print()"
                class="btn btn-dark">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar PT
        </button>
    </div>

    {{-- KERTAS REGISTER --}}
    <div class="buku-pt-container">

        <div class="buku-pt-kertas">

            <h2>BUKU DAFTAR PERSEROAN TERBATAS</h2>

            {{-- IDENTITAS KANTOR --}}
            <div class="buku-pt-identitas">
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
            <div class="buku-pt-table-wrapper">

                <table class="tabel-buku-pt">

                    <thead>
                        <tr>
                            <th rowspan="2" class="kolom-urut">
                                Nomor<br>Urut
                            </th>

                            <th colspan="2">
                                Akta
                            </th>

                            <th rowspan="2">
                                Nama Perseroan<br>Terbatas
                            </th>

                            <th rowspan="2">
                                Nama Pemegang Saham,<br>
                                Direksi dan Komisaris
                            </th>

                            <th rowspan="2">
                                NPWP
                            </th>

                            <th rowspan="2">
                                Alamat Perseroan
                            </th>

                            <th colspan="2">
                                Pengesahan Menkumham RI
                            </th>

                            <th rowspan="2">
                                Keterangan
                            </th>
                        </tr>

                        <tr>
                            <th>Tanggal</th>
                            <th>Nomor</th>
                            <th>Nomor</th>
                            <th>Tanggal</th>
                        </tr>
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
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>

                </table>

            </div>

            {{-- CATATAN --}}
            <div class="buku-pt-catatan">
                <strong>Catatan:</strong>
                <div>
                    ........................................................................................................................................................................................
                </div>
                <div>
                    ........................................................................................................................................................................................
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
