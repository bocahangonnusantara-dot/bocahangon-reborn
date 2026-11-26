
@extends('layouts.app')

@section('title', 'Pemasukan')
@section('page-title', 'Pemasukan')

@section('content')

<div class="page-header">
    <h1>Transaksi Pemasukan</h1>
    <p>
        Pencatatan penerimaan pendapatan jasa dan penghasilan
        kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Pemasukan</span>
            <strong>Rp 0</strong>
            <small>Seluruh pendapatan tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pendapatan Notaris</span>
            <strong>Rp 0</strong>
            <small>Penerimaan jasa Notaris</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pendapatan PPAT</span>
            <strong>Rp 0</strong>
            <small>Penerimaan jasa PPAT</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pemasukan Lainnya</span>
            <strong>Rp 0</strong>
            <small>Administrasi dan pendapatan lainnya</small>
        </div>

    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Transaksi Pemasukan</h3>
                <p>
                    Riwayat penerimaan pendapatan kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Pemasukan
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Pemasukan</h4>

                    <div class="akun-form-grid">

                        <div class="akun-form-group">
                            <label>Nomor Transaksi</label>
                            <input
                                type="text"
                                placeholder="Nomor transaksi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Pemasukan</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Penerima / Pembayar</label>
                            <input
                                type="text"
                                placeholder="Nama klien atau pihak pembayar"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Jenis Pendapatan</label>
                            <select disabled>
                                <option value="">Pilih jenis pendapatan</option>
                                <option>Pendapatan Jasa Notaris</option>
                                <option>Pendapatan Legalisasi</option>
                                <option>Pendapatan Waarmerking</option>
                                <option>Pendapatan Jasa PPAT</option>
                                <option>Pendapatan Konsultasi</option>
                                <option>Pendapatan Administrasi</option>
                                <option>Pendapatan Lain-lain</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Akun Pendapatan</label>
                            <select disabled>
                                <option value="">Pilih akun pendapatan</option>
                                <option>4-100 — Pendapatan Jasa Notaris</option>
                                <option>4-101 — Pendapatan Legalisasi</option>
                                <option>4-102 — Pendapatan Waarmerking</option>
                                <option>4-103 — Pendapatan Jasa PPAT</option>
                                <option>4-104 — Pendapatan Konsultasi</option>
                                <option>4-105 — Pendapatan Administrasi</option>
                                <option>4-106 — Pendapatan Lain-lain</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Metode Penerimaan</label>
                            <select disabled>
                                <option value="">Pilih metode penerimaan</option>
                                <option>Kas Tunai</option>
                                <option>Transfer Bank</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Rekening Kas / Bank</label>
                            <select disabled>
                                <option value="">Pilih akun Kas / Bank</option>
                                <option>1-100 — Kas</option>
                                <option>1-101 — Bank</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Jumlah Pemasukan (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal pemasukan"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Uraian / Keterangan</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan sumber dan keperluan pemasukan"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti Penerimaan</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <small>
                        Form ini merupakan rancangan awal.
                        Fungsi input, validasi, dan penyimpanan
                        akan diaktifkan setelah struktur database disepakati.
                    </small>

                </div>

            </details>

        </div>

        {{-- FILTER --}}
        <div class="hutang-filter">

            <input
                type="search"
                placeholder="Cari nomor transaksi atau nama pembayar..."
                disabled
            >

            <select disabled>
                <option>Semua Jenis Pendapatan</option>
                <option>Pendapatan Notaris</option>
                <option>Pendapatan PPAT</option>
                <option>Pendapatan Lainnya</option>
            </select>

            <select disabled>
                <option>Semua Metode</option>
                <option>Kas Tunai</option>
                <option>Transfer Bank</option>
            </select>

        </div>

        {{-- TABEL --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pembayar</th>
                        <th>Jenis Pendapatan</th>
                        <th>Metode</th>
                        <th>Akun Kas / Bank</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px;">
                            <strong>Belum ada transaksi pemasukan.</strong>
                            <br>
                            <small>
                                Transaksi pemasukan yang dicatat nantinya
                                akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar penerimaan pendapatan kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
