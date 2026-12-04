
@extends('layouts.app')

@section('title', 'Buku Daftar CV')
@section('page-title', 'Buku Daftar CV')

@section('content')

<div class="page-header">
    <h1>Buku Daftar CV</h1>
    <p>Buku register pencatatan akta pendirian dan perubahan CV.</p>
</div>

<div class="buku-akta-container buku-cv-container">

    {{-- TOOLBAR --}}
    <div class="buku-akta-toolbar no-print">

        <a href="{{ route('laporan-bulanan.notaris.index') }}"
           class="btn-kembali-buku">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar CV
        </button>

    </div>

    {{-- AREA KERTAS --}}
    <div class="buku-akta-kertas buku-cv-kertas">

        <h2>BUKU DAFTAR CV</h2>

        <div class="buku-cv-identitas">
            <span>Nama Kantor Notaris: ............................................................</span>
            <span>Tahun: ........................</span>
        </div>

        <table class="tabel-buku-akta tabel-buku-cv">

            <colgroup>
                <col style="width: 7%">
                <col style="width: 11%">
                <col style="width: 12%">
                <col style="width: 15%">
                <col style="width: 10%">
                <col style="width: 10%">
                <col style="width: 18%">
                <col style="width: 17%">
            </colgroup>

            <thead>
                <tr>
                    <th rowspan="2">Nomor<br>Urut</th>

                    <th rowspan="2">Tanggal<br>Akta</th>

                    <th rowspan="2">Nomor Akta<br>Repertorium</th>

                    <th rowspan="2">Nama CV</th>

                    <th colspan="2">Pengesahan</th>

                    <th rowspan="2">Alamat CV</th>

                    <th rowspan="2">Keterangan</th>
                </tr>

                <tr>
                    <th>Nomor</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody id="daftar-cv-body">

                {{-- Baris kosong untuk pengisian register --}}

                @for ($i = 1; $i <= 10; $i++)
                    <tr>
                        <td>{{ $i }}</td>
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

        <div class="buku-cv-catatan">
            <span>Catatan:</span>
            <div></div>
        </div>

    </div>

</div>

@endsection
