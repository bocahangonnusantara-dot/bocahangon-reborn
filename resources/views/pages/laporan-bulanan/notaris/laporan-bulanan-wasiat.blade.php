
@extends('layouts.app')

@section('title', 'Laporan Bulanan Wasiat')
@section('page-title', 'Laporan Bulanan Wasiat')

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

<div class="laporan-wasiat-page">

    @php
    // m12r1b2c_direct_preview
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
            <a data-m12-action="pdf" target="_blank" rel="noopener" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none" href="{{ route('laporan-bulanan.preview-output', array_merge($m12Period, ['book'=>'wasiat','mode'=>'pdf'])) }}">PDF</a>
            <a data-m12-action="cetak" target="_blank" rel="noopener" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none" href="{{ route('laporan-bulanan.preview-output', array_merge($m12Period, ['book'=>'wasiat','mode'=>'cetak'])) }}">Cetak</a>
        </div>
    </div>
    <p>Pratinjau format tabel. Data belum terintegrasi; PDF dan Cetak tersedia sebagai pratinjau, bukan laporan resmi.</p>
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
                {{-- Data belum terintegrasi --}}
            </tbody>
        </table>

    </div>
</div>
@endsection
