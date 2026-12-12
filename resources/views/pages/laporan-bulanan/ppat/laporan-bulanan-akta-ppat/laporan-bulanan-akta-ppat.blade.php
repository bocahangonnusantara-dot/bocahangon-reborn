@extends('layouts.app')

@section('title', 'Laporan Bulanan Akta PPAT')
@section('page-title', 'Laporan Bulanan Akta PPAT')

@section('content')
<style>
/* m1203b2-action-colors */
a[data-m12-action="preview"] { background:#293653 !important; color:#fff !important; border-color:#293653 !important; }
a[data-m12-action="preview"]:hover { background:#1E293F !important; border-color:#1E293F !important; }
a[data-m12-action="pdf"] { background:#B8323D !important; color:#fff !important; border-color:#B8323D !important; }
a[data-m12-action="pdf"]:hover { background:#962832 !important; border-color:#962832 !important; }
a[data-m12-action="cetak"] { background:#E9B949 !important; color:#242424 !important; border-color:#E9B949 !important; }
a[data-m12-action="cetak"]:hover { background:#D5A32F !important; border-color:#D5A32F !important; }
a[data-m12-action="kembali"] { background:#64748B !important; color:#fff !important; border-color:#64748B !important; }
a[data-m12-action="kembali"]:hover { background:#475569 !important; border-color:#475569 !important; }
a[data-m12-action]:focus-visible { outline:2px solid #2563eb; outline-offset:3px; }
a[data-m12-action][aria-disabled="true"],a[data-m12-action][aria-disabled="true"]:hover { background:#e5e7eb !important; color:#64748b !important; border-color:#cbd5e1 !important; cursor:not-allowed; }
</style>


<div class="laporan-ppat-page">

    @php
    // m12r1b3_direct_preview
    $m12Months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $m12MaxYear = now()->year;
    $m12RawMonth = request()->query('bulan');
    $m12RawYear = request()->query('tahun');
    $m12Month = is_string($m12RawMonth) && preg_match('/^(?:[1-9]|1[0-2])$/D', $m12RawMonth) ? (int)$m12RawMonth : null;
    $m12Year = is_string($m12RawYear) && preg_match('/^[0-9]{4}$/D', $m12RawYear) && (int)$m12RawYear >= 2000 && (int)$m12RawYear <= $m12MaxYear ? (int)$m12RawYear : null;
    $m12Period = array_filter(['bulan'=>$m12Month,'tahun'=>$m12Year], static fn($v) => $v !== null);
@endphp
<div class="no-print" style="margin:16px 0;padding:16px;border:1px solid #dbe1ea;border-radius:12px;background:#fff;color:#263451">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px">
        <div style="font-weight:600">Periode: {{ $m12Months[$m12Month] ?? 'Semua bulan' }} / {{ $m12Year ?? 'Semua tahun' }}</div>
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px">
            <a data-m12-action="kembali" href="{{ route('laporan-bulanan.index', $m12Period) }}" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none">Kembali ke Dashboard</a>
            <a data-m12-action="pdf" target="_blank" rel="noopener" href="{{ route('laporan-bulanan.preview-output', array_merge(['book'=>'akta-ppat','mode'=>'pdf'], $m12Period)) }}" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none">PDF</a>
            <a data-m12-action="cetak" target="_blank" rel="noopener" href="{{ route('laporan-bulanan.preview-output', array_merge(['book'=>'akta-ppat','mode'=>'cetak'], $m12Period)) }}" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none">Cetak</a>
        </div>
    </div>
    <p>Pratinjau format tabel. Data belum terintegrasi; PDF dan Cetak tersedia sebagai pratinjau, bukan laporan resmi.</p>
</div>


    {{-- LEMBAR LAPORAN --}}
    <div class="laporan-ppat-sheet">

        <div class="laporan-ppat-heading">
            {{-- m1204d-identity --}}
            @php
                $m1204Identity = app(\App\Services\LaporanBulananIdentityService::class)->resolve();
            @endphp
            <div style="text-align:left;margin-bottom:12px;overflow-wrap:anywhere">
                <div>Nama PPAT: {{ $m1204Identity['nama'] ?: '............................................................' }}</div>
                <div>Alamat Kantor: {{ $m1204Identity['alamat'] ?: '............................................................' }}</div>
                <div>Wilayah Kerja PPAT: {{ $m1204Identity['wilayah_ppat'] ?: '............................................................' }}</div>
            </div>
            <h2>
                LAPORAN BULANAN PEMBUATAN AKTA
                PEJABAT PEMBUAT AKTA TANAH (PPAT)
            </h2>

            <h3>
                BULAN {{ $m12Months[$m12Month] ?? 'Semua bulan' }}
                TAHUN {{ $m12Year ?? 'Semua tahun' }}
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
                {{-- Data belum terintegrasi --}}
            </tbody>
        </table>

    </div>
</div>

@endsection