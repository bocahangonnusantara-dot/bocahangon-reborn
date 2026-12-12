<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pratinjau laporan</title><style>
@page { size:{{ $paper }} {{ $orientation }}; margin:{{ in_array($book, ['buku-daftar-akta-ppat','akta-ppat'], true) ? '10mm' : '15mm 10mm' }}; }
body {font-family:DejaVu Serif,serif;font-size:9pt;color:#111;}
h1 {text-align:center;font-size:14pt;} .period,.notice {text-align:center;} .notice {font-weight:bold;margin-bottom:12pt;}
table {width:100%;border-collapse:collapse;table-layout:fixed;} th,td {border:0.5pt solid #222;padding:4pt;overflow-wrap:break-word;vertical-align:top;} th {text-align:center;} thead {display:table-header-group;} tr {page-break-inside:avoid;}
@media print {.print-control {display:none;}}
.report-meta td {border:0; padding:0; vertical-align:top;} .report-sign {width:45%;margin:24pt 0 0 55%;text-align:center;page-break-inside:avoid;}
.laporan-ppat-table th {font-family:DejaVu Serif,serif;font-size:8pt;line-height:1.2;padding:2pt;vertical-align:middle;overflow-wrap:normal;word-break:normal;} .laporan-ppat-table td {padding:2pt;}
</style></head><body>
@if ($mode === 'cetak')
<div class="print-control" id="m12032d-controls"><button type="button" id="m12032d-print">Cetak ulang / buka dialog printer</button> <button type="button" id="m12032d-close">Tutup tab</button></div>
@endif
<div class="notice">PRATINJAU FORMAT - BUKAN LAPORAN RESMI</div>
@if ($book === 'buku-daftar-akta')
<h1>BUKU DAFTAR AKTA NOTARIS</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<table class="tabel-buku-akta">

            <colgroup>
                <col style="width:10%">
                <col style="width:12%">
                <col style="width:15%">
                <col style="width:28%">
                <col style="width:35%">
            </colgroup>

            <thead>
                <tr>
                    <th style="width:10.00000%">Nomor<br>Urut</th>
                    <th style="width:12.00000%">Nomor<br>Bulanan</th>
                    <th style="width:15.00000%">Tanggal<br>Akta</th>
                    <th style="width:28.00000%">Sifat Surat</th>
                    <th style="width:35.00000%">
                        Nama Penghadap<br>
                        dan atau yang diwakili/kuasa
                    </th>
                </tr>
            </thead>

            <tbody><tr><td colspan="5">Data belum terintegrasi.</td></tr></tbody>

        </table>
@endif
@if ($book === 'buku-daftar-cv')
<h1>BUKU DAFTAR CV</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<p>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '........................................' }} &nbsp; Tahun: {{ $yearLabel }}</p>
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
                    <th rowspan="2" style="width:7.00000%">Nomor<br>Urut</th>

                    <th rowspan="2" style="width:11.00000%">Tanggal<br>Akta</th>

                    <th rowspan="2" style="width:12.00000%">Nomor Akta<br>Repertorium</th>

                    <th rowspan="2" style="width:15.00000%">Nama CV</th>

                    <th colspan="2" style="width:20.00000%">Pengesahan</th>

                    <th rowspan="2" style="width:18.00000%">Alamat CV</th>

                    <th rowspan="2" style="width:17.00000%">Keterangan</th>
                </tr>

                <tr>
                    <th style="width:10.00000%">Nomor</th>
                    <th style="width:10.00000%">Tanggal</th>
                </tr>
            </thead>

            <tbody><tr><td colspan="8">Data belum terintegrasi.</td></tr></tbody>

        </table>
