
@extends('layouts.app')

@section('title', 'Pembayaran Hutang')
@section('page-title', 'Pembayaran Hutang')

@section('content')

<div class="page-header">
    <h1>Pembayaran Hutang</h1>
    <p>
        Pencatatan pembayaran dan pelunasan kewajiban
        kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Pembayaran</span>
            <strong>Rp 0</strong>
            <small>Seluruh pembayaran hutang</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Hutang Dibayar</span>
            <strong>0</strong>
            <small>Jumlah transaksi pembayaran</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pembayaran Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Total pembayaran periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Sisa Kewajiban</span>
            <strong>Rp 0</strong>
            <small>Saldo hutang yang belum dilunasi</small>
        </div>

    </div>

    {{-- DAFTAR PEMBAYARAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Riwayat Pembayaran Hutang</h3>
                <p>
                    Daftar pembayaran atas kewajiban kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Catat Pembayaran
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Pembayaran Hutang</h4>

                    <div class="akun-form-grid">

                        {{-- DATA HUTANG --}}
                        <div class="akun-form-group">
                            <label>Nomor Pembayaran</label>
                            <input
                                type="text"
                                placeholder="Nomor pembayaran otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Pembayaran</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Pilih Data Hutang</label>
                            <select disabled>
                                <option value="">Pilih nomor atau data hutang</option>
                            </select>
                            <small>
                                Data akan diambil dari daftar Data Hutang
                                yang masih memiliki saldo kewajiban.
                            </small>
                        </div>

                        {{-- INFORMASI HUTANG --}}
                        <div class="akun-form-group">
                            <label>Nama Pemberi Hutang / Pihak Penerima</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis dari data hutang"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Kategori Hutang</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Nilai Hutang Awal (Rp)</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Sudah Dibayar (Rp)</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Sisa Hutang Sebelum Pembayaran (Rp)</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        {{-- DETAIL PEMBAYARAN --}}
                        <div class="akun-form-group">
                            <label>Jumlah Pembayaran (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal pembayaran"
                                disabled
                            >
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
                            <label>Nomor Referensi Pembayaran</label>
                            <input
                                type="text"
                                placeholder="Nomor bukti transfer atau referensi"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Keterangan Pembayaran</label>
                            <textarea
                                rows="3"
                                placeholder="Masukkan keterangan pembayaran"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti Pembayaran</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <div class="pembayaran-info">
                        <strong>Informasi sisa hutang</strong>
                        <p>
                            Setelah pembayaran dicatat, sistem akan
                            mengurangi saldo hutang sesuai nominal
                            pembayaran dan memperbarui status pelunasan.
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

        {{-- FILTER --}}
        <div class="hutang-filter">

            <input
                type="search"
                placeholder="Cari nomor pembayaran atau pemberi hutang..."
                disabled
            >

            <select disabled>
                <option>Semua Kategori Hutang</option>
                <option>Hutang Usaha</option>
                <option>Hutang kepada Rekanan</option>
                <option>Hutang Gaji Karyawan</option>
                <option>Hutang Biaya Operasional</option>
                <option>Hutang Pajak</option>
                <option>Dana Titipan Klien</option>
                <option>Hutang Lain-lain</option>
            </select>

            <select disabled>
                <option>Semua Metode</option>
                <option>Kas Tunai</option>
                <option>Transfer Bank</option>
            </select>

        </div>

        {{-- TABEL RIWAYAT --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Nomor Hutang</th>
                        <th>Penerima</th>
                        <th>Kategori</th>
                        <th>Metode</th>
                        <th>Jumlah Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px;">
                            <strong>Belum ada pembayaran hutang.</strong>
                            <br>
                            <small>
                                Riwayat pembayaran yang dicatat nantinya
                                akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Riwayat pembayaran kewajiban kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
