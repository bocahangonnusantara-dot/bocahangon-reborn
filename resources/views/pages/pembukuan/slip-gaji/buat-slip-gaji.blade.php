@extends('layouts.app')

@section('title', 'Buat Slip Gaji')
@section('page-title', 'Buat Slip Gaji')

@section('content')
<div class="page-header">
    <h1>Buat Slip Gaji</h1>
    <p>Input rincian penghasilan dan potongan karyawan.</p>
</div>

<div class="pembukuan-akun" data-slip-page="create"
     data-index-url="{{ route('pembukuan.slip-gaji.index') }}"
     data-preview-base="{{ url('/pembukuan/slip-gaji') }}">

    <div class="slip-page-panel">
        <div class="slip-page-header">
            <div>
                <h3>Input Penggajian Karyawan</h3>
                <p id="labelPeriode">Periode penggajian</p>
            </div>
            <button type="button" class="btn-tambah-akun slip-btn-secondary" id="btnKembaliDaftar">
                Kembali ke Daftar
            </button>
        </div>

        <form id="formInputSlip">
            <h4 class="slip-section-heading">Identitas Karyawan</h4>

            <div class="slip-input-grid">
                <div class="slip-input-group">
                    <label for="namaKaryawan">Nama Karyawan *</label>
                    <input type="text" id="namaKaryawan" required placeholder="Masukkan nama karyawan">
                </div>
                <div class="slip-input-group">
                    <label for="jabatanKaryawan">Jabatan *</label>
                    <input type="text" id="jabatanKaryawan" required placeholder="Masukkan jabatan">
                </div>
                <div class="slip-input-group">
                    <label>Periode Penggajian</label>
                    <input type="text" id="periodePenggajian" readonly>
                </div>
                <div class="slip-input-group">
                    <label for="tanggalPembayaran">Tanggal Pembayaran *</label>
                    <input type="date" id="tanggalPembayaran" required>
                </div>
            </div>

            <h4 class="slip-section-heading">Rincian Penghasilan</h4>

            <div class="slip-input-grid">
                <div class="slip-input-group">
                    <label for="gajiPokok">Gaji Pokok (Rp) *</label>
                    <input type="number" id="gajiPokok" min="0" value="0" required>
                </div>
                <div class="slip-input-group">
                    <label for="tunjangan">Tunjangan (Rp)</label>
                    <input type="number" id="tunjangan" min="0" value="0">
                </div>
                <div class="slip-input-group">
                    <label for="lembur">Uang Lembur (Rp)</label>
                    <input type="number" id="lembur" min="0" value="0">
                </div>
                <div class="slip-input-group">
                    <label for="bonus">Bonus / Insentif (Rp)</label>
                    <input type="number" id="bonus" min="0" value="0">
                </div>
            </div>

            <h4 class="slip-section-heading">Rincian Potongan</h4>

            <div class="slip-input-grid">
                <div class="slip-input-group">
                    <label for="pph21">PPh 21 (Rp)</label>
                    <input type="number" id="pph21" min="0" value="0">
                </div>
                <div class="slip-input-group">
                    <label for="potonganLain">Potongan Lainnya (Rp)</label>
                    <input type="number" id="potonganLain" min="0" value="0">
                </div>
                <div class="slip-input-group">
                    <label for="statusPembayaran">Status Pembayaran</label>
                    <select id="statusPembayaran">
                        <option value="Belum Dibayar">Belum Dibayar</option>
                        <option value="Sudah Dibayar">Sudah Dibayar</option>
                    </select>
                </div>
            </div>

            <div class="slip-summary-input">
                <div class="slip-summary-row">
                    <span>Total Gaji Bruto</span>
                    <strong id="totalBruto">Rp 0</strong>
                </div>
                <div class="slip-summary-row">
                    <span>Total Potongan</span>
                    <strong id="totalPotongan">Rp 0</strong>
                </div>
                <div class="slip-summary-row slip-summary-net">
                    <span>Gaji Bersih</span>
                    <strong id="totalBersih">Rp 0</strong>
                </div>
            </div>

            <div class="slip-form-actions">
                <button type="button" class="btn-tambah-akun slip-btn-secondary" id="btnBatalInput">
                    Batal
                </button>
                <button type="submit" class="btn-tambah-akun">
                    Simpan dan Lihat Preview
                </button>
            </div>
        </form>
    </div>
</div>
@endsection