<p>Catatan: ........................................................................................................................</p>
@endif
@if ($book === 'buku-daftar-pt')
<h1>BUKU DAFTAR PERSEROAN TERBATAS</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<p>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '........................................' }} &nbsp; Tahun: {{ $yearLabel }}</p>
<table class="tabel-buku-pt">

                    <colgroup><col style="width:5%"><col style="width:9%"><col style="width:8%"><col style="width:13%"><col style="width:17%"><col style="width:9%"><col style="width:13%"><col style="width:9%"><col style="width:9%"><col style="width:8%"></colgroup><thead>
                        <tr>
                            <th rowspan="2" class="kolom-urut" style="width:5.00000%">
                                Nomor<br>Urut
                            </th>

                            <th colspan="2" style="width:17.00000%">
                                Akta
                            </th>

                            <th rowspan="2" style="width:13.00000%">
                                Nama Perseroan<br>Terbatas
                            </th>

                            <th rowspan="2" style="width:17.00000%">
                                Nama Pemegang Saham,<br>
                                Direksi dan Komisaris
                            </th>

                            <th rowspan="2" style="width:9.00000%">
                                NPWP
                            </th>

                            <th rowspan="2" style="width:13.00000%">
                                Alamat Perseroan
                            </th>

                            <th colspan="2" style="width:18.00000%">
                                Pengesahan Menkumham RI
                            </th>

                            <th rowspan="2" style="width:8.00000%">
                                Keterangan
                            </th>
                        </tr>

                        <tr>
                            <th style="width:9.00000%">Tanggal</th>
                            <th style="width:8.00000%">Nomor</th>
                            <th style="width:9.00000%">Nomor</th>
                            <th style="width:9.00000%">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody><tr><td colspan="10">Data belum terintegrasi.</td></tr></tbody>

                </table>
<p>Catatan: ........................................................................................................................</p>
@endif
@if ($book === 'buku-daftar-yayasan')
<h1>BUKU DAFTAR YAYASAN</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<p>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '........................................' }} &nbsp; Tahun: {{ $yearLabel }}</p>
<table class="tabel-buku-yayasan">

                    <colgroup><col style="width:5%"><col style="width:9%"><col style="width:12%"><col style="width:12%"><col style="width:10%"><col style="width:14%"><col style="width:8%"><col style="width:12%"><col style="width:9%"><col style="width:9%"></colgroup><thead>
                        <tr>
                            <th class="kolom-urut" style="width:5.00000%">
                                Nomor<br>Urut
                            </th>

                            <th style="width:9.00000%">
                                Tanggal<br>Akta
                            </th>

                            <th style="width:12.00000%">
                                Nama Yayasan
                            </th>

                            <th style="width:12.00000%">
                                Nama Pendiri
                            </th>

                            <th style="width:10.00000%">
                                Nomor Akta<br>Repertorium
                            </th>

                            <th style="width:14.00000%">
                                Alamat<br>Yayasan
                            </th>

                            <th style="width:8.00000%">
                                Status<br>Yayasan
                            </th>

                            <th style="width:12.00000%">
                                Pengesahan<br>Menkumham RI
                            </th>

                            <th style="width:9.00000%">
                                Tanggal<br>Perubahan
                            </th>

                            <th style="width:9.00000%">
                                Keterangan
                            </th>
                        </tr>

                        
                    </thead>

                    <tbody><tr><td colspan="10">Data belum terintegrasi.</td></tr></tbody>

                </table>
<p>Catatan: ........................................................................................................................</p>
@endif
@if ($book === 'buku-daftar-legalisasi')
<h1>BUKU DAFTAR SURAT DI BAWAH TANGAN YANG DISAHKAN</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<p>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '........................................' }} &nbsp; Tahun: {{ $yearLabel }}</p>
<table class="tabel-buku-legalisasi"><colgroup><col style="width:10.58824%"><col style="width:18.82353%"><col style="width:28.23529%"><col style="width:42.35294%"></colgroup>

                    <thead>
                        <tr>
                            <th class="kolom-nomor" style="width:10.58824%">
                                Nomor<br>Urut
                            </th>

                            <th class="kolom-tanggal" style="width:18.82353%">
                                Tanggal
                            </th>

                            <th class="kolom-sifat" style="width:28.23529%">
                                Sifat Surat
                            </th>

                            <th class="kolom-penandatangan" style="width:42.35294%">
                                Nama yang Menandatangani
                                dan/atau yang Diwakili/Kuasa
                            </th>
                        </tr>
                        
                    </thead>

                    <tbody><tr><td colspan="4">Data belum terintegrasi.</td></tr></tbody>

                </table>
