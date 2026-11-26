@extends('layouts.app')

@section('title', 'Slip Gaji')
@section('page-title', 'Slip Gaji')

@section('content')
<div class="page-header">
    <h1>Slip Gaji</h1>
    <p>Pengelolaan penggajian dan penerbitan slip gaji karyawan kantor Notaris & PPAT.</p>
</div>

<div class="pembukuan-akun" data-slip-page="index"
     data-create-url="{{ route('pembukuan.slip-gaji.create') }}">

    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>Filter Penggajian</h3>
                <p>Pilih periode penggajian yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">
            <div class="akun-form-group">
                <label for="filterBulan">Bulan Penggajian</label>
                <select id="filterBulan"></select>
            </div>
            <div class="akun-form-group">
                <label for="filterTahun">Tahun Penggajian</label>
                <select id="filterTahun"></select>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" id="btnTampilkanData">Tampilkan Data</button>
            <button type="button" class="btn-tambah-akun" id="btnCetakRekap">Cetak Rekap Gaji</button>
            <button type="button" class="btn-tambah-akun" id="btnEksporExcel">Ekspor Excel</button>
        </div>
    </div>

    <div class="akun-summary-grid">
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Gaji Bruto</span>
            <strong id="summaryBruto">Rp 0</strong>
            <small>Seluruh penghasilan sebelum potongan</small>
        </div>
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Potongan</span>
            <strong id="summaryPotongan">Rp 0</strong>
            <small>Seluruh potongan penggajian</small>
        </div>
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Gaji Bersih</span>
            <strong id="summaryBersih">Rp 0</strong>
            <small>Total gaji yang diterima karyawan</small>
        </div>
        <div class="akun-summary-card">
            <span class="akun-summary-label">Jumlah Karyawan</span>
            <strong id="summaryJumlah">0</strong>
            <small>Karyawan dalam periode penggajian</small>
        </div>
    </div>

    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>Daftar Slip Gaji</h3>
                <p>Riwayat penggajian karyawan kantor.</p>
            </div>
            <button type="button" class="btn-tambah-akun" id="btnBuatSlip">
                + Buat Slip Gaji
            </button>
        </div>

        <div class="akun-form-grid" style="margin-bottom:20px;">
            <div class="akun-form-group">
                <label for="cariSlip">Pencarian</label>
                <input type="text" id="cariSlip" placeholder="Cari nomor slip atau nama karyawan...">
            </div>
            <div class="akun-form-group">
                <label for="filterStatus">Status Pembayaran</label>
                <select id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="Belum Dibayar">Belum Dibayar</option>
                    <option value="Sudah Dibayar">Sudah Dibayar</option>
                </select>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Slip</th>
                        <th>Tanggal</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th style="text-align:right;">Gaji Bruto</th>
                        <th style="text-align:right;">Potongan</th>
                        <th style="text-align:right;">Gaji Bersih</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelSlipGaji">
                    <tr>
                        <td colspan="10" style="text-align:center;padding:35px;">
                            Belum ada data slip gaji.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Gaji bersih merupakan penghasilan bruto setelah dikurangi seluruh potongan.</span>
            <span>Mode simulasi browser — belum terhubung ke database.</span>
        </div>
    </div>
</div>
@endsection