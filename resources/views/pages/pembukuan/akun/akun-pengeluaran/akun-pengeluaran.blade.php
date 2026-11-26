
@extends('layouts.app')

@section('title', 'Akun Pengeluaran')
@section('page-title', 'Akun Pengeluaran')

@section('content')

<div class="page-header">
    <h1>Akun Pengeluaran</h1>
    <p>Pengelolaan daftar akun beban dan biaya operasional kantor Notaris & PPAT.</p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Akun</span>
            <strong data-pengeluaran-total>15</strong>
            <small>Seluruh akun pengeluaran</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Beban SDM</span>
            <strong data-pengeluaran-sdm>2</strong>
            <small>Gaji dan tunjangan karyawan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Beban Operasional</span>
            <strong data-pengeluaran-operasional>9</strong>
            <small>Biaya kegiatan operasional kantor</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Beban Lainnya</span>
            <strong data-pengeluaran-lainnya>4</strong>
            <small>Penyusutan, bank, pajak, dan lainnya</small>
        </div>
    </div>

    {{-- DAFTAR AKUN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Akun Pengeluaran</h3>
                <p>Daftar kode dan nama akun beban kantor.</p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Akun
                </summary>

                <div class="akun-form-panel">
                    <h4>Form Tambah Akun Pengeluaran</h4>

                    <form id="formTambahAkunPengeluaran">
                        <div class="akun-form-grid">

                            <div class="akun-form-group">
                                <label for="kodeAkunPengeluaran">Kode Akun</label>
                                <input
                                    type="text"
                                    id="kodeAkunPengeluaran"
                                    name="kode"
                                    placeholder="Terisi otomatis"
                                    readonly
                                    required
                                >
                            </div>

                            <div class="akun-form-group">
                                <label for="namaAkunPengeluaran">Nama Akun</label>
                                <input
                                    type="text"
                                    id="namaAkunPengeluaran"
                                    name="nama"
                                    placeholder="Masukkan nama akun"
                                    required
                                >
                            </div>

                            <div class="akun-form-group">
                                <label for="kelompokAkunPengeluaran">Kelompok Beban</label>
                                <select
                                    id="kelompokAkunPengeluaran"
                                    name="kelompok"
                                    required
                                >
                                    <option value="">Pilih kelompok</option>
                                    <option value="Beban SDM">Beban SDM</option>
                                    <option value="Beban Operasional">Beban Operasional</option>
                                    <option value="Beban Lainnya">Beban Lainnya</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label for="saldoNormalPengeluaran">Saldo Normal</label>
                                <input
                                    type="text"
                                    id="saldoNormalPengeluaran"
                                    value="Debit"
                                    readonly
                                >
                            </div>

                            <div class="akun-form-group akun-form-full">
                                <label for="keteranganAkunPengeluaran">Keterangan</label>
                                <textarea
                                    id="keteranganAkunPengeluaran"
                                    name="keterangan"
                                    rows="2"
                                    placeholder="Keterangan akun"
                                ></textarea>
                            </div>

                        </div>

                        <div style="display:flex;gap:10px;margin-top:16px;">
                            <button type="submit" class="btn-tambah-akun">
                                Simpan Akun
                            </button>

                            <button type="reset" class="btn-tambah-akun">
                                Reset
                            </button>
                        </div>
                    </form>

                    <small>
                        Penambahan akun saat ini merupakan simulasi browser.
                        Data belum tersimpan ke database.
                    </small>
                </div>
            </details>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:12px;margin:20px 0;">
            <input
                type="text"
                id="cariAkunPengeluaran"
                placeholder="Cari kode atau nama akun..."
            >

            <select id="filterKelompokPengeluaran">
                <option value="">Semua Kelompok</option>
                <option value="Beban SDM">Beban SDM</option>
                <option value="Beban Operasional">Beban Operasional</option>
                <option value="Beban Lainnya">Beban Lainnya</option>
            </select>

            <select id="filterSaldoPengeluaran">
                <option value="">Semua Saldo Normal</option>
                <option value="Debit">Debit</option>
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
                        <th>Kelompok Beban</th>
                        <th>Keterangan</th>
                        <th>Saldo Normal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="daftarAkunPengeluaran">

                    @php
                        $daftarPengeluaran = [
                            ['5-100', 'Beban Gaji Karyawan', 'Beban SDM', 'Gaji karyawan kantor'],
                            ['5-101', 'Beban Tunjangan Karyawan', 'Beban SDM', 'Tunjangan dan fasilitas karyawan'],

                            ['5-102', 'Beban Listrik', 'Beban Operasional', 'Biaya pemakaian listrik kantor'],
                            ['5-103', 'Beban Air', 'Beban Operasional', 'Biaya pemakaian air kantor'],
                            ['5-104', 'Beban Internet dan Telepon', 'Beban Operasional', 'Biaya internet dan komunikasi kantor'],
                            ['5-105', 'Beban ATK', 'Beban Operasional', 'Alat tulis dan kebutuhan administrasi'],
                            ['5-106', 'Beban Transportasi', 'Beban Operasional', 'Biaya transportasi kegiatan kantor'],
                            ['5-107', 'Beban Pemeliharaan Kantor', 'Beban Operasional', 'Perawatan dan perbaikan kantor'],
                            ['5-108', 'Beban Sewa Kantor', 'Beban Operasional', 'Biaya sewa tempat kantor'],
                            ['5-109', 'Beban Konsumsi', 'Beban Operasional', 'Biaya konsumsi kegiatan kantor'],
                            ['5-110', 'Beban Perjalanan Dinas', 'Beban Operasional', 'Biaya perjalanan dinas kantor'],

                            ['5-111', 'Beban Penyusutan', 'Beban Lainnya', 'Penyusutan aset tetap kantor'],
                            ['5-112', 'Beban Administrasi Bank', 'Beban Lainnya', 'Biaya administrasi dan layanan bank'],
                            ['5-113', 'Beban Pajak dan Retribusi', 'Beban Lainnya', 'Pajak dan retribusi yang menjadi beban kantor'],
                            ['5-114', 'Beban Lain-lain', 'Beban Lainnya', 'Biaya lain di luar kelompok akun di atas'],
                        ];
                    @endphp

                    @foreach($daftarPengeluaran as $index => $akun)
                        <tr
                            data-akun-row
                            data-kode="{{ $akun[0] }}"
                            data-nama="{{ $akun[1] }}"
                            data-kelompok="{{ $akun[2] }}"
                            data-saldo-normal="Debit"
                        >
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $akun[0] }}</td>
                            <td>{{ $akun[1] }}</td>
                            <td>{{ $akun[2] }}</td>
                            <td>{{ $akun[3] }}</td>
                            <td>Debit</td>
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
