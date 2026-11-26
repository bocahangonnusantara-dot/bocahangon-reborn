
@extends('layouts.app')

@section('title', 'Neraca Saldo')
@section('page-title', 'Neraca Saldo')

@section('content')

<div class="page-header">
    <h1>Neraca Saldo</h1>
    <p>
        Laporan saldo seluruh akun keuangan kantor Notaris & PPAT
        untuk memeriksa keseimbangan antara Debit dan Kredit.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER PERIODE --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Filter Neraca Saldo</h3>
                <p>Tentukan periode laporan yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Jenis Periode</label>
                <select disabled>
                    <option value="">Pilih Periode</option>
                    <option>Bulanan</option>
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

            <div class="akun-form-group">
                <label>Kelompok Akun</label>
                <select disabled>
                    <option value="">Semua Kelompok Akun</option>
                    <option>Aset</option>
                    <option>Hutang</option>
                    <option>Modal</option>
                    <option>Pendapatan</option>
                    <option>Beban</option>
                </select>
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" disabled>
                Tampilkan Neraca Saldo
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
            <span class="akun-summary-label">Total Akun</span>
            <strong>0</strong>
            <small>Jumlah akun yang memiliki saldo</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Debit</span>
            <strong>Rp 0</strong>
            <small>Jumlah saldo pada sisi debit</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Kredit</span>
            <strong>Rp 0</strong>
            <small>Jumlah saldo pada sisi kredit</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Selisih</span>
            <strong>Rp 0</strong>
            <small>Perbedaan total debit dan kredit</small>
        </div>

    </div>

    {{-- TABEL NERACA SALDO --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Neraca Saldo</h3>
                <p>
                    Saldo seluruh akun berdasarkan periode pembukuan
                    yang dipilih.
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
                        <th>Debit</th>
                        <th>Kredit</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:35px;">
                            <strong>Belum ada data neraca saldo.</strong>
                            <br>
                            <small>
                                Data saldo akun akan ditampilkan setelah
                                transaksi dan jurnal pembukuan tersedia.
                            </small>
                        </td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" style="text-align:right;">
                            Total
                        </th>
                        <th>Rp 0</th>
                        <th>Rp 0</th>
                    </tr>
                </tfoot>

            </table>

        </div>

        {{-- STATUS KESEIMBANGAN --}}
        <div class="akun-table-note">
            <span>Status keseimbangan: Belum dihitung</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
