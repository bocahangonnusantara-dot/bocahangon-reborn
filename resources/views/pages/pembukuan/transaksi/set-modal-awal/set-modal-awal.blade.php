
@extends('layouts.app')

@section('title', 'Set Modal Awal')
@section('page-title', 'Set Modal Awal')

@section('content')

<div class="page-header">
    <h1>Set Modal Awal</h1>
    <p>
        Pengaturan saldo awal dan posisi keuangan kantor
        Notaris & PPAT sebelum pembukuan berjalan.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Aset Awal</span>
            <strong>Rp 0</strong>
            <small>Seluruh kekayaan kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Hutang Awal</span>
            <strong>Rp 0</strong>
            <small>Seluruh kewajiban kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Modal Awal</span>
            <strong>Rp 0</strong>
            <small>Nilai modal pemilik</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Status Saldo Awal</span>
            <strong>Belum Diatur</strong>
            <small>Posisi awal pembukuan</small>
        </div>

    </div>

    {{-- FORM SALDO AWAL --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Pengaturan Saldo Awal</h3>
                <p>
                    Masukkan posisi keuangan kantor pada tanggal
                    mulai menggunakan sistem pembukuan.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Atur Saldo Awal
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Pengaturan Saldo Awal</h4>

                    {{-- INFORMASI UMUM --}}
                    <div class="akun-form-grid">

                        <div class="akun-form-group">
                            <label>Tanggal Saldo Awal</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Nama Pemilik Kantor</label>
                            <input
                                type="text"
                                placeholder="Nama pemilik kantor"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Keterangan</label>
                            <textarea
                                rows="2"
                                placeholder="Keterangan penetapan saldo awal pembukuan"
                                disabled
                            ></textarea>
                        </div>

                    </div>

                    {{-- ASET --}}
                    <div class="penyesuaian-jurnal">

                        <div class="penyesuaian-jurnal-header">
                            <div>
                                <h4>01. Saldo Awal Aset</h4>
                                <p>
                                    Masukkan seluruh aset yang dimiliki kantor
                                    pada tanggal saldo awal.
                                </p>
                            </div>
                        </div>

                        <div class="akun-table-wrapper">
                            <table class="akun-table">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Akun Aset</th>
                                        <th>Keterangan</th>
                                        <th>Saldo Awal (Rp)</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Kas (1-100)</td>
                                        <td>Uang tunai kantor</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>2</td>
                                        <td>Bank (1-101)</td>
                                        <td>Saldo rekening bank kantor</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>3</td>
                                        <td>Piutang Usaha (1-102)</td>
                                        <td>Tagihan yang belum diterima</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>4</td>
                                        <td>Aset Lancar Lainnya</td>
                                        <td>Aset lancar yang dimiliki kantor</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>5</td>
                                        <td>Aset Tetap</td>
                                        <td>Peralatan, kendaraan, bangunan, dan lainnya</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="3">Total Aset Awal</th>
                                        <th>Rp 0</th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                    </div>

                    {{-- KEWAJIBAN --}}
                    <div class="penyesuaian-jurnal">

                        <div class="penyesuaian-jurnal-header">
                            <div>
                                <h4>02. Saldo Awal Kewajiban</h4>
                                <p>
                                    Masukkan seluruh hutang dan kewajiban
                                    kantor yang masih harus dibayar.
                                </p>
                            </div>
                        </div>

                        <div class="akun-table-wrapper">
                            <table class="akun-table">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Akun Kewajiban</th>
                                        <th>Keterangan</th>
                                        <th>Saldo Awal (Rp)</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Hutang Usaha (2-100)</td>
                                        <td>Kewajiban kepada pemasok atau rekanan</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>2</td>
                                        <td>Hutang Gaji</td>
                                        <td>Gaji yang belum dibayarkan</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>3</td>
                                        <td>Hutang Pajak</td>
                                        <td>Kewajiban pajak yang belum disetorkan</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>4</td>
                                        <td>Kewajiban Lainnya</td>
                                        <td>Kewajiban kantor lainnya</td>
                                        <td>
                                            <input type="text" placeholder="0" disabled>
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="3">Total Kewajiban Awal</th>
                                        <th>Rp 0</th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                    </div>

                    {{-- MODAL --}}
                    <div class="penyesuaian-jurnal">

                        <div class="penyesuaian-jurnal-header">
                            <div>
                                <h4>03. Modal Awal</h4>
                                <p>
                                    Modal awal dihitung dari selisih
                                    total aset dan total kewajiban.
                                </p>
                            </div>
                        </div>

                        <div class="akun-form-grid">

                            <div class="akun-form-group">
                                <label>Total Aset Awal</label>
                                <input
                                    type="text"
                                    value="Rp 0"
                                    disabled
                                >
                            </div>

                            <div class="akun-form-group">
                                <label>Total Kewajiban Awal</label>
                                <input
                                    type="text"
                                    value="Rp 0"
                                    disabled
                                >
                            </div>

                            <div class="akun-form-group">
                                <label>Akun Modal</label>
                                <select disabled>
                                    <option>3-100 — Modal Pemilik</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label>Modal Awal</label>
                                <input
                                    type="text"
                                    value="Rp 0"
                                    disabled
                                >
                            </div>

                        </div>

                    </div>

                    {{-- PEMERIKSAAN KESEIMBANGAN --}}
                    <div class="pembayaran-info">
                        <strong>Pemeriksaan keseimbangan saldo awal</strong>
                        <p>
                            Total aset harus sama dengan total kewajiban
                            ditambah modal awal. Jika terdapat selisih,
                            saldo awal belum dapat ditetapkan.
                        </p>
                        <p>
                            Rumus: Aset = Kewajiban + Modal.
                        </p>
                    </div>

                    {{-- DOKUMEN --}}
                    <div class="akun-form-grid">

                        <div class="akun-form-group akun-form-full">
                            <label>Dokumen Pendukung</label>
                            <input type="file" disabled>
                        </div>

                    </div>

                    <small>
                        Form ini merupakan rancangan awal.
                        Perhitungan otomatis, validasi keseimbangan,
                        dan penyimpanan akan diaktifkan setelah
                        struktur database disepakati.
                    </small>

                </div>

            </details>

        </div>

        {{-- RIWAYAT SALDO AWAL --}}
        <div class="penyesuaian-jurnal-header">
            <div>
                <h4>Riwayat Penetapan Saldo Awal</h4>
                <p>
                    Riwayat posisi awal pembukuan kantor.
                </p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Saldo Awal</th>
                        <th>Total Aset</th>
                        <th>Total Kewajiban</th>
                        <th>Modal Awal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:35px;">
                            <strong>Belum ada saldo awal pembukuan.</strong>
                            <br>
                            <small>
                                Penetapan saldo awal yang dicatat
                                nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar penetapan saldo awal kantor.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
