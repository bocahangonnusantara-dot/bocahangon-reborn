
@extends('layouts.app')

@section('title', 'Laporan Rugi Laba')
@section('page-title', 'Laporan Rugi Laba')

@section('content')

<div class="page-header">
    <h1>Laporan Rugi Laba</h1>
    <p>
        Laporan pendapatan, beban, serta hasil usaha kantor
        Notaris & PPAT dalam periode pembukuan tertentu.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER PERIODE --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Pengaturan Laporan Rugi Laba</h3>
                <p>Tentukan periode laporan yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Jenis Periode</label>
                <select disabled>
                    <option value="">Pilih Periode</option>
                    <option>Bulanan</option>
                    <option>Triwulanan</option>
                    <option>Semesteran</option>
                    <option>Tahunan</option>
                    <option>Periode Khusus</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Dari Tanggal</label>
                <input type="date" disabled>
            </div>

            <div class="akun-form-group">
                <label>Sampai Tanggal</label>
                <input type="date" disabled>
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" disabled>
                Tampilkan Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Cetak Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Ekspor Excel
            </button>
        </div>

    </div>

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Pendapatan</span>
            <strong>Rp 0</strong>
            <small>Seluruh pendapatan periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Beban</span>
            <strong>Rp 0</strong>
            <small>Seluruh beban periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Laba Bersih</span>
            <strong>Rp 0</strong>
            <small>Apabila pendapatan lebih besar dari beban</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Status Hasil Usaha</span>
            <strong>Belum Dihitung</strong>
            <small>Menunggu data pembukuan</small>
        </div>

    </div>

    {{-- PENDAPATAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>01. PENDAPATAN</h3>
                <p>Seluruh pendapatan yang diperoleh kantor.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">
                <thead>
                    <tr>
                        <th style="width:15%;">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th style="width:25%; text-align:right;">Jumlah (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="3"><strong>Pendapatan Jasa Notaris</strong></td>
                    </tr>
                    <tr>
                        <td>4-100</td>
                        <td>Pendapatan Jasa Notaris</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>4-101</td>
                        <td>Pendapatan Legalisasi</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>4-102</td>
                        <td>Pendapatan Waarmerking</td>
                        <td style="text-align:right;">0</td>
                    </tr>

                    <tr>
                        <td colspan="3"><strong>Pendapatan Jasa PPAT</strong></td>
                    </tr>
                    <tr>
                        <td>4-103</td>
                        <td>Pendapatan Jasa PPAT</td>
                        <td style="text-align:right;">0</td>
                    </tr>

                    <tr>
                        <td colspan="3"><strong>Pendapatan Lainnya</strong></td>
                    </tr>
                    <tr>
                        <td>4-104</td>
                        <td>Pendapatan Konsultasi</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>4-105</td>
                        <td>Pendapatan Administrasi</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>4-106</td>
                        <td>Pendapatan Lain-lain</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL PENDAPATAN</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>

        </div>

    </div>

    {{-- BEBAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>02. BEBAN</h3>
                <p>Seluruh biaya yang dikeluarkan untuk kegiatan kantor.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">
                <thead>
                    <tr>
                        <th style="width:15%;">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th style="width:25%; text-align:right;">Jumlah (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="3"><strong>Beban SDM</strong></td>
                    </tr>
                    <tr>
                        <td>5-100</td>
                        <td>Beban Gaji Karyawan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-101</td>
                        <td>Beban Tunjangan Karyawan</td>
                        <td style="text-align:right;">0</td>
                    </tr>

                    <tr>
                        <td colspan="3"><strong>Beban Operasional</strong></td>
                    </tr>
                    <tr>
                        <td>5-102</td>
                        <td>Beban Listrik</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-103</td>
                        <td>Beban Air</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-104</td>
                        <td>Beban Internet dan Telepon</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-105</td>
                        <td>Beban ATK</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-106</td>
                        <td>Beban Transportasi</td>
                        <td style="text-align:right;">0</td>
                    </tr>

                    <tr>
                        <td colspan="3"><strong>Beban Lainnya</strong></td>
                    </tr>
                    <tr>
                        <td>5-107</td>
                        <td>Beban Penyusutan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-108</td>
                        <td>Beban Administrasi Bank</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-109</td>
                        <td>Beban Pajak</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>5-110</td>
                        <td>Beban Lain-lain</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL BEBAN</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>

        </div>

    </div>

    {{-- PERHITUNGAN HASIL USAHA --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>03. PERHITUNGAN LABA RUGI</h3>
                <p>Ringkasan hasil kegiatan usaha kantor dalam periode laporan.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">
                <tbody>
                    <tr>
                        <td>Total Pendapatan</td>
                        <td style="text-align:right;">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Total Beban</td>
                        <td style="text-align:right;">Rp 0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th>LABA / RUGI BERSIH</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>

        </div>

        <div class="akun-table-note">
            <span>Perhitungan: Total Pendapatan dikurangi Total Beban.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
