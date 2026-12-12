
@extends('layouts.app')

@section('title', 'Laporan Bulanan Akta Notaris')
@section('page-title', 'Laporan Bulanan Akta Notaris')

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



<div class="laporan-akta-notaris-page">

    {{-- ==================================================
         HEADER HALAMAN
    =================================================== --}}
    <div class="page-header">
        <h1>Laporan Bulanan Akta Notaris</h1>
        <p>
            Pengelolaan dan pencatatan laporan bulanan akta
            Notaris berdasarkan periode pembukuan.
        </p>
    </div>


@php
    // m12r1b2c_r1_complete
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
            <a data-m12-action="pdf" target="_blank" rel="noopener" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none" href="{{ route('laporan-bulanan.preview-output', array_merge($m12Period, ['book'=>'akta-notaris','mode'=>'pdf'])) }}">PDF</a>
            <a data-m12-action="cetak" target="_blank" rel="noopener" style="display:inline-block;background:#263451;color:#fff;padding:9px 14px;border-radius:6px;text-decoration:none" href="{{ route('laporan-bulanan.preview-output', array_merge($m12Period, ['book'=>'akta-notaris','mode'=>'cetak'])) }}">Cetak</a>
        </div>
    </div>
    <p>Format tabel tersedia; identitas kantor dan data akta belum terintegrasi. PDF dan Cetak tersedia sebagai pratinjau, bukan laporan resmi.</p>
</div>

    {{-- ==================================================
         HASIL LAPORAN
    =================================================== --}}
    <div class="laporan-akta-notaris-panel">

        {{-- JUDUL AREA LAPORAN --}}
        <div class="laporan-akta-notaris-panel-header">

            <div>

                <h3>
                    <i class="fas fa-file-alt"></i>
                    Daftar Laporan Bulanan Akta Notaris
                </h3>

                <p id="periodeLaporan">
                    Periode:
                    {{ $m12Months[$m12Month] ?? 'Semua bulan' }} / {{ $m12Year ?? 'Semua tahun' }}
                </p>

            </div>

        </div>


        {{-- AREA DOKUMEN --}}
        <div
            id="areaLaporanAktaNotaris"
            class="laporan-akta-notaris-document"
        >

            <style>
                #areaLaporanAktaNotaris .m12-report { min-width: 900px; color:#111; background:#fff; font-family:"Times New Roman",serif; padding:20px; }
                #areaLaporanAktaNotaris .m12-head { display:grid; grid-template-columns:55% 45%; gap:0; line-height:1.5; }
                #areaLaporanAktaNotaris .m12-title { text-align:center; margin:24px 0; font-size:22px; font-weight:bold; line-height:1.4; }
                #areaLaporanAktaNotaris .m12-table { width:100%; border-collapse:collapse; table-layout:fixed; font-size:14px; }
                #areaLaporanAktaNotaris .m12-table th, #areaLaporanAktaNotaris .m12-table td { border:1px solid #111; padding:6px; overflow-wrap:anywhere; color:#111; background:#fff; }
                #areaLaporanAktaNotaris .m12-table th { text-align:center; font-weight:normal; vertical-align:middle; }
                #areaLaporanAktaNotaris .m12-sign { width:45%; margin:32px 0 0 auto; text-align:center; line-height:1.6; }
            </style>
            <div style="overflow-x:auto">
                <div class="m12-report">
                    <div class="m12-head">
                        <div>Nama : {{ $m1204Identity['nama'] ?: '[Nama Notaris]' }}<br>Alamat : {{ $m1204Identity['alamat'] ?: '[Alamat Kantor Notaris]' }}</div>
                        <div>Kepada<br>Yth. Ketua Majelis Pengawas Daerah (MPD)<br>&emsp; Ikatan Notaris Indonesia (INI)<br>&emsp; Di Tempat</div>
                    </div>
                    <h2 class="m12-title">LAPORAN BULANAN AKTA NOTARIS<br>BULAN {{ strtoupper($m12Months[$m12Month] ?? 'Semua bulan') }} TAHUN {{ $m12Year ?? 'Semua tahun' }}</h2>
                    <table class="m12-table" aria-label="Laporan Bulanan Akta Notaris">
                        <colgroup><col style="width:6.5%"><col style="width:8%"><col style="width:10%"><col style="width:30.5%"><col style="width:23.5%"><col style="width:21.5%"></colgroup>
                        <thead>
                            <tr><th rowspan="2" scope="col">NOMOR<br>URUT</th><th colspan="2" scope="colgroup">AKTA</th><th rowspan="2" scope="col">JENIS AKTA</th><th colspan="2" scope="colgroup">PARA PIHAK</th></tr>
                            <tr><th scope="col">TANGGAL</th><th scope="col">NOMOR</th><th scope="col">PIHAK PERTAMA</th><th scope="col">PIHAK KEDUA</th></tr>
                        </thead>
                        <tbody><tr><td colspan="6" style="text-align:center;padding:24px">Data akta belum terintegrasi.</td></tr></tbody>
                    </table>
                    <div class="m12-sign">{{ $m1204Identity['tempat'] ?: '[Tempat]' }}, ............................<br>NOTARIS {{ mb_strtoupper($m1204Identity['kedudukan_notaris']) ?: '[KEDUDUKAN]' }}<div style="height:85px"></div>{{ mb_strtoupper($m1204Identity['nama']) ?: '[NAMA LENGKAP NOTARIS DAN GELAR]' }}</div>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