<p>Catatan: ........................................................................................................................</p>
@endif
@if ($book === 'buku-daftar-warmeking')
<h1>BUKU DAFTAR SURAT DI BAWAH TANGAN YANG DIBUKUKAN</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<p>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '........................................' }} &nbsp; Tahun: {{ $yearLabel }}</p>
<table class="tabel-buku-warmeking"><colgroup><col style="width:8.94737%"><col style="width:15.26316%"><col style="width:17.36842%"><col style="width:23.15789%"><col style="width:35.26316%"></colgroup>

                    <thead>
                        <tr>
                            <th class="kolom-nomor" style="width:8.94737%">
                                Nomor<br>Urut
                            </th>

                            <th class="kolom-tanggal-surat" style="width:15.26316%">
                                Tanggal<br>Surat
                            </th>

                            <th class="kolom-tanggal-daftar" style="width:17.36842%">
                                Tanggal<br>Didaftarkan
                            </th>

                            <th class="kolom-sifat" style="width:23.15789%">
                                Sifat Surat
                            </th>

                            <th class="kolom-nama" style="width:35.26316%">
                                Nama yang Menandatangani
                                dan/atau yang Diwakili/Kuasa
                            </th>
                        </tr>
                        
                    </thead>

                    <tbody><tr><td colspan="5">Data belum terintegrasi.</td></tr></tbody>

                </table>
<p>Catatan: ........................................................................................................................</p>
@endif
@if ($book === 'buku-daftar-protes')
<h1>BUKU DAFTAR PROTES</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<p>Nama Kantor Notaris: {{ $m1204Identity['nama'] ?: '........................................' }} &nbsp; Tahun: {{ $yearLabel }}</p>
<table class="tabel-buku-protes"><colgroup><col style="width:6.28019%"><col style="width:9.66184%"><col style="width:10.62802%"><col style="width:18.35749%"><col style="width:18.35749%"><col style="width:16.42512%"><col style="width:20.28986%"></colgroup>

                    <thead>
                        <tr>
                            <th class="kolom-urut" style="width:6.28019%">
                                Nomor<br>Urut
                            </th>

                            <th class="kolom-nomor-akta" style="width:9.66184%">
                                Nomor<br>Akta
                            </th>

                            <th class="kolom-tanggal" style="width:10.62802%">
                                Tanggal
                            </th>

                            <th class="kolom-yang-ditagih" style="width:18.35749%">
                                Yang Ditagih
                            </th>

                            <th class="kolom-yang-menagih" style="width:18.35749%">
                                Yang Menagih
                            </th>

                            <th class="kolom-tanggal-wesel" style="width:16.42512%">
                                Tanggal<br>Wesel/Cheque
                            </th>

                            <th class="kolom-jatuh-tempo" style="width:20.28986%">
                                Tanggal Jatuh Tempo<br>Wesel/Cheque
                            </th>
                        </tr>
                        
                    </thead>

                    <tbody><tr><td colspan="7">Data belum terintegrasi.</td></tr></tbody>

                </table>
