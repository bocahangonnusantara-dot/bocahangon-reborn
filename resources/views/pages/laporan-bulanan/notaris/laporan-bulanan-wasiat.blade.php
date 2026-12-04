
@extends('layouts.app')

@section('title', 'Laporan Bulanan Wasiat')
@section('page-title', 'Laporan Bulanan Wasiat')

@section('content')
<div class="laporan-wasiat-page">

    <div class="laporan-wasiat-toolbar no-print">
        <a href="{{ route('laporan-bulanan.notaris.index') }}" class="btn-kembali">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" class="btn-cetak" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak
        </button>
    </div>

    <div class="laporan-wasiat-sheet">

        <h2 class="laporan-wasiat-title">
            LAPORAN BULANAN WASIAT
        </h2>

        <table class="laporan-wasiat-table">
            <thead>
                <tr>
                    <th rowspan="3" class="col-no">NO.</th>

                    <th colspan="6">
                        YANG MEMBUAT SURAT / YANG MEWARISKAN
                    </th>

                    <th colspan="4">
                        AKTA WASIAT
                    </th>

                    <th rowspan="3" class="col-notaris">
                        NAMA &amp; KEDUDUKAN NOTARIS<br>
                        YANG MEMBUAT AKTA WASIAT
                    </th>
                </tr>

                <tr>
                    <th rowspan="2" class="col-nama">NAMA LENGKAP</th>
                    <th rowspan="2" class="col-dahulu">DAHULU BERNAMA</th>
                    <th rowspan="2" class="col-tempat">TEMPAT LAHIR</th>
                    <th rowspan="2" class="col-tanggal-lahir">TANGGAL LAHIR</th>
                    <th rowspan="2" class="col-pekerjaan">PEKERJAAN</th>
                    <th rowspan="2" class="col-alamat">ALAMAT TERAKHIR</th>

                    <th rowspan="2" class="col-no-akta">NO. AKTA</th>
                    <th rowspan="2" class="col-tanggal-akta">TANGGAL AKTA</th>
                    <th rowspan="2" class="col-ref">NO. REF</th>
                    <th rowspan="2" class="col-jenis">JENIS AKTA</th>
                </tr>

                <tr></tr>
            </thead>

            <tbody>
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
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
        </table>

    </div>
</div>
@endsection
