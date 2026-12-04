
@extends('layouts.app')

@section('title', 'Copi Collationne')
@section('page-title', 'Copi Collationne')

@section('content')
<div class="copi-page">

    <div class="copi-toolbar no-print">
        <a href="{{ route('laporan-bulanan.notaris.index') }}" class="btn-kembali">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" class="btn-cetak" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak
        </button>
    </div>

    <div class="copi-sheet">
        <h2 class="copi-title">COPI COLLATIONNE</h2>

        <table class="copi-table">
            <thead>
                <tr>
                    <th rowspan="2" class="col-urut">NOMOR<br>URUT</th>
                    <th colspan="2">AKTA</th>
                    <th colspan="2">SURAT</th>
                    <th rowspan="2" class="col-ringkas">ISI RINGKAS</th>
                    <th rowspan="2" class="col-penghadap">PENGHADAP</th>
                    <th rowspan="2" class="col-keterangan">KETERANGAN</th>
                </tr>
                <tr>
                    <th class="col-nomor">NOMOR</th>
                    <th class="col-tanggal">TANGGAL</th>
                    <th class="col-nomor">NOMOR</th>
                    <th class="col-tanggal">TANGGAL</th>
                </tr>
            </thead>

            <tbody>
                @for ($i = 1; $i <= 10; $i++)
                    <tr>
                        <td class="nomor-urut">{{ $i }}</td>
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
