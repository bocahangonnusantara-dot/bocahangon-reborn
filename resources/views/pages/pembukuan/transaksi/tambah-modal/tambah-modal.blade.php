
@extends('layouts.app')

@section('title', 'Tambah Modal')
@section('page-title', 'Tambah Modal')

@section('content')

<div class="page-header">
    <h1>Tambah Modal</h1>
    <p>
        Pencatatan penambahan modal pemilik untuk mendukung
        kegiatan operasional dan pengembangan kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Tambahan Modal</span>
            <strong>Rp 0</strong>
            <small>Seluruh tambahan modal tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Modal Pemilik</span>
            <strong>Rp 0</strong>
            <small>Setoran tambahan pemilik</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Setoran Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Tambahan modal periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Jumlah Transaksi</span>
            <strong>0</strong>
            <small>Transaksi penambahan modal</small>
        </div>

    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Penambahan Modal</h3>
                <p>
                    Riwayat setoran tambahan modal pemilik kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Modal
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Tambahan Modal</h4>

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
                            <label>Tanggal Penambahan Modal</label>
                            <input type="date" disabled>
                        </div>

                        {{-- DATA PEMILIK --}}
                        <div class="akun-form-group">
                            <label>Nama Pemilik Modal</label>
                            <input
                                type="text"
                                placeholder="Nama pemilik yang menyetorkan modal"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Jenis Penambahan Modal</label>
                            <select disabled>
                                <option value="">Pilih jenis penambahan modal</option>
                                <option>Setoran Tambahan Pemilik</option>
                                <option>Penambahan Modal oleh Pemilik Lain</option>
                                <option>Penambahan Modal Lainnya</option>
                            </select>
                        </div>

                        {{-- AKUN MODAL --}}
                        <div class="akun-form-group">
                            <label>Akun Modal</label>
                            <select disabled>
                                <option value="">Pilih akun modal</option>
                                <option>3-100 — Modal Pemilik</option>
                                <option>3-101 — Tambahan Modal</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Jumlah Tambahan Modal (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal tambahan modal"
                                disabled
                            >
                        </div>

                        {{-- METODE PENYETORAN --}}
                        <div class="akun-form-group">
                            <label>Metode Penyetoran</label>
                            <select disabled>
                                <option value="">Pilih metode penyetoran</option>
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

                        <div class="akun-form-group">
                            <label>Nomor Bukti Setoran</label>
                            <input
                                type="text"
                                placeholder="Nomor bukti setoran jika tersedia"
                                disabled
                            >
                        </div>

                        {{-- KETERANGAN --}}
                        <div class="akun-form-group akun-form-full">
                            <label>Uraian / Keterangan</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan tujuan atau keterangan penambahan modal"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti Penyetoran Modal</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <div class="pembayaran-info">
                        <strong>Informasi pencatatan modal</strong>
                        <p>
                            Penambahan modal akan menambah saldo Kas atau
                            Bank dan menambah saldo akun Modal Pemilik.
                            Transaksi ini tidak dicatat sebagai pendapatan
                            maupun penerimaan jasa kantor.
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
                <option>Semua Jenis Penambahan Modal</option>
                <option>Setoran Tambahan Pemilik</option>
                <option>Penambahan Modal oleh Pemilik Lain</option>
                <option>Penambahan Modal Lainnya</option>
            </select>

            <select disabled>
                <option>Semua Metode</option>
                <option>Kas Tunai</option>
                <option>Transfer Bank</option>
            </select>

        </div>

        {{-- TABEL TRANSAKSI --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nama Pemilik</th>
                        <th>Akun Modal</th>
                        <th>Metode</th>
                        <th>Akun Kas / Bank</th>
                        <th>Jumlah Modal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px;">
                            <strong>Belum ada transaksi penambahan modal.</strong>
                            <br>
                            <small>
                                Transaksi tambahan modal yang dicatat
                                nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar transaksi penambahan modal pemilik.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
