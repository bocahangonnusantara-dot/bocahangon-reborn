
@extends('layouts.app')

@section('title', 'Laporan Jurnal Bulanan')
@section('page-title', 'Laporan Jurnal Bulanan')

@section('content')

<div class="page-header">
    <h1>Laporan Jurnal Bulanan</h1>
    <p>
        Ringkasan aktivitas transaksi dan jurnal keuangan kantor
        Notaris & PPAT berdasarkan periode bulanan.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER PERIODE --}}
    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>Pengaturan Laporan Bulanan</h3>
                <p>Pilih bulan dan tahun laporan yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Bulan</label>
                <select disabled>
                    <option value="">Pilih Bulan</option>
                    <option>Januari</option>
                    <option>Februari</option>
                    <option>Maret</option>
                    <option>April</option>
                    <option>Mei</option>
                    <option>Juni</option>
                    <option>Juli</option>
                    <option>Agustus</option>
                    <option>September</option>
                    <option>Oktober</option>
                    <option>November</option>
                    <option>Desember</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Tahun</label>
                <select disabled>
                    <option value="">Pilih Tahun</option>
                </select>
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

    {{-- RINGKASAN BULANAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Transaksi Jurnal</span>
            <strong>0</strong>
            <small>Jumlah jurnal pada bulan terpilih</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Debit</span>
            <strong>Rp 0</strong>
            <small>Akumulasi nilai debit bulanan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Kredit</span>
            <strong>Rp 0</strong>
            <small>Akumulasi nilai kredit bulanan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Status Jurnal</span>
            <strong>Belum Dihitung</strong>
            <small>Keseimbangan debit dan kredit</small>
        </div>

    </div>

    {{-- RINGKASAN PENDAPATAN DAN BEBAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pendapatan Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Total pendapatan tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Beban Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Total beban tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Laba / Rugi Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Selisih pendapatan dan beban</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Jumlah Hari Transaksi</span>
            <strong>0</strong>
            <small>Hari dengan aktivitas pembukuan</small>
        </div>

    </div>

    {{-- DAFTAR JURNAL BULANAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Jurnal Bulanan</h3>
                <p>
                    Riwayat pencatatan transaksi keuangan pada bulan terpilih.
                </p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nomor Jurnal</th>
                        <th>Keterangan</th>
                        <th style="text-align:right;">Debit (Rp)</th>
                        <th style="text-align:right;">Kredit (Rp)</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:35px 15px;">
                            <strong>Belum ada jurnal bulanan.</strong>
                            <br>
                            <small>
                                Transaksi jurnal pada bulan terpilih
                                nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4">TOTAL BULANAN</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th>-</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Jurnal bulanan merupakan rekap seluruh transaksi pembukuan pada periode terpilih.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