<p>Catatan: ........................................................................................................................</p>
@endif
@if ($book === 'copi-collantionne')
<h1>COPI COLLATIONNE</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<table class="copi-table"><colgroup><col style="width:7.00000%"><col style="width:9.00000%"><col style="width:11.00000%"><col style="width:9.00000%"><col style="width:11.00000%"><col style="width:18.00000%"><col style="width:20.00000%"><col style="width:15.00000%"></colgroup>
            <thead>
                <tr>
                    <th rowspan="2" class="col-urut" style="width:7.00000%">NOMOR<br>URUT</th>
                    <th colspan="2" style="width:20.00000%">AKTA</th>
                    <th colspan="2" style="width:20.00000%">SURAT</th>
                    <th rowspan="2" class="col-ringkas" style="width:18.00000%">ISI RINGKAS</th>
                    <th rowspan="2" class="col-penghadap" style="width:20.00000%">PENGHADAP</th>
                    <th rowspan="2" class="col-keterangan" style="width:15.00000%">KETERANGAN</th>
                </tr>
                <tr>
                    <th class="col-nomor" style="width:9.00000%">NOMOR</th>
                    <th class="col-tanggal" style="width:11.00000%">TANGGAL</th>
                    <th class="col-nomor" style="width:9.00000%">NOMOR</th>
                    <th class="col-tanggal" style="width:11.00000%">TANGGAL</th>
                </tr>
            </thead>

            <tbody><tr><td colspan="8">Data belum terintegrasi.</td></tr></tbody>
        </table>
@endif
@if ($book === 'klapper-buku-daftar-akta-notaris')
<h1>KLAPPER BUKU DAFTAR AKTA NOTARIS</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<table class="klapper-akta-table"><colgroup><col style="width:8.00000%"><col style="width:27.00000%"><col style="width:17.00000%"><col style="width:16.00000%"><col style="width:13.00000%"><col style="width:19.00000%"></colgroup>
            <thead>
                <tr>
                    <th class="col-urut" style="width:8.00000%">NOMOR<br>URUT</th>
                    <th class="col-penghadap" style="width:27.00000%">
                        NAMA PENGHADAP/<br>YANG DIWAKILI
                    </th>
                    <th class="col-sifat" style="width:17.00000%">SIFAT SURAT</th>
                    <th class="col-tanggal" style="width:16.00000%">TANGGAL AKTA</th>
                    <th class="col-akta" style="width:13.00000%">NO. AKTA</th>
                    <th class="col-repertorium" style="width:19.00000%">
                        NOMOR PADA<br>REPERTORIUM
                    </th>
                </tr>
            </thead>

            <tbody><tr><td colspan="6">Data belum terintegrasi.</td></tr></tbody>
        </table>
@endif
@if ($book === 'klapper-legalisasi')
<h1>KLAPPER BUKU DAFTAR SURAT DI BAWAH TANGAN YANG DISAHKAN</h1>
<div class="period">Periode: {{ $periodLabel }}</div>
<table class="klapper-legalisasi-table"><colgroup><col style="width:13.00000%"><col style="width:32.00000%"><col style="width:25.00000%"><col style="width:30.00000%"></colgroup>
            <thead>
                <tr>
                    <th class="col-urut" style="width:13.00000%">NOMOR URUT</th>
                    <th class="col-penghadap" style="width:32.00000%">
                        NAMA PENGHADAP/<br>YANG DIWAKILI
                    </th>
                    <th class="col-sifat" style="width:25.00000%">SIFAT SURAT</th>
                    <th class="col-pengesahan" style="width:30.00000%">
                        TANGGAL DAN NOMOR<br>PENGESAHAN
                    </th>
                </tr>
            </thead>

            <tbody><tr><td colspan="4">Data belum terintegrasi.</td></tr></tbody>
        </table>
