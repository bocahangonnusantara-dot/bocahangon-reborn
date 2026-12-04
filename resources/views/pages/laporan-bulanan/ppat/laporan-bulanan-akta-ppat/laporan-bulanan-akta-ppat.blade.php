@extends('layouts.app')

@section('title', 'Laporan Bulanan Akta PPAT')
@section('page-title', 'Laporan Bulanan Akta PPAT')

@section('content')

<div class="laporan-ppat-page">

    {{-- TOOLBAR --}}
    <div class="laporan-ppat-toolbar no-print">
        <a href="{{ route('laporan-bulanan.ppat.index') }}" class="btn-kembali-ppat">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <button type="button" class="btn-cetak-ppat" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak
        </button>
    </div>

    {{-- LEMBAR LAPORAN --}}
    <div class="laporan-ppat-sheet">

        <div class="laporan-ppat-heading">
            <h2>
                LAPORAN BULANAN PEMBUATAN AKTA
                PEJABAT PEMBUAT AKTA TANAH (PPAT)
            </h2>

            <h3>
                BULAN ................................
                TAHUN ................................
            </h3>
        </div>

        <table class="laporan-ppat-table">
            <thead>
                {{-- HEADER KELOMPOK --}}
                <tr>
                    <th rowspan="2" class="col-urut">NOMOR URUT</th>

                    <th colspan="2">AKTA</th>

                    <th rowspan="2" class="col-bentuk">
                        BENTUK<br>PERBUATAN<br>HUKUM
                    </th>

                    <th colspan="2">NAMA, ALAMAT</th>

                    <th rowspan="2" class="col-jenis-hak">
                        JENIS DAN<br>NOMOR HAK
                    </th>

                    <th rowspan="2" class="col-letak">
                        LETAK TANAH DAN<br>BANGUNAN
                    </th>

                    <th colspan="2">LUAS (M2)</th>

                    <th rowspan="2" class="col-nilai">
                        NILAI/HARGA TRANSAKSI
                        PEROLEHAN/PENGALIHAN HAK
                    </th>

                    <th colspan="2">SPPT PBB</th>

                    <th colspan="2">SSP</th>

                    <th colspan="2">SSB</th>

                    <th rowspan="2" class="col-keterangan">
                        KETERANGAN
                    </th>
                </tr>

                {{-- SUB HEADER --}}
                <tr>
                    <th class="col-akta-no">NO.</th>
                    <th class="col-akta-tanggal">TANGGAL</th>

                    <th class="col-pihak">
                        PIHAK YANG<br>
                        MENGALIHKAN/MEMBERIKAN
                    </th>

                    <th class="col-pihak">
                        PIHAK YANG<br>
                        MENERIMA
                    </th>

                    <th class="col-luas">TANAH</th>
                    <th class="col-luas">BGN</th>

                    <th class="col-pajak">NOP/TAHUN</th>
                    <th class="col-pajak">NJOP Rp.</th>

                    <th class="col-pajak">TANGGAL</th>
                    <th class="col-pajak">Rp.</th>

                    <th class="col-pajak">TANGGAL</th>
                    <th class="col-pajak">Rp.</th>
                </tr>

                {{-- NOMOR KOLOM --}}
                <tr class="nomor-kolom">
                    @for ($kolom = 1; $kolom <= 18; $kolom++)
                        <th>{{ $kolom }}</th>
                    @endfor
                </tr>
            </thead>

            <tbody>
                @for ($i = 1; $i <= 10; $i++)
                    <tr>
                        @for ($kolom = 1; $kolom <= 18; $kolom++)
                            <td>
                                @if ($kolom === 1)
                                    {{ $i }}
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endfor
            </tbody>
        </table>

    </div>
</div>

@endsection