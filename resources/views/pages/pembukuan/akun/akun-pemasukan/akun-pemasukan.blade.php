
@extends('layouts.app')

@section('title', 'Akun Pemasukan')
@section('page-title', 'Akun Pemasukan')

@section('content')

<div class="page-header">
    <h1>Akun Pemasukan</h1>
    <p>Pengelolaan daftar akun pendapatan kantor Notaris & PPAT.</p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Akun</span>
            <strong data-pemasukan-total>7</strong>
            <small>Seluruh akun pemasukan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pendapatan Notaris</span>
            <strong data-pemasukan-notaris>3</strong>
            <small>Jasa dan layanan Notaris</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pendapatan PPAT</span>
            <strong data-pemasukan-ppat>1</strong>
            <small>Jasa layanan PPAT</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Pendapatan Lainnya</span>
            <strong data-pemasukan-lainnya>3</strong>
            <small>Pendapatan layanan lainnya</small>
        </div>
    </div>

    {{-- DAFTAR AKUN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Akun Pemasukan</h3>
                <p>Daftar kode dan nama akun pendapatan kantor.</p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Akun
                </summary>

                <div class="akun-form-panel">
                    <h4>Form Tambah Akun Pemasukan</h4>

                    <form id="formTambahAkunPemasukan">
                        <div class="akun-form-grid">

                            <div class="akun-form-group">
                                <label for="kodeAkunPemasukan">Kode Akun</label>
                                <input
                                    type="text"
                                    id="kodeAkunPemasukan"
                                    name="kode"
                                    placeholder="Terisi otomatis"
                                    readonly
                                    required
                                >
                            </div>

                            <div class="akun-form-group">
                                <label for="namaAkunPemasukan">Nama Akun</label>
                                <input
                                    type="text"
                                    id="namaAkunPemasukan"
                                    name="nama"
                                    placeholder="Masukkan nama akun"
                                    required
                                >
                            </div>

                            <div class="akun-form-group">
                                <label for="jenisPendapatan">Jenis Pendapatan</label>
                                <select
                                    id="jenisPendapatan"
                                    name="jenis"
                                    required
                                >
                                    <option value="">Pilih jenis pendapatan</option>
                                    <option value="Notaris">Pendapatan Notaris</option>
                                    <option value="PPAT">Pendapatan PPAT</option>
                                    <option value="Lainnya">Pendapatan Lainnya</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label for="saldoNormalPemasukan">Saldo Normal</label>
                                <input
                                    type="text"
                                    id="saldoNormalPemasukan"
                                    value="Kredit"
                                    readonly
                                >
                            </div>

                            <div class="akun-form-group akun-form-full">
                                <label for="keteranganAkunPemasukan">Keterangan</label>
                                <textarea
                                    id="keteranganAkunPemasukan"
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
                id="cariAkunPemasukan"
                placeholder="Cari kode atau nama akun..."
            >

            <select id="filterJenisPemasukan">
                <option value="">Semua Jenis Pendapatan</option>
                <option value="Notaris">Notaris</option>
                <option value="PPAT">PPAT</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <select id="filterSaldoPemasukan">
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
                        <th>Jenis Pendapatan</th>
                        <th>Keterangan</th>
                        <th>Saldo Normal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="daftarAkunPemasukan">

                    @php
                        $daftarPemasukan = [
                            ['4-100', 'Pendapatan Jasa Notaris', 'Notaris', 'Pendapatan dari jasa pembuatan akta Notaris'],
                            ['4-101', 'Pendapatan Legalisasi', 'Notaris', 'Pendapatan dari layanan legalisasi'],
                            ['4-102', 'Pendapatan Waarmerking', 'Notaris', 'Pendapatan dari layanan waarmerking'],
                            ['4-103', 'Pendapatan Jasa PPAT', 'PPAT', 'Pendapatan dari jasa pembuatan akta PPAT'],
                            ['4-104', 'Pendapatan Konsultasi', 'Lainnya', 'Pendapatan dari jasa konsultasi hukum'],
                            ['4-105', 'Pendapatan Administrasi', 'Lainnya', 'Pendapatan dari layanan administrasi'],
                            ['4-106', 'Pendapatan Lain-lain', 'Lainnya', 'Pendapatan di luar kegiatan utama kantor'],
                        ];
                    @endphp

                    @foreach($daftarPemasukan as $index => $akun)
                        <tr
                            data-akun-row
                            data-kode="{{ $akun[0] }}"
                            data-nama="{{ $akun[1] }}"
                            data-jenis="{{ $akun[2] }}"
                            data-saldo-normal="Kredit"
                        >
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
