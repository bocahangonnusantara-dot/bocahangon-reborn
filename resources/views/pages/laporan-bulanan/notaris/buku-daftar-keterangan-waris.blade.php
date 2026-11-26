
@extends('layouts.app')

@section('title', 'Buku Daftar Keterangan Waris')
@section('page-title', 'Buku Daftar Keterangan Waris')

@section('content')
<div class="buku-waris-page">

    <div class="buku-waris-toolbar no-print">
        <button type="button" class="btn-cetak" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak
        </button>
    </div>

    <div class="buku-waris-sheet">

        <h2 class="buku-waris-title">
            BUKU DAFTAR
            <span>KETERANGAN WARIS</span>
        </h2>

        <table class="buku-waris-table">
            <thead>
                <tr>
                    <th rowspan="2" class="col-urut">NOMOR<br>URUT</th>
                    <th rowspan="2" class="col-tanggal">TANGGAL AKTA</th>
                    <th rowspan="2" class="col-nomor">NOMOR AKTA</th>
                    <th rowspan="2" class="col-jenis">JENIS AKTA</th>
                    <th rowspan="2" class="col-almarhum">NAMA<br>ALMARHUM</th>
                    <th rowspan="2" class="col-penerima">PENERIMA<br>WARIS</th>
                    <th rowspan="2" class="col-hubungan">
                        HUBUNGAN DENGAN<br>ALMARHUM
                    </th>
                    <th rowspan="2" class="col-keterangan">KETERANGAN</th>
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
                    </tr>
                @endfor
            </tbody>
        </table>

    </div>
</div>
@endsection