@endif
@if ($book === 'akta-notaris')
<table class="report-meta"><tr><td style="width:55%">Nama : {{ $m1204Identity['nama'] ?: '[Nama Notaris]' }}<br>Alamat : {{ $m1204Identity['alamat'] ?: '[Alamat Kantor Notaris]' }}</td><td style="width:45%">Kepada<br>Yth. Ketua Majelis Pengawas Daerah (MPD)<br>&emsp; Ikatan Notaris Indonesia (INI)<br>&emsp; Di Tempat</td></tr></table><h1>LAPORAN BULANAN AKTA NOTARIS<br>BULAN {{ strtoupper($monthLabel) }} TAHUN {{ strtoupper((string)$yearLabel) }}</h1>
<table class="m12-table" aria-label="Laporan Bulanan Akta Notaris">
                        
                        <colgroup><col style="width:6.50000%"><col style="width:8.00000%"><col style="width:10.00000%"><col style="width:30.50000%"><col style="width:23.50000%"><col style="width:21.50000%"></colgroup><thead>
                            <tr><th rowspan="2" scope="col" style="width:6.50000%">NOMOR<br>URUT</th><th colspan="2" scope="colgroup" style="width:18.00000%">AKTA</th><th rowspan="2" scope="col" style="width:30.50000%">JENIS AKTA</th><th colspan="2" scope="colgroup" style="width:45.00000%">PARA PIHAK</th></tr>
                            <tr><th scope="col" style="width:8.00000%">TANGGAL</th><th scope="col" style="width:10.00000%">NOMOR</th><th scope="col" style="width:23.50000%">PIHAK PERTAMA</th><th scope="col" style="width:21.50000%">PIHAK KEDUA</th></tr>
                        </thead>
                        <tbody><tr><td colspan="6">Data belum terintegrasi.</td></tr></tbody>
                    </table>
<div class="report-sign">{{ $m1204Identity['tempat'] ?: '[Tempat]' }}, ............................<br>NOTARIS {{ mb_strtoupper($m1204Identity['kedudukan_notaris']) ?: '[KEDUDUKAN]' }}<div style="height:64pt"></div>{{ mb_strtoupper($m1204Identity['nama']) ?: '[NAMA LENGKAP NOTARIS DAN GELAR]' }}</div>
@endif
@if ($book === 'wasiat')
<h1>LAPORAN BULANAN WASIAT</h1><div class="period">Periode: {{ $periodLabel }}</div>
<table class="laporan-wasiat-table">
            <colgroup><col style="width:3.00000%"><col style="width:10.00000%"><col style="width:8.00000%"><col style="width:7.00000%"><col style="width:7.00000%"><col style="width:8.00000%"><col style="width:12.00000%"><col style="width:7.00000%"><col style="width:8.00000%"><col style="width:5.00000%"><col style="width:8.00000%"><col style="width:17.00000%"></colgroup><thead>
                <tr>
                    <th rowspan="2" class="col-no" style="width:3.00000%">NO.</th>

                    <th colspan="6" style="width:52.00000%">
                        YANG MEMBUAT SURAT / YANG MEWARISKAN
                    </th>

                    <th colspan="4" style="width:28.00000%">
                        AKTA WASIAT
                    </th>

                    <th rowspan="2" class="col-notaris" style="width:17.00000%">
                        NAMA &amp; KEDUDUKAN NOTARIS<br>
                        YANG MEMBUAT AKTA WASIAT
                    </th>
                </tr>

                <tr>
                    <th class="col-nama" style="width:10.00000%">NAMA LENGKAP</th>
                    <th class="col-dahulu" style="width:8.00000%">DAHULU BERNAMA</th>
                    <th class="col-tempat" style="width:7.00000%">TEMPAT LAHIR</th>
                    <th class="col-tanggal-lahir" style="width:7.00000%">TANGGAL LAHIR</th>
                    <th class="col-pekerjaan" style="width:8.00000%">PEKERJAAN</th>
                    <th class="col-alamat" style="width:12.00000%">ALAMAT TERAKHIR</th>

                    <th class="col-no-akta" style="width:7.00000%">NO. AKTA</th>
                    <th class="col-tanggal-akta" style="width:8.00000%">TANGGAL AKTA</th>
                    <th class="col-ref" style="width:5.00000%">NO. REF</th>
                    <th class="col-jenis" style="width:8.00000%">JENIS AKTA</th>
                </tr>

                
            </thead>

            <tbody><tr><td colspan="12">Data belum terintegrasi.</td></tr></tbody>
        </table>

