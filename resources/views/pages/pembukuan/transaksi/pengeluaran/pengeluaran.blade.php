
@extends('layouts.app')

@section('title', 'Pengeluaran')
@section('page-title', 'Pengeluaran')

@section('content')

<div class="page-header">
    <h1>Transaksi Pengeluaran</h1>
    <p>
        Pencatatan pengeluaran dan pembayaran biaya operasional
        kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Pengeluaran</span>
            <strong>Rp 0</strong>
            <small>Seluruh pengeluaran tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Beban Operasional</span>
            <strong>Rp 0</strong>
            <small>Biaya operasional kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Beban SDM</span>
            <strong>Rp 0</strong>
            <small>Gaji dan tunjangan karyawan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pengeluaran Lainnya</span>
            <strong>Rp 0</strong>
            <small>Pengeluaran di luar kategori utama</small>
        </div>

    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Transaksi Pengeluaran</h3>
                <p>
                    Riwayat pengeluaran dana operasional kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Pengeluaran
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Pengeluaran</h4>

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
                            <label>Tanggal Pengeluaran</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Penerima Pembayaran</label>
                            <input
                                type="text"
                                placeholder="Nama penerima atau penyedia jasa"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Kategori Pengeluaran</label>
                            <select disabled>
                                <option value="">Pilih kategori pengeluaran</option>
                                <option>Beban Gaji Karyawan</option>
                                <option>Beban Tunjangan Karyawan</option>
                                <option>Beban Listrik</option>
                                <option>Beban Air</option>
                                <option>Beban Internet dan Telepon</option>
                                <option>Beban ATK</option>
                                <option>Beban Transportasi</option>
                                <option>Beban Pemeliharaan Kantor</option>
                                <option>Beban Sewa Kantor</option>
                                <option>Beban Konsumsi</option>
                                <option>Beban Perjalanan Dinas</option>
                                <option>Beban Administrasi Bank</option>
                                <option>Beban Pajak dan Retribusi</option>
                                <option>Beban Lain-lain</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Akun Beban</label>
                            <select disabled>
                                <option value="">Pilih akun pengeluaran</option>
                                <option>5-100 — Beban Gaji Karyawan</option>
                                <option>5-101 — Beban Tunjangan Karyawan</option>
                                <option>5-102 — Beban Listrik</option>
                                <option>5-103 — Beban Air</option>
                                <option>5-104 — Beban Internet dan Telepon</option>
                                <option>5-105 — Beban ATK</option>
                                <option>5-106 — Beban Transportasi</option>
                                <option>5-107 — Beban Pemeliharaan Kantor</option>
                                <option>5-108 — Beban Sewa Kantor</option>
                                <option>5-109 — Beban Konsumsi</option>
                                <option>5-110 — Beban Perjalanan Dinas</option>
                                <option>5-111 — Beban Penyusutan</option>
                                <option>5-112 — Beban Administrasi Bank</option>
                                <option>5-113 — Beban Pajak dan Retribusi</option>
                                <option>5-114 — Beban Lain-lain</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Metode Pembayaran</label>
                            <select disabled>
                                <option value="">Pilih metode pembayaran</option>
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
                            <label>Jumlah Pengeluaran (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal pengeluaran"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Uraian / Keterangan</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan keperluan pengeluaran"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti Pengeluaran</label>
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

        {{-- PENCARIAN DAN FILTER --}}
        <div class="hutang-filter">

            <input
                type="search"
                placeholder="Cari nomor transaksi atau nama penerima..."
                disabled
            >

            <select disabled>
                <option>Semua Kategori</option>
                <option>Beban SDM</option>
                <option>Beban Operasional</option>
                <option>Beban Lainnya</option>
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
                        <th>Penerima</th>
                        <th>Kategori</th>
                        <th>Metode</th>
                        <th>Akun Kas / Bank</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px;">
                            <strong>Belum ada transaksi pengeluaran.</strong>
                            <br>
                            <small>
                                Transaksi pengeluaran yang dicatat nantinya
                                akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar pengeluaran dana kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
