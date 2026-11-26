
@extends('layouts.app')

@section('title', 'Data Hutang')
@section('page-title', 'Data Hutang')

@section('content')

<div class="page-header">
    <h1>Data Hutang</h1>
    <p>
        Pengelolaan kewajiban dan pembayaran hutang kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Hutang</span>
            <strong>Rp 0</strong>
            <small>Nilai seluruh hutang</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Sudah Dibayar</span>
            <strong>Rp 0</strong>
            <small>Total pembayaran hutang</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Sisa Hutang</span>
            <strong>Rp 0</strong>
            <small>Kewajiban yang belum dilunasi</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Belum Lunas</span>
            <strong>0</strong>
            <small>Jumlah transaksi hutang aktif</small>
        </div>

    </div>

    {{-- DAFTAR DATA HUTANG --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Data Hutang</h3>
                <p>
                    Catatan hutang dan kewajiban pembayaran kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Hutang
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Tambah Data Hutang</h4>

                    <div class="akun-form-grid">

                        <div class="akun-form-group">
                            <label>Nomor Hutang</label>
                            <input
                                type="text"
                                placeholder="Nomor transaksi"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Hutang</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Pihak Pemberi Hutang</label>
                            <input
                                type="text"
                                placeholder="Nama pihak atau rekanan"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Kategori Hutang</label>
                            <select disabled>
                                <option value="">Pilih kategori</option>
                                <option>Hutang Usaha</option>
                                <option>Hutang kepada Rekanan</option>
                                <option>Hutang Gaji Karyawan</option>
                                <option>Hutang Biaya Operasional</option>
                                <option>Hutang Pajak</option>
                                <option>Hutang kepada Pihak Ketiga</option>
                                <option>Hutang Lain-lain</option>
                                <option>Dana Titipan Klien</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Jumlah Hutang (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan jumlah hutang"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Jatuh Tempo</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Uraian / Keterangan</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan asal dan keperluan hutang"
                                disabled
                            ></textarea>
                        </div>

                    </div>

                    <small>
                        Form ini merupakan rancangan awal.
                        Fungsi input dan penyimpanan akan diaktifkan
                        setelah struktur database disepakati.
                    </small>

                </div>
            </details>

        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="hutang-filter">

            <input
                type="search"
                placeholder="Cari nomor hutang atau nama pemberi hutang..."
                disabled
            >

            <select disabled>
                <option>Semua Kategori</option>
                <option>Hutang Usaha</option>
                <option>Hutang Rekanan</option>
                <option>Hutang Gaji</option>
                <option>Hutang Operasional</option>
                <option>Hutang Pajak</option>
                <option>Hutang Lainnya</option>
                <option>Dana Titipan Klien</option>
            </select>

            <select disabled>
                <option>Semua Status</option>
                <option>Belum Dibayar</option>
                <option>Dalam Pembayaran</option>
                <option>Lunas</option>
                <option>Jatuh Tempo</option>
            </select>

        </div>

        {{-- TABEL --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Hutang</th>
                        <th>Tanggal</th>
                        <th>Pemberi Hutang</th>
                        <th>Kategori</th>
                        <th>Jumlah Hutang</th>
                        <th>Sudah Dibayar</th>
                        <th>Sisa Hutang</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="10" style="text-align:center; padding:35px;">
                            <strong>Belum ada data hutang.</strong>
                            <br>
                            <small>
                                Data hutang yang dicatat nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar transaksi hutang kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
