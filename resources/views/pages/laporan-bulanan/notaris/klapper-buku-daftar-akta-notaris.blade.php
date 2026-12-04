
@extends('layouts.app')

@section('title', 'Klapper Buku Daftar Akta Notaris')
@section('page-title', 'Klapper Buku Daftar Akta Notaris')

@section('content')
<div class="klapper-akta-page">

    <div class="klapper-akta-toolbar no-print">
        <a href="{{ route('laporan-bulanan.notaris.index') }}" class="btn-kembali">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" class="btn-cetak" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak
        </button>
    </div>

    <div class="klapper-akta-sheet">

        <h2 class="klapper-akta-title">
            KLAPPER
            <span>BUKU DAFTAR AKTA NOTARIS</span>
        </h2>

        <table class="klapper-akta-table">
            <thead>
                <tr>
                    <th class="col-urut">NOMOR<br>URUT</th>
                    <th class="col-penghadap">
                        NAMA PENGHADAP/<br>YANG DIWAKILI
                    </th>
                    <th class="col-sifat">SIFAT SURAT</th>
                    <th class="col-tanggal">TANGGAL AKTA</th>
                    <th class="col-akta">NO. AKTA</th>
                    <th class="col-repertorium">
                        NOMOR PADA<br>REPERTORIUM
                    </th>
                </tr>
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
                    </tr>
                @endfor
            </tbody>
        </table>

    </div>
</div>
@endsection