@endif
@if ($book === 'buku-daftar-keterangan-waris')
<h1>BUKU DAFTAR KETERANGAN WARIS</h1><div class="period">Periode: {{ $periodLabel }}</div>
<table class="buku-waris-table">
            <colgroup><col style="width:7.00000%"><col style="width:12.00000%"><col style="width:11.00000%"><col style="width:12.00000%"><col style="width:14.00000%"><col style="width:14.00000%"><col style="width:15.00000%"><col style="width:15.00000%"></colgroup><thead>
                <tr>
                    <th class="col-urut" style="width:7.00000%">NOMOR<br>URUT</th>
                    <th class="col-tanggal" style="width:12.00000%">TANGGAL AKTA</th>
                    <th class="col-nomor" style="width:11.00000%">NOMOR AKTA</th>
                    <th class="col-jenis" style="width:12.00000%">JENIS AKTA</th>
                    <th class="col-almarhum" style="width:14.00000%">NAMA<br>ALMARHUM</th>
                    <th class="col-penerima" style="width:14.00000%">PENERIMA<br>WARIS</th>
                    <th class="col-hubungan" style="width:15.00000%">
                        HUBUNGAN DENGAN<br>ALMARHUM
                    </th>
                    <th class="col-keterangan" style="width:15.00000%">KETERANGAN</th>
                </tr>
                
            </thead>

            <tbody><tr><td colspan="8">Data belum terintegrasi.</td></tr></tbody>
        </table>

@endif
@if ($mode === 'cetak')
<script>
(function () {
    'use strict';
    var started = false;
    var controls = document.getElementById('m12032d-controls');
    var printButton = document.getElementById('m12032d-print');
    var closeButton = document.getElementById('m12032d-close');
    function openPrint() {
        controls.style.visibility = 'hidden';
        try { window.print(); }
        finally { controls.style.visibility = 'visible'; }
    }
    printButton.addEventListener('click', openPrint);
    closeButton.addEventListener('click', function () { window.close(); });
    function start() {
        if (started) return;
        started = true;
        var ready = document.fonts ? document.fonts.ready : Promise.resolve();
        Promise.resolve(ready).catch(function () {}).then(function () {
            requestAnimationFrame(function () { requestAnimationFrame(openPrint); });
        });
    }
    if (document.readyState === 'complete') start();
    else window.addEventListener('load', start, { once: true });
})();
</script>
@endif
@if ($book === 'buku-daftar-akta-ppat')
<div style="text-align:left;margin-bottom:8pt;page-break-inside:avoid">
<div>Nama PPAT: {{ $m1204Identity['nama'] ?: '............................................................' }}</div>
<div>Alamat Kantor: {{ $m1204Identity['alamat'] ?: '............................................................' }}</div>
<div>Wilayah Kerja PPAT: {{ $m1204Identity['wilayah_ppat'] ?: '............................................................' }}</div>
</div>
<h1>BUKU DAFTAR AKTA PEJABAT PEMBUAT AKTA TANAH (PPAT)</h1>
<div class="period">@if ($monthLabel !== 'Semua bulan' && $yearLabel !== 'Semua tahun') BULAN {{ strtoupper($monthLabel) }} TAHUN {{ $yearLabel }} @else Periode: {{ $periodLabel }} @endif</div>
<table class="laporan-ppat-table"><colgroup><col style="width:3%"><col style="width:4%"><col style="width:5%"><col style="width:6%"><col style="width:9%"><col style="width:8%"><col style="width:6%"><col style="width:8%"><col style="width:4%"><col style="width:4%"><col style="width:8%"><col style="width:5%"><col style="width:5%"><col style="width:4%"><col style="width:4%"><col style="width:4%"><col style="width:4%"><col style="width:9%"></colgroup>
            <thead>
