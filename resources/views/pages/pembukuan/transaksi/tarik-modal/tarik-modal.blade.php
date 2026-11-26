
@extends('layouts.app')

@section('title', 'Tarik Modal')
@section('page-title', 'Tarik Modal')

@section('content')

<div class="page-header">
    <h1>Tarik Modal</h1>
    <p>
        Pencatatan pengambilan dana oleh pemilik dari
        modal kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Penarikan Modal</span>
            <strong>Rp 0</strong>
            <small>Seluruh penarikan modal tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Prive Pemilik</span>
            <strong>Rp 0</strong>
            <small>Total pengambilan dana pemilik</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Penarikan Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Penarikan periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Jumlah Transaksi</span>
            <strong>0</strong>
            <small>Transaksi penarikan modal</small>
        </div>

    </div>

    {{-- DAFTAR PENARIKAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Penarikan Modal</h3>
                <p>
                    Riwayat pengambilan dana oleh pemilik kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Tarik Modal
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Penarikan Modal</h4>

                    <div class="akun-form-grid">

                        {{-- INFORMASI TRANSAKSI --}}
                        <div class="akun-form-group">
                            <label>Nomor Transaksi</label>
                            <input
                                type="text"
                                placeholder="Nomor transaksi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Penarikan</label>
                            <input type="date" disabled>
                        </div>

                        {{-- DATA PEMILIK --}}
                        <div class="akun-form-group">
                            <label>Nama Pemilik Modal</label>
                            <input
                                type="text"
                                placeholder="Pilih nama pemilik"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Akun Prive / Penarikan Modal</label>
                            <select disabled>
                                <option value="">Pilih akun penarikan</option>
                                <option>3-102 — Prive Pemilik</option>
                            </select>
                        </div>

                        {{-- JUMLAH DAN SUMBER DANA --}}
                        <div class="akun-form-group">
                            <label>Jumlah Penarikan (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal penarikan"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Metode Penarikan</label>
                            <select disabled>
                                <option value="">Pilih metode penarikan</option>
                                <option>Kas Tunai</option>
                                <option>Transfer Bank</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Akun Kas / Bank</label>
                            <select disabled>
                                <option value="">Pilih akun Kas / Bank</option>
                                <option>1-100 — Kas</option>
                                <option>1-101 — Bank</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Nomor Referensi / Bukti Transfer</label>
                            <input
                                type="text"
                                placeholder="Nomor referensi jika tersedia"
                                disabled
                            >
                        </div>

                        {{-- KETERANGAN --}}
                        <div class="akun-form-group akun-form-full">
                            <label>Tujuan / Keterangan Penarikan</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan tujuan pengambilan dana oleh pemilik"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti Penarikan</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <div class="pembayaran-info">
                        <strong>Informasi pencatatan penarikan modal</strong>
                        <p>
                            Penarikan modal akan mengurangi saldo Kas
                            atau Bank dan dicatat pada akun Prive Pemilik.
                            Transaksi ini tidak dicatat sebagai beban
                            operasional kantor.
                        </p>
                    </div>

                    <small>
                        Form ini merupakan rancangan awal.
                        Fungsi input, validasi, dan penyimpanan
                        akan diaktifkan setelah struktur database disepakati.
                    </small>

                </div>

            </details>

        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="hutang-filter">

            <input
                type="search"
                placeholder="Cari nomor transaksi atau nama pemilik..."
                disabled
            >

            <select disabled>
                <option>Semua Pemilik</option>
            </select>

            <select disabled>
                <option>Semua Metode</option>
                <option>Kas Tunai</option>
                <option>Transfer Bank</option>
            </select>

        </div>

        {{-- TABEL PENARIKAN --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nama Pemilik</th>
                        <th>Akun Prive</th>
                        <th>Metode</th>
                        <th>Akun Kas / Bank</th>
                        <th>Jumlah Penarikan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px;">
                            <strong>Belum ada transaksi penarikan modal.</strong>
                            <br>
                            <small>
                                Transaksi penarikan modal yang dicatat
                                nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar transaksi penarikan dana pemilik.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
