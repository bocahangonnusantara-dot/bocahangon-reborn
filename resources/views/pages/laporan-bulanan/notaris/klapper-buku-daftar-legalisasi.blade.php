
@extends('layouts.app')

@section('title', 'Klapper Buku Daftar Legalisasi')
@section('page-title', 'Klapper Buku Daftar Legalisasi')

@section('content')
<div class="klapper-legalisasi-page">

    <div class="klapper-legalisasi-toolbar no-print">
        <a href="{{ route('laporan-bulanan.notaris.index') }}" class="btn-kembali">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" class="btn-cetak" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak
        </button>
    </div>

    <div class="klapper-legalisasi-sheet">

        <h2 class="klapper-legalisasi-title">
            KLAPPER
            <span>BUKU DAFTAR</span>
            <span>SURAT DI BAWAH TANGAN YANG DISAHKAN</span>
        </h2>

        <table class="klapper-legalisasi-table">
            <thead>
                <tr>
                    <th class="col-urut">NOMOR URUT</th>
                    <th class="col-penghadap">
                        NAMA PENGHADAP/<br>YANG DIWAKILI
                    </th>
                    <th class="col-sifat">SIFAT SURAT</th>
                    <th class="col-pengesahan">
                        TANGGAL DAN NOMOR<br>PENGESAHAN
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
                    </tr>
                @endfor
            </tbody>
        </table>

    </div>
</div>
@endsection