<tr class="ppat-width-guide" aria-hidden="true"><td style="width:3%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:5%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:6%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:9%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:8%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:6%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:8%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:8%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:5%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:5%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:9%;height:0;line-height:0;font-size:0;padding:0;border:0"></td></tr>
                <tr>
                    <th rowspan="2" class="col-urut">
                        NOMOR<br>URUT
                    </th>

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
                        NILAI/HARGA<br>TRANSAKSI<br>PEROLEHAN/<br>PENGALIHAN HAK
                    </th>

                    <th colspan="2">SPPT PBB</th>

                    <th colspan="2">SSP</th>

                    <th colspan="2">SSB</th>

                    <th rowspan="2" class="col-keterangan">
                        KETERANGAN
                    </th>
                </tr>

                <tr>
                    <th class="col-akta-no">NO.</th>
                    <th class="col-akta-tanggal">TANGGAL</th>

                    <th class="col-pihak">
                        PIHAK YANG<br><span style="white-space:nowrap">MENGALIHKAN/</span><br>MEMBERIKAN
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

                <tr class="nomor-kolom">
                    <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th><th>12</th><th>13</th><th>14</th><th>15</th><th>16</th><th>17</th><th>18</th>
                </tr>
            </thead>

            <tbody><tr><td colspan="18">Data belum terintegrasi.</td></tr></tbody>
        </table>
@endif
@if ($book === 'akta-ppat')
<div style="text-align:left;margin-bottom:8pt;page-break-inside:avoid">
<div>Nama PPAT: {{ $m1204Identity['nama'] ?: '............................................................' }}</div>
<div>Alamat Kantor: {{ $m1204Identity['alamat'] ?: '............................................................' }}</div>
<div>Wilayah Kerja PPAT: {{ $m1204Identity['wilayah_ppat'] ?: '............................................................' }}</div>
</div>
<h1>LAPORAN BULANAN PEMBUATAN AKTA PEJABAT PEMBUAT AKTA TANAH (PPAT)</h1>
<div class="period">@if ($monthLabel !== 'Semua bulan' && $yearLabel !== 'Semua tahun') BULAN {{ strtoupper($monthLabel) }} TAHUN {{ $yearLabel }} @else Periode: {{ $periodLabel }} @endif</div>
<table class="laporan-ppat-table"><colgroup><col style="width:3%"><col style="width:4%"><col style="width:5%"><col style="width:6%"><col style="width:9%"><col style="width:8%"><col style="width:6%"><col style="width:8%"><col style="width:4%"><col style="width:4%"><col style="width:8%"><col style="width:5%"><col style="width:5%"><col style="width:4%"><col style="width:4%"><col style="width:4%"><col style="width:4%"><col style="width:9%"></colgroup>
            <thead>
<tr class="ppat-width-guide" aria-hidden="true"><td style="width:3%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:5%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:6%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:9%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:8%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:6%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:8%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:8%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:5%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:5%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:4%;height:0;line-height:0;font-size:0;padding:0;border:0"></td><td style="width:9%;height:0;line-height:0;font-size:0;padding:0;border:0"></td></tr>
                
                <tr>
                    <th rowspan="2" class="col-urut">NOMOR<br>URUT</th>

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
                        NILAI/HARGA<br>TRANSAKSI<br>PEROLEHAN/<br>PENGALIHAN HAK
                    </th>

                    <th colspan="2">SPPT PBB</th>

                    <th colspan="2">SSP</th>

                    <th colspan="2">SSB</th>

                    <th rowspan="2" class="col-keterangan">
                        KETERANGAN
                    </th>
                </tr>

                
                <tr>
                    <th class="col-akta-no">NO.</th>
                    <th class="col-akta-tanggal">TANGGAL</th>

                    <th class="col-pihak">
                        PIHAK YANG<br><span style="white-space:nowrap">MENGALIHKAN/</span><br>MEMBERIKAN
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

                
                <tr class="nomor-kolom">
                    <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th><th>12</th><th>13</th><th>14</th><th>15</th><th>16</th><th>17</th><th>18</th>
                </tr>
            </thead>

            <tbody><tr><td colspan="18">Data belum terintegrasi.</td></tr></tbody>
        </table>
@endif
</body></html>
