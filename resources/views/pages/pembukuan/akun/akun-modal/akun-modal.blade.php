
@extends('layouts.app')

@section('title', 'Akun Modal')
@section('page-title', 'Akun Modal')

@section('content')

<div class="page-header">
    <h1>Akun Modal</h1>
    <p>Pengelolaan akun permodalan dan ekuitas kantor Notaris & PPAT.</p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    <div class="akun-summary-grid">
        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Akun</span>
            <strong data-modal-total>6</strong>
            <small>Seluruh akun modal</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Modal</span>
            <strong data-modal-modal>2</strong>
            <small>Modal pemilik dan tambahan modal</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Kontra Modal</span>
            <strong data-modal-kontra>1</strong>
            <small>Prive pemilik</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Laba dan Rugi</span>
            <strong data-modal-labarugi>3</strong>
            <small>Saldo dan hasil usaha</small>
        </div>
    </div>

    {{-- DAFTAR AKUN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Akun Modal</h3>
                <p>Daftar kode dan nama akun permodalan kantor.</p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Akun
                </summary>

                <div class="akun-form-panel">
                    <h4>Form Tambah Akun Modal</h4>

                    <form id="formTambahAkunModal">
                        <div class="akun-form-grid">

                            <div class="akun-form-group">
                                <label for="kodeAkunModal">Kode Akun</label>
                                <input type="text"
                                    id="kodeAkunModal"
                                    name="kode"
                                    placeholder="Terisi otomatis"
                                    readonly
                                    required>
                            </div>

                            <div class="akun-form-group">
                                <label for="namaAkunModal">Nama Akun</label>
                                <input type="text"
                                    id="namaAkunModal"
                                    name="nama"
                                    placeholder="Masukkan nama akun"
                                    required>
                            </div>

                            <div class="akun-form-group">
                                <label for="jenisAkunModal">Jenis Akun</label>
                                <select id="jenisAkunModal" name="jenis" required>
                                    <option value="">Pilih jenis akun</option>
                                    <option value="Modal">Modal</option>
                                    <option value="Kontra Modal">Kontra Modal</option>
                                    <option value="Laba">Laba</option>
                                    <option value="Rugi">Rugi</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label for="saldoNormalModal">Saldo Normal</label>
                                <input type="text"
                                    id="saldoNormalModal"
                                    value=""
                                    placeholder="Otomatis berdasarkan jenis"
                                    readonly>
                            </div>

                            <div class="akun-form-group akun-form-full">
                                <label for="keteranganAkunModal">Keterangan</label>
                                <textarea id="keteranganAkunModal"
                                    name="keterangan"
                                    rows="2"
                                    placeholder="Keterangan akun"></textarea>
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
                        Penambahan akun saat ini hanya simulasi browser.
                        Data belum tersimpan ke database.
                    </small>
                </div>
            </details>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:12px;margin:20px 0;">
            <input type="text"
                id="cariAkunModal"
                placeholder="Cari kode atau nama akun...">

            <select id="filterJenisModal">
                <option value="">Semua Jenis Akun</option>
                <option value="Modal">Modal</option>
                <option value="Kontra Modal">Kontra Modal</option>
                <option value="Laba">Laba</option>
                <option value="Rugi">Rugi</option>
            </select>

            <select id="filterSaldoModal">
                <option value="">Semua Saldo Normal</option>
                <option value="Debit">Debit</option>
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
                        <th>Jenis Akun</th>
                        <th>Keterangan</th>
                        <th>Saldo Normal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="daftarAkunModal">

                    @php
                        $daftarModal = [
                            ['3-100','Modal Pemilik','Modal','Modal awal pemilik kantor','Kredit'],
                            ['3-101','Tambahan Modal','Modal','Penambahan modal pemilik','Kredit'],
                            ['3-102','Prive Pemilik','Kontra Modal','Pengambilan dana untuk keperluan pribadi pemilik','Debit'],
                            ['3-103','Saldo Laba','Laba','Akumulasi laba periode sebelumnya','Kredit'],
                            ['3-104','Laba Tahun Berjalan','Laba','Laba yang diperoleh pada periode berjalan','Kredit'],
                            ['3-105','Rugi Tahun Berjalan','Rugi','Kerugian yang terjadi pada periode berjalan','Debit'],
                        ];
                    @endphp

                    @foreach($daftarModal as $index => $akun)
                        <tr data-akun-row
                            data-kode="{{ $akun[0] }}"
                            data-nama="{{ $akun[1] }}"
                            data-jenis="{{ $akun[2] }}"
                            data-saldo-normal="{{ $akun[4] }}">

                            <td>{{ $index + 1 }}</td>
                            <td>{{ $akun[0] }}</td>
                            <td>{{ $akun[1] }}</td>
                            <td>{{ $akun[2] }}</td>
                            <td>{{ $akun[3] }}</td>
                            <td>{{ $akun[4] }}</td>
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
