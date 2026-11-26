
@extends('layouts.app')

@section('title', 'Akun Piutang')
@section('page-title', 'Akun Piutang')

@section('content')

<div class="page-header">
    <h1>Akun Piutang</h1>
    <p>Pengelolaan klasifikasi piutang kantor Notaris & PPAT.</p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Klasifikasi</span>
            <strong data-piutang-total>5</strong>
            <small>Seluruh jenis piutang</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Jasa</span>
            <strong data-piutang-jasa>2</strong>
            <small>Notaris dan PPAT</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Internal</span>
            <strong data-piutang-internal>1</strong>
            <small>Piutang karyawan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Piutang Lainnya</span>
            <strong data-piutang-lainnya>2</strong>
            <small>Klien dan lainnya</small>
        </div>
    </div>

    {{-- DAFTAR KLASIFIKASI --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Klasifikasi Piutang</h3>
                <p>Daftar jenis piutang yang digunakan dalam pencatatan kantor.</p>
            </div>

            <details class="akun-tambah-wrapper" id="wrapperTambahPiutang">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Klasifikasi
                </summary>

                <div class="akun-form-panel">
                    <h4>Form Tambah Klasifikasi Piutang</h4>

                    <form id="formTambahKlasifikasiPiutang">
                        <div class="akun-form-grid">

                            <div class="akun-form-group">
                                <label for="kodeReferensiPiutang">Kode Referensi</label>
                                <input
                                    type="text"
                                    id="kodeReferensiPiutang"
                                    readonly
                                    placeholder="Terisi otomatis"
                                    required
                                >
                            </div>

                            <div class="akun-form-group">
                                <label for="namaKlasifikasiPiutang">Nama Piutang</label>
                                <input
                                    type="text"
                                    id="namaKlasifikasiPiutang"
                                    placeholder="Masukkan nama klasifikasi"
                                    required
                                >
                            </div>

                            <div class="akun-form-group">
                                <label for="kelompokKlasifikasiPiutang">Kelompok Piutang</label>
                                <select id="kelompokKlasifikasiPiutang" required>
                                    <option value="">Pilih kelompok</option>
                                    <option value="Piutang Jasa">Piutang Jasa</option>
                                    <option value="Piutang Internal">Piutang Internal</option>
                                    <option value="Piutang Lainnya">Piutang Lainnya</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label for="keteranganKlasifikasiPiutang">Keterangan</label>
                                <input
                                    type="text"
                                    id="keteranganKlasifikasiPiutang"
                                    placeholder="Keterangan klasifikasi"
                                >
                            </div>

                        </div>

                        <div style="display:flex;gap:10px;margin-top:16px;">
                            <button type="submit" class="btn-tambah-akun">
                                Simpan Klasifikasi
                            </button>

                            <button type="reset" class="btn-tambah-akun">
                                Reset
                            </button>
                        </div>
                    </form>

                    <small>
                        Penambahan klasifikasi saat ini merupakan simulasi browser.
                        Data belum tersimpan ke database.
                    </small>
                </div>
            </details>
        </div>

        {{-- AKUN PENGENDALI --}}
        <div class="akun-info-piutang">
            <div>
                <strong>Akun Pengendali Buku Besar</strong>
                <p>1-103 — Piutang Usaha</p>
            </div>

            <span class="akun-status">Akun Aset</span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:12px;margin:20px 0;">
            <input
                type="text"
                id="cariKlasifikasiPiutang"
                placeholder="Cari kode atau nama piutang..."
            >

            <select id="filterKelompokPiutang">
                <option value="">Semua Kelompok</option>
                <option value="Piutang Jasa">Piutang Jasa</option>
                <option value="Piutang Internal">Piutang Internal</option>
                <option value="Piutang Lainnya">Piutang Lainnya</option>
            </select>
        </div>

        {{-- TABEL --}}
        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Referensi</th>
                        <th>Nama Piutang</th>
                        <th>Kelompok</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="daftarKlasifikasiPiutang">

                    @php
                        $daftarPiutang = [
                            ['PIU-001', 'Piutang Jasa Notaris', 'Piutang Jasa', 'Tagihan atas jasa pelayanan Notaris'],
                            ['PIU-002', 'Piutang Jasa PPAT', 'Piutang Jasa', 'Tagihan atas jasa pelayanan PPAT'],
                            ['PIU-003', 'Piutang kepada Klien', 'Piutang Lainnya', 'Tagihan kepada klien atas kewajiban pembayaran'],
                            ['PIU-004', 'Piutang Karyawan', 'Piutang Internal', 'Tagihan kepada karyawan kantor'],
                            ['PIU-005', 'Piutang Lain-lain', 'Piutang Lainnya', 'Piutang di luar klasifikasi lainnya'],
                        ];
                    @endphp

                    @foreach($daftarPiutang as $index => $piutang)
                        <tr
                            data-piutang-row
                            data-kode="{{ $piutang[0] }}"
                            data-nama="{{ $piutang[1] }}"
                            data-kelompok="{{ $piutang[2] }}"
                        >
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $piutang[0] }}</td>
                            <td>{{ $piutang[1] }}</td>
                            <td>{{ $piutang[2] }}</td>
                            <td>{{ $piutang[3] }}</td>
                            <td><span class="akun-status">Contoh</span></td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Klasifikasi piutang menggunakan akun pengendali 1-103 — Piutang Usaha.</span>
            <span>Belum tersimpan ke database.</span>
        </div>

    </div>
</div>

@endsection
