
@extends('layouts.app')

@section('title', 'Buku Daftar CV')
@section('page-title', 'Buku Daftar CV')

@section('content')
@php
    $m1204Identity = app(\App\Services\LaporanBulananIdentityService::class)->resolve();
@endphp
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


<div class="page-header">
    <h1>Buku Daftar CV</h1>
    <p>Buku register pencatatan akta pendirian dan perubahan CV.</p>
</div>

<div class="buku-akta-container buku-cv-container">

    {{-- TOOLBAR --}}
    {{-- m12r1b2a: shared period contract --}}
@php
    // m12r1b2br1_direct_preview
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
            <a data-m12-action="pdf" target="_blank" rel="noopener" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none" href="{{ route('laporan-bulanan.preview-output', array_merge($m12Period, ['book'=>'buku-daftar-cv','mode'=>'pdf'])) }}">PDF</a>
            <a data-m12-action="cetak" target="_blank" rel="noopener" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none" href="{{ route('laporan-bulanan.preview-output', array_merge($m12Period, ['book'=>'buku-daftar-cv','mode'=>'cetak'])) }}">Cetak</a>
        </div>
    </div>
    <p>Pratinjau format tabel. Data belum terintegrasi; PDF dan Cetak tersedia sebagai pratinjau, bukan laporan resmi.</p>
</div>


    {{-- AREA KERTAS --}}
    <div class="buku-akta-kertas buku-cv-kertas">

        <h2>BUKU DAFTAR CV</h2>

        <div class="buku-cv-identitas">
            <span>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '............................................................' }}</span>
            <span>Tahun: {{ $m12Year ?? 'Semua tahun' }}</span>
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

                

                {{-- Data otomatis setelah integrasi --}}

            </tbody>

        </table>

        <div class="buku-cv-catatan">
            <span>Catatan:</span>
            <div></div>
        </div>

    </div>

</div>

@endsection