
@extends('layouts.app')

@section('title', 'Informasi Saldo')
@section('page-title', 'Informasi Saldo')

@section('content')

<div class="page-header">
    <h1>Informasi Saldo</h1>
    <p>
        Informasi posisi saldo setiap akun keuangan kantor
        Notaris & PPAT berdasarkan periode pembukuan.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER INFORMASI SALDO --}}
    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>Filter Informasi Saldo</h3>
                <p>Tentukan tanggal dan kelompok akun yang ingin dilihat.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Posisi Saldo Per Tanggal</label>
                <input type="date" disabled>
            </div>

            <div class="akun-form-group">
                <label>Kelompok Akun</label>
                <select disabled>
                    <option>Semua Kelompok Akun</option>
                    <option>Aset</option>
                    <option>Kewajiban</option>
                    <option>Modal</option>
                    <option>Pendapatan</option>
                    <option>Beban</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Jenis Saldo</label>
                <select disabled>
                    <option>Semua Saldo</option>
                    <option>Saldo Debit</option>
                    <option>Saldo Kredit</option>
                    <option>Saldo Nol</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Pencarian Akun</label>
                <input type="text" placeholder="Cari kode atau nama akun..." disabled>
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" disabled>
                Tampilkan Saldo
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Cetak Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Ekspor Excel
            </button>
        </div>
    </div>

    {{-- RINGKASAN SALDO --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Akun</span>
            <strong>0</strong>
            <small>Jumlah seluruh akun pembukuan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Saldo Debit</span>
            <strong>Rp 0</strong>
            <small>Jumlah saldo normal debit</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Saldo Kredit</span>
            <strong>Rp 0</strong>
            <small>Jumlah saldo normal kredit</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Akun Bersaldo</span>
            <strong>0</strong>
            <small>Akun yang memiliki saldo</small>
        </div>

    </div>

    {{-- TABEL INFORMASI SALDO --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Informasi Saldo Akun</h3>
                <p>
                    Rincian saldo setiap akun berdasarkan tanggal laporan.
                </p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Kelompok Akun</th>
                        <th>Saldo Normal</th>
                        <th style="text-align:right;">Saldo Debit (Rp)</th>
                        <th style="text-align:right;">Saldo Kredit (Rp)</th>
                        <th style="text-align:right;">Saldo Akhir (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:35px 15px;">
                            <strong>Belum ada informasi saldo.</strong>
                            <br>
                            <small>
                                Informasi saldo akun akan ditampilkan setelah
                                transaksi pembukuan tersedia.
                            </small>
                        </td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5">TOTAL SALDO</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Saldo ditampilkan berdasarkan posisi akun pada tanggal laporan.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
