
@extends('layouts.app')

@section('title', 'Tambah Piutang')
@section('page-title', 'Tambah Piutang')

@section('content')

<div class="page-header">
    <h1>Tambah Piutang</h1>
    <p>
        Pencatatan tagihan dan hak penerimaan kantor
        kepada klien atau pihak lainnya.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Piutang Baru</span>
            <strong>Rp 0</strong>
            <small>Seluruh piutang yang tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Jasa Notaris</span>
            <strong>Rp 0</strong>
            <small>Tagihan jasa Notaris</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Jasa PPAT</span>
            <strong>Rp 0</strong>
            <small>Tagihan jasa PPAT</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Lainnya</span>
            <strong>Rp 0</strong>
            <small>Tagihan administrasi dan lainnya</small>
        </div>

    </div>

    {{-- DAFTAR PIUTANG --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Piutang Baru</h3>
                <p>
                    Riwayat pencatatan tagihan kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Piutang
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Piutang</h4>

                    <div class="akun-form-grid">

                        {{-- INFORMASI PIUTANG --}}
                        <div class="akun-form-group">
                            <label>Nomor Piutang</label>
                            <input
                                type="text"
                                placeholder="Nomor piutang otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Piutang</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Sumber Piutang</label>
                            <select disabled>
                                <option value="">Pilih sumber piutang</option>
                                <option>Jasa Notaris</option>
                                <option>Jasa PPAT</option>
                                <option>Jasa Administrasi</option>
                                <option>Konsultasi</option>
                                <option>Tagihan kepada Rekanan</option>
                                <option>Tagihan Lainnya</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Akun Piutang</label>
                            <select disabled>
                                <option value="">Pilih akun piutang</option>
                                <option>1-102 — Piutang Usaha</option>
                                <option>Piutang Jasa Notaris</option>
                                <option>Piutang Jasa PPAT</option>
                                <option>Piutang Lain-lain</option>
                            </select>
                        </div>

                        {{-- DATA PIHAK --}}
                        <div class="akun-form-group">
                            <label>Jenis Pihak</label>
                            <select disabled>
                                <option value="">Pilih jenis pihak</option>
                                <option>Klien</option>
                                <option>Rekanan</option>
                                <option>Instansi</option>
                                <option>Pihak Lainnya</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Klien / Pihak yang Berutang</label>
                            <input
                                type="text"
                                placeholder="Pilih atau masukkan nama pihak"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Nomor Referensi / Order</label>
                            <input
                                type="text"
                                placeholder="Nomor order atau dokumen terkait"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Nomor Invoice / Tagihan</label>
                            <input
                                type="text"
                                placeholder="Nomor invoice jika tersedia"
                                disabled
                            >
                        </div>

                        {{-- NILAI PIUTANG --}}
                        <div class="akun-form-group">
                            <label>Jumlah Piutang (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal piutang"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Jatuh Tempo</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Status Piutang</label>
                            <select disabled>
                                <option>Belum Dibayar</option>
                                <option>Dibayar Sebagian</option>
                                <option>Lunas</option>
                            </select>
                        </div>

                        {{-- KETERANGAN --}}
                        <div class="akun-form-group akun-form-full">
                            <label>Uraian / Keterangan Piutang</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan dasar timbulnya tagihan dan pekerjaan terkait"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti / Dokumen Pendukung</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <div class="pembayaran-info">
                        <strong>Informasi pencatatan piutang</strong>
                        <p>
                            Piutang yang dicatat akan menambah saldo
                            hak tagih kantor. Penerimaan pembayaran,
                            baik sebagian maupun seluruhnya, dilakukan
                            melalui menu Penerimaan Piutang.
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
                placeholder="Cari nomor piutang atau nama klien..."
                disabled
            >

            <select disabled>
                <option>Semua Sumber Piutang</option>
                <option>Jasa Notaris</option>
                <option>Jasa PPAT</option>
                <option>Jasa Administrasi</option>
                <option>Konsultasi</option>
                <option>Tagihan Lainnya</option>
            </select>

            <select disabled>
                <option>Semua Status</option>
                <option>Belum Dibayar</option>
                <option>Dibayar Sebagian</option>
                <option>Lunas</option>
            </select>

        </div>

        {{-- TABEL PIUTANG --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Piutang</th>
                        <th>Tanggal</th>
                        <th>Klien / Pihak</th>
                        <th>Sumber Piutang</th>
                        <th>Jumlah Piutang</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:35px;">
                            <strong>Belum ada data piutang.</strong>
                            <br>
                            <small>
                                Piutang yang dicatat nantinya
                                akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar pencatatan hak tagih kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
