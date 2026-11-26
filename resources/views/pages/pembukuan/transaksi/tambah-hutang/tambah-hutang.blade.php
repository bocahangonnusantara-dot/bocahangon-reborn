
@extends('layouts.app')

@section('title', 'Tambah Hutang')
@section('page-title', 'Tambah Hutang')

@section('content')

<div class="page-header">
    <h1>Tambah Hutang</h1>
    <p>
        Pencatatan kewajiban baru kantor kepada rekanan,
        karyawan, instansi, maupun pihak lainnya.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Hutang Baru</span>
            <strong>Rp 0</strong>
            <small>Seluruh hutang yang tercatat</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Hutang Usaha</span>
            <strong>Rp 0</strong>
            <small>Kewajiban kepada rekanan dan pemasok</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Dana Titipan Klien</span>
            <strong>Rp 0</strong>
            <small>Kewajiban dana milik klien</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Hutang Lainnya</span>
            <strong>Rp 0</strong>
            <small>Kewajiban selain hutang usaha</small>
        </div>

    </div>

    {{-- DAFTAR HUTANG --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Hutang Baru</h3>
                <p>
                    Riwayat pencatatan kewajiban kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Hutang
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pencatatan Hutang</h4>

                    <div class="akun-form-grid">

                        {{-- INFORMASI HUTANG --}}
                        <div class="akun-form-group">
                            <label>Nomor Hutang</label>
                            <input
                                type="text"
                                placeholder="Nomor hutang otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Hutang</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Kategori Hutang</label>
                            <select disabled>
                                <option value="">Pilih kategori hutang</option>
                                <option>Hutang Usaha</option>
                                <option>Hutang kepada Rekanan</option>
                                <option>Hutang Gaji Karyawan</option>
                                <option>Hutang Biaya Operasional</option>
                                <option>Hutang Pajak</option>
                                <option>Dana Titipan Klien</option>
                                <option>Hutang Lain-lain</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Akun Hutang</label>
                            <select disabled>
                                <option value="">Pilih akun hutang</option>
                                <option>2-100 — Hutang Usaha</option>
                                <option>2-101 — Hutang kepada Rekanan</option>
                                <option>2-102 — Hutang Gaji Karyawan</option>
                                <option>2-103 — Hutang Biaya Operasional</option>
                                <option>2-104 — Hutang Pajak</option>
                                <option>Hutang Titipan Klien</option>
                                <option>Hutang Lain-lain</option>
                            </select>
                        </div>

                        {{-- PIHAK TERKAIT --}}
                        <div class="akun-form-group">
                            <label>Jenis Pihak</label>
                            <select disabled>
                                <option value="">Pilih jenis pihak</option>
                                <option>Rekanan</option>
                                <option>Karyawan</option>
                                <option>Instansi</option>
                                <option>Klien</option>
                                <option>Pihak Lainnya</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Pemberi Hutang / Pihak Terkait</label>
                            <input
                                type="text"
                                placeholder="Pilih atau masukkan nama pihak terkait"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Nomor Referensi / Invoice</label>
                            <input
                                type="text"
                                placeholder="Nomor invoice atau dokumen pendukung"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Jumlah Hutang (Rp)</label>
                            <input
                                type="text"
                                placeholder="Masukkan nominal hutang"
                                disabled
                            >
                        </div>

                        {{-- JATUH TEMPO --}}
                        <div class="akun-form-group">
                            <label>Tanggal Jatuh Tempo</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Status Hutang</label>
                            <select disabled>
                                <option>Belum Dibayar</option>
                                <option>Dibayar Sebagian</option>
                                <option>Lunas</option>
                            </select>
                        </div>

                        {{-- KHUSUS DANA TITIPAN --}}
                        <div class="akun-form-group akun-form-full">
                            <label>Nama Klien / Pemilik Dana</label>
                            <input
                                type="text"
                                placeholder="Diisi apabila hutang merupakan dana titipan klien"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Tujuan / Keperluan Dana</label>
                            <textarea
                                rows="2"
                                placeholder="Contoh: Dana titipan pembayaran pajak atau biaya pengurusan BPN"
                                disabled
                            ></textarea>
                        </div>

                        {{-- KETERANGAN --}}
                        <div class="akun-form-group akun-form-full">
                            <label>Uraian / Keterangan Hutang</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan asal timbulnya hutang dan informasi lainnya"
                                disabled
                            ></textarea>
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Bukti / Dokumen Pendukung</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <div class="pembayaran-info">
                        <strong>Informasi pencatatan</strong>
                        <p>
                            Hutang yang dicatat akan menambah saldo
                            kewajiban kantor. Pembayaran atau pelunasan
                            dilakukan melalui menu Pembayaran Hutang.
                            Dana titipan klien dicatat terpisah dari
                            pendapatan dan beban kantor.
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
                placeholder="Cari nomor hutang atau nama pemberi hutang..."
                disabled
            >

            <select disabled>
                <option>Semua Kategori</option>
                <option>Hutang Usaha</option>
                <option>Hutang kepada Rekanan</option>
                <option>Hutang Gaji Karyawan</option>
                <option>Hutang Biaya Operasional</option>
                <option>Hutang Pajak</option>
                <option>Dana Titipan Klien</option>
                <option>Hutang Lain-lain</option>
            </select>

            <select disabled>
                <option>Semua Status</option>
                <option>Belum Dibayar</option>
                <option>Dibayar Sebagian</option>
                <option>Lunas</option>
            </select>

        </div>

        {{-- TABEL HUTANG --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Hutang</th>
                        <th>Tanggal</th>
                        <th>Pemberi Hutang / Pihak</th>
                        <th>Kategori</th>
                        <th>Jumlah Hutang</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:35px;">
                            <strong>Belum ada data hutang.</strong>
                            <br>
                            <small>
                                Hutang yang dicatat nantinya
                                akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar pencatatan kewajiban kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
