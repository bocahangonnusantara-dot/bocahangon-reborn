
@extends('layouts.app')

@section('title', 'Penyesuaian')
@section('page-title', 'Penyesuaian')

@section('content')

<div class="page-header">
    <h1>Penyesuaian Pembukuan</h1>
    <p>
        Pencatatan koreksi dan penyesuaian saldo akun keuangan
        kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Jurnal Penyesuaian</span>
            <strong>0</strong>
            <small>Seluruh jurnal penyesuaian</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Penyesuaian Bulan Ini</span>
            <strong>0</strong>
            <small>Jurnal periode berjalan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Debit</span>
            <strong>Rp 0</strong>
            <small>Nilai debit penyesuaian</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Kredit</span>
            <strong>Rp 0</strong>
            <small>Nilai kredit penyesuaian</small>
        </div>

    </div>

    {{-- DAFTAR JURNAL --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Jurnal Penyesuaian</h3>
                <p>
                    Riwayat koreksi dan penyesuaian pembukuan kantor.
                </p>
            </div>

            <details class="akun-tambah-wrapper">

                <summary class="btn-tambah-akun">
                    <span>＋</span> Buat Penyesuaian
                </summary>

                <div class="akun-form-panel">

                    <h4>Form Jurnal Penyesuaian</h4>

                    {{-- INFORMASI JURNAL --}}
                    <div class="akun-form-grid">

                        <div class="akun-form-group">
                            <label>Nomor Jurnal</label>
                            <input
                                type="text"
                                placeholder="Nomor jurnal otomatis"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group">
                            <label>Tanggal Penyesuaian</label>
                            <input type="date" disabled>
                        </div>

                        <div class="akun-form-group">
                            <label>Jenis Penyesuaian</label>
                            <select disabled>
                                <option value="">Pilih jenis penyesuaian</option>
                                <option>Koreksi Kas / Bank</option>
                                <option>Koreksi Piutang</option>
                                <option>Koreksi Hutang</option>
                                <option>Beban Dibayar di Muka</option>
                                <option>Penyusutan Aset</option>
                                <option>Koreksi Kesalahan Pencatatan</option>
                                <option>Penyesuaian Lainnya</option>
                            </select>
                        </div>

                        <div class="akun-form-group">
                            <label>Periode Pembukuan</label>
                            <input
                                type="month"
                                disabled
                            >
                        </div>

                        <div class="akun-form-group akun-form-full">
                            <label>Keterangan Penyesuaian</label>
                            <textarea
                                rows="3"
                                placeholder="Jelaskan alasan dan dasar dilakukannya penyesuaian"
                                disabled
                            ></textarea>
                        </div>

                    </div>

                    {{-- RINCIAN JURNAL --}}
                    <div class="penyesuaian-jurnal">

                        <div class="penyesuaian-jurnal-header">
                            <div>
                                <h4>Rincian Jurnal</h4>
                                <p>
                                    Masukkan akun yang didebit dan dikredit.
                                </p>
                            </div>
                        </div>

                        <div class="akun-table-wrapper">

                            <table class="akun-table">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Kode Akun</th>
                                        <th>Nama Akun</th>
                                        <th>Debit (Rp)</th>
                                        <th>Kredit (Rp)</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <select disabled>
                                                <option>Pilih akun</option>
                                            </select>
                                        </td>
                                        <td>—</td>
                                        <td>
                                            <input
                                                type="text"
                                                placeholder="0"
                                                disabled
                                            >
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                placeholder="0"
                                                disabled
                                            >
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>2</td>
                                        <td>
                                            <select disabled>
                                                <option>Pilih akun</option>
                                            </select>
                                        </td>
                                        <td>—</td>
                                        <td>
                                            <input
                                                type="text"
                                                placeholder="0"
                                                disabled
                                            >
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                placeholder="0"
                                                disabled
                                            >
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="3">Total</th>
                                        <th>Rp 0</th>
                                        <th>Rp 0</th>
                                    </tr>
                                </tfoot>

                            </table>

                        </div>

                        <div class="pembayaran-info">
                            <strong>Ketentuan jurnal penyesuaian</strong>
                            <p>
                                Total Debit harus sama dengan Total Kredit.
                                Jurnal yang belum seimbang tidak boleh
                                disimpan atau diposting ke pembukuan.
                            </p>
                        </div>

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
                        Fungsi input, penambahan baris jurnal,
                        perhitungan otomatis, validasi, dan penyimpanan
                        akan diaktifkan setelah struktur database disepakati.
                    </small>

                </div>

            </details>

        </div>

        {{-- FILTER --}}
        <div class="hutang-filter">

            <input
                type="search"
                placeholder="Cari nomor jurnal atau keterangan..."
                disabled
            >

            <select disabled>
                <option>Semua Jenis Penyesuaian</option>
                <option>Koreksi Kas / Bank</option>
                <option>Koreksi Piutang</option>
                <option>Koreksi Hutang</option>
                <option>Beban Dibayar di Muka</option>
                <option>Penyusutan Aset</option>
                <option>Koreksi Kesalahan Pencatatan</option>
                <option>Penyesuaian Lainnya</option>
            </select>

            <select disabled>
                <option>Semua Status</option>
                <option>Draft</option>
                <option>Seimbang</option>
                <option>Sudah Diposting</option>
            </select>

        </div>

        {{-- TABEL RIWAYAT --}}
        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Jurnal</th>
                        <th>Tanggal</th>
                        <th>Jenis Penyesuaian</th>
                        <th>Keterangan</th>
                        <th>Total Debit</th>
                        <th>Total Kredit</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:35px;">
                            <strong>Belum ada jurnal penyesuaian.</strong>
                            <br>
                            <small>
                                Jurnal penyesuaian yang dicatat
                                nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Daftar jurnal koreksi dan penyesuaian pembukuan.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
