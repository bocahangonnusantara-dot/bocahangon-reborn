
@extends('layouts.app')

@section('title', 'Buku Besar')
@section('page-title', 'Buku Besar')

@section('content')

<div class="page-header">
    <h1>Buku Besar</h1>
    <p>
        Laporan mutasi dan saldo setiap akun keuangan
        kantor Notaris & PPAT berdasarkan periode pembukuan.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER LAPORAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Filter Buku Besar</h3>
                <p>Pilih akun dan periode laporan yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Kelompok Akun</label>
                <select disabled>
                    <option value="">Semua Kelompok Akun</option>
                    <option>Aset</option>
                    <option>Hutang</option>
                    <option>Modal</option>
                    <option>Pendapatan</option>
                    <option>Beban</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Nama Akun</label>
                <select disabled>
                    <option value="">Pilih Akun</option>
                    <option>1-100 — Kas</option>
                    <option>1-101 — Bank</option>
                    <option>1-102 — Piutang Usaha</option>
                    <option>2-100 — Hutang Usaha</option>
                    <option>3-100 — Modal Pemilik</option>
                    <option>4-100 — Pendapatan Jasa Notaris</option>
                    <option>5-100 — Beban Gaji Karyawan</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Dari Tanggal</label>
                <input type="date" disabled>
            </div>

            <div class="akun-form-group">
                <label>Sampai Tanggal</label>
                <input type="date" disabled>
            </div>

        </div>

        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" disabled>
                <span>⌕</span> Tampilkan Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Cetak Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Ekspor Excel
            </button>
        </div>

    </div>

    {{-- IDENTITAS LAPORAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Informasi Akun</h3>
                <p>Identitas akun yang sedang ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Kode Akun</label>
                <input type="text" value="-" disabled>
            </div>

            <div class="akun-form-group">
                <label>Nama Akun</label>
                <input type="text" value="Belum ada akun dipilih" disabled>
            </div>

            <div class="akun-form-group">
                <label>Kelompok Akun</label>
                <input type="text" value="-" disabled>
            </div>

            <div class="akun-form-group">
                <label>Periode Laporan</label>
                <input type="text" value="Belum ditentukan" disabled>
            </div>

        </div>

    </div>

    {{-- RINGKASAN SALDO --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Saldo Awal</span>
            <strong>Rp 0</strong>
            <small>Saldo sebelum periode laporan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Debit</span>
            <strong>Rp 0</strong>
            <small>Mutasi debit selama periode</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Kredit</span>
            <strong>Rp 0</strong>
            <small>Mutasi kredit selama periode</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Saldo Akhir</span>
            <strong>Rp 0</strong>
            <small>Saldo pada akhir periode</small>
        </div>

    </div>

    {{-- TABEL BUKU BESAR --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Rincian Mutasi Buku Besar</h3>
                <p>
                    Daftar transaksi yang memengaruhi saldo akun
                    berdasarkan tanggal dan nomor jurnal.
                </p>
            </div>
        </div>

        <div class="akun-table-wrapper">

            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nomor Jurnal</th>
                        <th>Keterangan</th>
                        <th>Debit</th>
                        <th>Kredit</th>
                        <th>Saldo</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:35px;">
                            <strong>Belum ada mutasi buku besar.</strong>
                            <br>
                            <small>
                                Pilih akun dan periode laporan.
                                Riwayat transaksi akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <div class="akun-table-note">
            <span>Laporan mutasi setiap akun.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
