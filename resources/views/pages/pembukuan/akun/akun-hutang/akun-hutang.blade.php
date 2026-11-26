
@extends('layouts.app')

@section('title', 'Akun Hutang')
@section('page-title', 'Akun Hutang')

@section('content')

<div class="page-header">
    <h1>Akun Hutang</h1>
    <p>Pengelolaan daftar akun kewajiban kantor Notaris & PPAT.</p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Akun</span>
            <strong data-akun-total>8</strong>
            <small>Seluruh akun hutang</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Hutang Usaha</span>
            <strong data-akun-usaha>2</strong>
            <small>Rekanan dan pemasok</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Hutang Internal</span>
            <strong data-akun-internal>2</strong>
            <small>Gaji dan operasional</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Hutang Lainnya</span>
            <strong data-akun-lainnya>4</strong>
            <small>Pajak, pihak ketiga, dan uang muka klien</small>
        </div>
    </div>

    {{-- DAFTAR AKUN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Akun Hutang</h3>
                <p>Daftar kode dan nama akun kewajiban kantor.</p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Akun
                </summary>

                <div class="akun-form-panel">
                    <h4>Form Tambah Akun Hutang</h4>

                    <form id="formTambahAkunHutang">
                        <div class="akun-form-grid">

                            
<div class="akun-form-group">
    <label for="kodeAkunHutang">Kode Akun</label>
    <input
        type="text"
        id="kodeAkunHutang"
        name="kode"
        placeholder="Terisi otomatis"
        readonly
        required
    >
</div>

<div class="akun-form-group">
    <label for="namaAkunHutang">Nama Akun</label>
    <input
        type="text"
        id="namaAkunHutang"
        name="nama"
        placeholder="Masukkan nama akun"
        required
    >
</div>


                            <div class="akun-form-group">
                                <label for="kelompokAkunHutang">Kelompok Hutang</label>
                                <select id="kelompokAkunHutang" name="kelompok" required>
                                    <option value="">Pilih kelompok</option>
                                    <option value="Hutang Usaha">Hutang Usaha</option>
                                    <option value="Hutang Internal">Hutang Internal</option>
                                    <option value="Hutang Lainnya">Hutang Lainnya</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label>Saldo Normal</label>
                                <input type="text" value="Kredit" disabled>
                            </div>

                            <div class="akun-form-group akun-form-full">
                                <label for="keteranganAkunHutang">Keterangan</label>
                                <textarea id="keteranganAkunHutang"
                                    name="keterangan" rows="2"
                                    placeholder="Keterangan akun"></textarea>
                            </div>

                        </div>

                        <div style="display:flex; gap:10px; margin-top:16px;">
                            <button type="submit" class="btn-tambah-akun">
                                Simpan Akun
                            </button>
                            <button type="reset" class="btn-tambah-akun">
                                Reset
                            </button>
                        </div>
                    </form>

                    <small>
                        Penambahan akun saat ini hanya simulasi browser.
                        Data belum tersimpan ke database.
                    </small>
                </div>
            </details>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="akun-filter-bar" style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:12px;margin:20px 0;">
            <input type="text" id="cariAkunHutang"
                placeholder="Cari kode atau nama akun...">

            <select id="filterKelompokHutang">
                <option value="">Semua Kelompok</option>
                <option value="Hutang Usaha">Hutang Usaha</option>
                <option value="Hutang Internal">Hutang Internal</option>
                <option value="Hutang Lainnya">Hutang Lainnya</option>
            </select>

            <select id="filterSaldoHutang">
                <option value="">Semua Saldo Normal</option>
                <option value="Kredit">Kredit</option>
            </select>
        </div>

        {{-- TABEL --}}
        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Kelompok Hutang</th>
                        <th>Keterangan</th>
                        <th>Saldo Normal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="daftarAkunHutang">

                    @php
                        $daftarHutang = [
                            ['2-100','Hutang Usaha','Hutang Usaha','Kewajiban kepada pemasok atau penyedia jasa'],
                            ['2-101','Hutang kepada Rekanan','Hutang Usaha','Kewajiban pembayaran kepada rekanan kantor'],
                            ['2-102','Hutang Gaji Karyawan','Hutang Internal','Gaji karyawan yang belum dibayarkan'],
                            ['2-103','Hutang Biaya Operasional','Hutang Internal','Biaya operasional yang belum dibayarkan'],
                            ['2-104','Hutang Pajak','Hutang Lainnya','Kewajiban pajak yang belum disetorkan'],
                            ['2-105','Hutang kepada Pihak Ketiga','Hutang Lainnya','Kewajiban kepada pihak ketiga'],
                            ['2-106','Hutang Lain-lain','Hutang Lainnya','Kewajiban lain di luar kelompok akun di atas'],
                            ['2-107','Uang Muka dari Klien','Hutang Lainnya','Dana pembayaran di muka yang telah diterima tetapi belum diakui sebagai pendapatan'],
                        ];
                    @endphp

                    @foreach($daftarHutang as $index => $akun)
                        <tr data-akun-row
                            data-kode="{{ $akun[0] }}"
                            data-nama="{{ $akun[1] }}"
                            data-kelompok="{{ $akun[2] }}"
                            data-saldo-normal="Kredit">

                            <td>{{ $index + 1 }}</td>
                            <td>{{ $akun[0] }}</td>
                            <td>{{ $akun[1] }}</td>
                            <td>{{ $akun[2] }}</td>
                            <td>{{ $akun[3] }}</td>
                            <td>Kredit</td>
                            <td><span class="akun-status">Contoh</span></td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Data akun merupakan rancangan awal Master Akun.</span>
            <span>Belum tersimpan ke database.</span>
        </div>

    </div>
</div>

@endsection
