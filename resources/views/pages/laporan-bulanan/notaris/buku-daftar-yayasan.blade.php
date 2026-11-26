
@extends('layouts.app')

@section('title', 'Buku Daftar Yayasan')
@section('page-title', 'Buku Daftar Yayasan')

@section('content')

<div class="buku-yayasan-page">

    {{-- HEADER HALAMAN --}}
    <div class="page-header no-print">
        <h1>Buku Daftar Yayasan</h1>
        <p>
            Buku register pencatatan akta pendirian dan perubahan Yayasan.
        </p>
    </div>

    {{-- TOOLBAR --}}
    <div class="buku-yayasan-toolbar no-print">

        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn btn-light border">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-dark">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar Yayasan
        </button>

    </div>

    {{-- AREA KERTAS --}}
    <div class="buku-yayasan-container">

        <div class="buku-yayasan-kertas">

            {{-- JUDUL --}}
            <h2>
                BUKU DAFTAR YAYASAN
            </h2>

            {{-- IDENTITAS KANTOR --}}
            <div class="buku-yayasan-identitas">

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
            <div class="buku-yayasan-table-wrapper">

                <table class="tabel-buku-yayasan">

                    <thead>
                        <tr>
                            <th rowspan="2" class="kolom-urut">
                                Nomor<br>Urut
                            </th>

                            <th rowspan="2">
                                Tanggal<br>Akta
                            </th>

                            <th rowspan="2">
                                Nama Yayasan
                            </th>

                            <th rowspan="2">
                                Nama Pendiri
                            </th>

                            <th rowspan="2">
                                Nomor Akta<br>Repertorium
                            </th>

                            <th rowspan="2">
                                Alamat<br>Yayasan
                            </th>

                            <th rowspan="2">
                                Status<br>Yayasan
                            </th>

                            <th rowspan="2">
                                Pengesahan<br>Menkumham RI
                            </th>

                            <th rowspan="2">
                                Tanggal<br>Perubahan
                            </th>

                            <th rowspan="2">
                                Keterangan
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
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>

                </table>

            </div>

            {{-- CATATAN --}}
            <div class="buku-yayasan-catatan">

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
