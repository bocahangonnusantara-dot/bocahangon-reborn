
@extends('layouts.app')

@section('title', 'Data Piutang')
@section('page-title', 'Data Piutang')

@section('content')

<div class="page-header">
    <h1>Data Piutang</h1>
    <p>
        Pengelolaan tagihan dan penerimaan pembayaran kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Piutang</span>
            <strong>Rp 0</strong>
            <small>Nilai seluruh piutang</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Sudah Diterima</span>
            <strong>Rp 0</strong>
            <small>Total pembayaran yang diterima</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Sisa Piutang</span>
            <strong>Rp 0</strong>
            <small>Tagihan yang belum diterima</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Belum Lunas</span>
            <strong>0</strong>
            <small>Jumlah transaksi piutang aktif</small>
        </div>

    </div>

    {{-- DAFTAR DATA PIUTANG --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Data Piutang</h3>
                <p>
                    Catatan tagihan dan kewajiban pembayaran kepada kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Piutang
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Tambah Data Piutang</h4>

                    <div class="akun-form-grid">

                        <div class="akun-form-group">
                            <label>Nomor Piutang</label>
                            <input
                                type="text"
                                placeholder="Nomor transaksi piutang"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Piutang</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Klien / Pihak yang Berhutang</label>
                            <input
                                type="text"
                                placeholder="Pilih atau masukkan nama pihak"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Kategori Piutang</label>
                            <select disabled>
                                <option value="">Pilih kategori</option>
                                <option>Piutang Jasa Notaris</option>
                                <option>Piutang Jasa PPAT</option>
                                <option>Piutang kepada Klien</option>
                                <option>Piutang Karyawan</option>
                                <option>Piutang Lain-lain</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Jumlah Piutang (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan jumlah piutang"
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
                                placeholder="Jelaskan asal piutang atau pekerjaan yang menjadi dasar tagihan"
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
                placeholder="Cari nomor piutang atau nama klien..."
                disabled
            >

            <select disabled>
                <option>Semua Kategori</option>
                <option>Piutang Jasa Notaris</option>
                <option>Piutang Jasa PPAT</option>
                <option>Piutang kepada Klien</option>
                <option>Piutang Karyawan</option>
                <option>Piutang Lain-lain</option>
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
                        <th>Nomor Piutang</th>
                        <th>Tanggal</th>
                        <th>Klien / Pihak</th>
                        <th>Kategori</th>
                        <th>Jumlah Piutang</th>
                        <th>Sudah Diterima</th>
                        <th>Sisa Piutang</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="10" style="text-align:center; padding:35px;">
                            <strong>Belum ada data piutang.</strong>
                            <br>
                            <small>
                                Data piutang yang dicatat nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar tagihan dan penerimaan pembayaran kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
