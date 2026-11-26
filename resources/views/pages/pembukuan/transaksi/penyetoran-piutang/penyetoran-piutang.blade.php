
@extends('layouts.app')

@section('title', 'Penerimaan Piutang')
@section('page-title', 'Penerimaan Piutang')

@section('content')

<div class="page-header">
    <h1>Penerimaan Piutang</h1>
    <p>
        Pencatatan penerimaan pembayaran dan pelunasan piutang
        dari klien atau pihak lain kepada kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Penerimaan</span>
            <strong>Rp 0</strong>
            <small>Seluruh pembayaran piutang yang diterima</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Diterima</span>
            <strong>0</strong>
            <small>Jumlah transaksi penerimaan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Penerimaan Bulan Ini</span>
            <strong>Rp 0</strong>
            <small>Total penerimaan periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Sisa Piutang</span>
            <strong>Rp 0</strong>
            <small>Saldo piutang yang belum diterima</small>
        </div>

    </div>

    {{-- DAFTAR PENERIMAAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Riwayat Penerimaan Piutang</h3>
                <p>
                    Daftar pembayaran piutang yang diterima kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Catat Penerimaan
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Penerimaan Piutang</h4>

                    <div class="akun-form-grid">

                        {{-- INFORMASI TRANSAKSI --}}
                        <div class="akun-form-group">
                            <label>Nomor Penerimaan</label>
                            <input
                                type="text"
                                placeholder="Nomor penerimaan otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Penerimaan</label>
                            <input type="date" disabled>
                        </div>

                        {{-- DATA PIUTANG --}}
                        <div class="akun-form-group akun-form-full">
                            <label>Pilih Data Piutang</label>
                            <select disabled>
                                <option value="">Pilih nomor atau data piutang</option>
                            </select>
                            <small>
                                Data diambil dari menu Data Piutang
                                yang masih memiliki sisa tagihan.
                            </small>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Klien / Pihak Pembayar</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis dari data piutang"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Kategori Piutang</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Nilai Piutang Awal (Rp)</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Sudah Diterima (Rp)</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Sisa Piutang Sebelum Penerimaan (Rp)</label>
                            <input
                                type="text"
                                placeholder="Terisi otomatis"
                                disabled
                            >
                        </div>

                        {{-- DETAIL PENERIMAAN --}}
                        <div class="akun-form-group">
                            <label>Jumlah Diterima (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal penerimaan"
                                disabled
                            >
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
                            <label>Keterangan Penerimaan</label>
                            <textarea
                                rows="3"
                                placeholder="Masukkan keterangan penerimaan"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti Penerimaan</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <div class="pembayaran-info">
                        <strong>Informasi sisa piutang</strong>
                        <p>
                            Setiap penerimaan akan mengurangi saldo piutang
                            sesuai jumlah uang yang benar-benar diterima.
                            Jika seluruh tagihan telah dibayar, status piutang
                            akan berubah menjadi Lunas.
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
                placeholder="Cari nomor penerimaan atau nama klien..."
                disabled
            >

            <select disabled>
                <option>Semua Kategori Piutang</option>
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
                        <th>No. Penerimaan</th>
                        <th>Tanggal</th>
                        <th>Nomor Piutang</th>
                        <th>Klien / Pihak</th>
                        <th>Kategori</th>
                        <th>Metode</th>
                        <th>Jumlah Diterima</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px;">
                            <strong>Belum ada penerimaan piutang.</strong>
                            <br>
                            <small>
                                Riwayat penerimaan yang dicatat nantinya
                                akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Riwayat penerimaan pembayaran piutang kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
