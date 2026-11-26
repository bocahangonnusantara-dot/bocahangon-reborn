
@extends('layouts.app')

@section('title', 'Neraca')
@section('page-title', 'Neraca')

@section('content')

<div class="page-header">
    <h1>Neraca</h1>
    <p>
        Laporan posisi keuangan kantor Notaris & PPAT yang
        menyajikan aset, kewajiban, dan ekuitas pada tanggal tertentu.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER LAPORAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Pengaturan Laporan Neraca</h3>
                <p>Tentukan tanggal posisi keuangan yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Periode Laporan</label>
                <select disabled>
                    <option value="">Pilih Periode</option>
                    <option>Bulanan</option>
                    <option>Triwulanan</option>
                    <option>Semesteran</option>
                    <option>Tahunan</option>
                    <option>Tanggal Khusus</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Posisi Neraca Per Tanggal</label>
                <input type="date" disabled>
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" disabled>
                Tampilkan Neraca
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Cetak Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Ekspor Excel
            </button>
        </div>

    </div>

    {{-- RINGKASAN POSISI KEUANGAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Aset</span>
            <strong>Rp 0</strong>
            <small>Seluruh kekayaan kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Kewajiban</span>
            <strong>Rp 0</strong>
            <small>Seluruh hutang kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Ekuitas</span>
            <strong>Rp 0</strong>
            <small>Hak pemilik atas kekayaan kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Selisih Neraca</span>
            <strong>Rp 0</strong>
            <small>Aset dikurangi kewajiban dan ekuitas</small>
        </div>

    </div>

    {{-- ASET --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>01. ASET</h3>
                <p>Seluruh kekayaan dan sumber daya kantor.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">
                <thead>
                    <tr>
                        <th style="width:15%;">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th style="width:25%; text-align:right;">Saldo (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="3"><strong>Aset Lancar</strong></td>
                    </tr>
                    <tr>
                        <td>1-100</td>
                        <td>Kas</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>1-101</td>
                        <td>Bank</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>1-102</td>
                        <td>Piutang</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Jumlah Aset Lancar</strong></td>
                        <td style="text-align:right;"><strong>Rp 0</strong></td>
                    </tr>

                    <tr>
                        <td colspan="3"><strong>Aset Tetap</strong></td>
                    </tr>
                    <tr>
                        <td>1-200</td>
                        <td>Peralatan Kantor</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>1-201</td>
                        <td>Kendaraan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>1-202</td>
                        <td>Bangunan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Jumlah Aset Tetap</strong></td>
                        <td style="text-align:right;"><strong>Rp 0</strong></td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL ASET</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>

        </div>

    </div>

    {{-- KEWAJIBAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>02. KEWAJIBAN</h3>
                <p>Seluruh kewajiban pembayaran kantor kepada pihak lain.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">
                <thead>
                    <tr>
                        <th style="width:15%;">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th style="width:25%; text-align:right;">Saldo (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="3"><strong>Kewajiban Jangka Pendek</strong></td>
                    </tr>
                    <tr>
                        <td>2-100</td>
                        <td>Hutang Usaha</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>2-102</td>
                        <td>Hutang Gaji Karyawan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>2-103</td>
                        <td>Hutang Biaya Operasional</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>2-104</td>
                        <td>Hutang Pajak</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Jumlah Kewajiban</strong></td>
                        <td style="text-align:right;"><strong>Rp 0</strong></td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL KEWAJIBAN</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>

        </div>

    </div>

    {{-- EKUITAS --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>03. EKUITAS</h3>
                <p>Hak pemilik atas kekayaan bersih kantor.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">
                <thead>
                    <tr>
                        <th style="width:15%;">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th style="width:25%; text-align:right;">Saldo (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>3-100</td>
                        <td>Modal Pemilik</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>3-101</td>
                        <td>Tambahan Modal</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>3-102</td>
                        <td>Prive Pemilik</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>3-103</td>
                        <td>Saldo Laba</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Jumlah Ekuitas</strong></td>
                        <td style="text-align:right;"><strong>Rp 0</strong></td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL EKUITAS</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>

        </div>

    </div>

    {{-- PEMERIKSAAN KESEIMBANGAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>04. PEMERIKSAAN KESEIMBANGAN NERACA</h3>
                <p>
                    Memastikan persamaan dasar akuntansi
                    telah terpenuhi.
                </p>
            </div>
        </div>

        <div class="akun-summary-grid">

            <div class="akun-summary-card">
                <span class="akun-summary-label">Total Aset</span>
                <strong>Rp 0</strong>
            </div>

            <div class="akun-summary-card">
                <span class="akun-summary-label">Kewajiban + Ekuitas</span>
                <strong>Rp 0</strong>
            </div>

            <div class="akun-summary-card">
                <span class="akun-summary-label">Selisih</span>
                <strong>Rp 0</strong>
            </div>

            <div class="akun-summary-card">
                <span class="akun-summary-label">Status</span>
                <strong>Belum Dihitung</strong>
                <small>Menunggu data pembukuan</small>
            </div>

        </div>

        <div class="akun-table-note">
            <span>Persamaan: Aset = Kewajiban + Ekuitas.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
