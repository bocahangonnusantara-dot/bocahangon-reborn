
@extends('layouts.app')

@section('title', 'Akun Aset')
@section('page-title', 'Akun Aset')

@section('content')

<div class="page-header">
    <h1>Akun Aset</h1>
    <p>
        Pengelolaan daftar akun kekayaan kantor Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- RINGKASAN --}}
    
<div class="akun-summary-grid">

    <div class="akun-summary-card">
        <span class="akun-summary-label">Total Akun</span>
        <strong data-akun-total>23</strong>
        <small>Seluruh kelompok aset</small>
    </div>

    <div class="akun-summary-card">
        <span class="akun-summary-label">Aset Lancar</span>
        <strong data-akun-lancar>9</strong>
        <small>Termasuk akun pengendali piutang</small>
    </div>

    <div class="akun-summary-card">
        <span class="akun-summary-label">Aset Tetap</span>
        <strong data-akun-tetap>8</strong>
        <small>Aset berwujud kantor</small>
    </div>

    <div class="akun-summary-card">
        <span class="akun-summary-label">Kontra-Aset</span>
        <strong data-akun-kontra>6</strong>
        <small>Akumulasi penyusutan</small>
    </div>

</div>


    {{-- DAFTAR AKUN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Akun Aset</h3>
                <p>Daftar kode dan nama akun aset kantor.</p>
            </div>

            <details class="akun-tambah-wrapper">
                <summary class="btn-tambah-akun">
                    <span>＋</span> Tambah Akun
                </summary>

                <div class="akun-form-panel">
                    <h4>Form Tambah Akun Aset</h4>

                    <form id="formTambahAkunAset">
                        <div class="akun-form-grid">
                            <div class="akun-form-group">
                                <label for="kodeAkunAset">Kode Akun</label>
                                <input type="text" id="kodeAkunAset" name="kode"
                                    placeholder="Pilih kelompok aset terlebih dahulu"
                                    readonly required>
                            </div>

                            <div class="akun-form-group">
                                <label for="namaAkunAset">Nama Akun</label>
                                <input type="text" id="namaAkunAset" name="nama"
                                    placeholder="Masukkan nama akun" required>
                            </div>

                            <div class="akun-form-group">
                                <label for="kelompokAkunAset">Kelompok Aset</label>
                                <select id="kelompokAkunAset" name="kelompok" required>
                                    <option value="">Pilih kelompok aset</option>
                                    <option value="Aset Lancar">Aset Lancar</option>
                                    <option value="Aset Tetap">Aset Tetap</option>
                                    <option value="Kontra-Aset">Kontra-Aset</option>
                                </select>
                            </div>

                            <div class="akun-form-group">
                                <label for="saldoNormalAset">Saldo Normal</label>
                                <input type="text" id="saldoNormalAset"
                                    name="saldo_normal" value="Debit" readonly>
                            </div>

                            <div class="akun-form-group akun-form-full">
                                <label for="keteranganAkunAset">Keterangan</label>
                                <textarea id="keteranganAkunAset" name="keterangan"
                                    placeholder="Keterangan akun" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="akun-form-actions">
                            <button type="submit" class="btn-tambah-akun">Simpan Akun</button>
                            <button type="reset" class="btn-reset-akun">Reset</button>
                        </div>
                    </form>

                    <small>
                        Penambahan akun saat ini merupakan simulasi browser.
                        Data belum tersimpan ke database.
                    </small>
                </div>
            </details>
        </div>

        {{-- TABEL --}}
        <div class="akun-table-wrapper">
            <table class="akun-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Kelompok</th>
                        <th>Keterangan</th>
                        <th>Saldo Normal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                
<tbody>

    {{-- ASET LANCAR --}}
    <tr data-akun-row data-kode="1-100" data-nama="Kas"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>1</td>
        <td>1-100</td>
        <td>Kas</td>
        <td>Aset Lancar</td>
        <td>Kas tunai kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-101" data-nama="Bank"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>2</td>
        <td>1-101</td>
        <td>Bank</td>
        <td>Aset Lancar</td>
        <td>Saldo rekening bank kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-102" data-nama="Deposito"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>3</td>
        <td>1-102</td>
        <td>Deposito</td>
        <td>Aset Lancar</td>
        <td>Simpanan deposito yang memenuhi klasifikasi aset lancar</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-103" data-nama="Piutang Usaha"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>4</td>
        <td>1-103</td>
        <td>Piutang Usaha</td>
        <td>Aset Lancar</td>
        <td>Akun pengendali transaksi piutang</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-104" data-nama="Perlengkapan Kantor"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>5</td>
        <td>1-104</td>
        <td>Perlengkapan Kantor</td>
        <td>Aset Lancar</td>
        <td>Persediaan perlengkapan kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-105" data-nama="Uang Muka"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>6</td>
        <td>1-105</td>
        <td>Uang Muka</td>
        <td>Aset Lancar</td>
        <td>Pembayaran uang muka</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-106" data-nama="Biaya Dibayar di Muka"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>7</td>
        <td>1-106</td>
        <td>Biaya Dibayar di Muka</td>
        <td>Aset Lancar</td>
        <td>Biaya yang manfaatnya untuk periode berikutnya</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-107" data-nama="Pajak Dibayar di Muka"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>8</td>
        <td>1-107</td>
        <td>Pajak Dibayar di Muka</td>
        <td>Aset Lancar</td>
        <td>Pajak yang telah dibayar di muka</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-108" data-nama="Aset Lancar Lainnya"
        data-kelompok="Aset Lancar" data-saldo-normal="Debit">
        <td>9</td>
        <td>1-108</td>
        <td>Aset Lancar Lainnya</td>
        <td>Aset Lancar</td>
        <td>Aset lancar lainnya</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>

    {{-- ASET TETAP --}}
    <tr data-akun-row data-kode="1-200" data-nama="Tanah"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>10</td>
        <td>1-200</td>
        <td>Tanah</td>
        <td>Aset Tetap</td>
        <td>Tanah milik kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-201" data-nama="Bangunan"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>11</td>
        <td>1-201</td>
        <td>Bangunan</td>
        <td>Aset Tetap</td>
        <td>Bangunan milik kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-202" data-nama="Kendaraan"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>12</td>
        <td>1-202</td>
        <td>Kendaraan</td>
        <td>Aset Tetap</td>
        <td>Kendaraan operasional kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-203" data-nama="Peralatan Kantor"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>13</td>
        <td>1-203</td>
        <td>Peralatan Kantor</td>
        <td>Aset Tetap</td>
        <td>Peralatan operasional kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-204" data-nama="Komputer dan Laptop"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>14</td>
        <td>1-204</td>
        <td>Komputer dan Laptop</td>
        <td>Aset Tetap</td>
        <td>Perangkat komputer dan laptop</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-205" data-nama="Furniture dan Inventaris Kantor"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>15</td>
        <td>1-205</td>
        <td>Furniture dan Inventaris Kantor</td>
        <td>Aset Tetap</td>
        <td>Meja, kursi, lemari dan inventaris lainnya</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-206" data-nama="Peralatan Elektronik"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>16</td>
        <td>1-206</td>
        <td>Peralatan Elektronik</td>
        <td>Aset Tetap</td>
        <td>Peralatan elektronik kantor</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-207" data-nama="Aset Tetap Lainnya"
        data-kelompok="Aset Tetap" data-saldo-normal="Debit">
        <td>17</td>
        <td>1-207</td>
        <td>Aset Tetap Lainnya</td>
        <td>Aset Tetap</td>
        <td>Aset tetap lainnya</td>
        <td><span class="akun-saldo-normal">Debit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>

    {{-- AKUMULASI PENYUSUTAN --}}
    <tr data-akun-row data-kode="1-300" data-nama="Akumulasi Penyusutan Bangunan"
        data-kelompok="Kontra-Aset" data-saldo-normal="Kredit">
        <td>18</td>
        <td>1-300</td>
        <td>Akumulasi Penyusutan Bangunan</td>
        <td>Kontra-Aset</td>
        <td>Pengurang nilai tercatat bangunan</td>
        <td><span class="akun-saldo-normal">Kredit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-301" data-nama="Akumulasi Penyusutan Kendaraan"
        data-kelompok="Kontra-Aset" data-saldo-normal="Kredit">
        <td>19</td>
        <td>1-301</td>
        <td>Akumulasi Penyusutan Kendaraan</td>
        <td>Kontra-Aset</td>
        <td>Pengurang nilai tercatat kendaraan</td>
        <td><span class="akun-saldo-normal">Kredit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-302" data-nama="Akumulasi Penyusutan Peralatan Kantor"
        data-kelompok="Kontra-Aset" data-saldo-normal="Kredit">
        <td>20</td>
        <td>1-302</td>
        <td>Akumulasi Penyusutan Peralatan Kantor</td>
        <td>Kontra-Aset</td>
        <td>Pengurang nilai tercatat peralatan kantor</td>
        <td><span class="akun-saldo-normal">Kredit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-303" data-nama="Akumulasi Penyusutan Komputer dan Laptop"
        data-kelompok="Kontra-Aset" data-saldo-normal="Kredit">
        <td>21</td>
        <td>1-303</td>
        <td>Akumulasi Penyusutan Komputer dan Laptop</td>
        <td>Kontra-Aset</td>
        <td>Pengurang nilai tercatat komputer dan laptop</td>
        <td><span class="akun-saldo-normal">Kredit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-304" data-nama="Akumulasi Penyusutan Furniture"
        data-kelompok="Kontra-Aset" data-saldo-normal="Kredit">
        <td>22</td>
        <td>1-304</td>
        <td>Akumulasi Penyusutan Furniture</td>
        <td>Kontra-Aset</td>
        <td>Pengurang nilai tercatat furniture</td>
        <td><span class="akun-saldo-normal">Kredit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>
    <tr data-akun-row data-kode="1-305" data-nama="Akumulasi Penyusutan Aset Tetap Lainnya"
        data-kelompok="Kontra-Aset" data-saldo-normal="Kredit">
        <td>23</td>
        <td>1-305</td>
        <td>Akumulasi Penyusutan Aset Tetap Lainnya</td>
        <td>Kontra-Aset</td>
        <td>Pengurang nilai tercatat aset tetap lainnya</td>
        <td><span class="akun-saldo-normal">Kredit</span></td>
        <td><span class="akun-status">Contoh</span></td>
    </tr>

</tbody>


            </table>
        </div>

        <div class="akun-table-note">
            <span>Data di atas hanya ilustrasi rancangan akun.</span>
            <span>Belum tersimpan ke database.</span>
        </div>

    </div>

</div>

@endsection
