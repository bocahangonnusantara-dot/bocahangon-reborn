
@extends('layouts.app')

@section('title', 'SPT Tahunan')
@section('page-title', 'SPT Tahunan')

@section('content')

<div class="page-header">
    <h1>SPT Tahunan</h1>
    <p>
        Pengelolaan penghasilan, penghitungan Pajak Penghasilan,
        kredit pajak, dan persiapan pelaporan SPT Tahunan
        Notaris & PPAT.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- 01. PENGATURAN SPT --}}
    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>01. Pengaturan SPT Tahunan</h3>
                <p>Tentukan tahun pajak dan identitas wajib pajak.</p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Tahun Pajak</label>
                <select disabled>
                    <option value="">Pilih Tahun Pajak</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Nama Wajib Pajak</label>
                <input type="text" placeholder="Nama sesuai NPWP" disabled>
            </div>

            <div class="akun-form-group">
                <label>NPWP / NIK</label>
                <input type="text" placeholder="Masukkan NPWP / NIK" disabled>
            </div>

            <div class="akun-form-group">
                <label>Status PTKP</label>
                <select disabled>
                    <option value="">Pilih Status PTKP</option>
                    <option>TK/0</option>
                    <option>TK/1</option>
                    <option>TK/2</option>
                    <option>TK/3</option>
                    <option>K/0</option>
                    <option>K/1</option>
                    <option>K/2</option>
                    <option>K/3</option>
                    <option>K/I/0</option>
                    <option>K/I/1</option>
                    <option>K/I/2</option>
                    <option>K/I/3</option>
                </select>
            </div>

        </div>
    </div>

    {{-- 02. METODE PENGHITUNGAN --}}
    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>02. Metode Penghitungan Penghasilan Neto</h3>
                <p>
                    Pilih metode penghitungan sesuai ketentuan perpajakan
                    dan kondisi wajib pajak.
                </p>
            </div>
        </div>

        <div class="akun-form-grid">

            <div class="akun-form-group">
                <label>Metode Penghitungan</label>
                <select disabled>
                    <option value="">Pilih Metode</option>
                    <option>NPPN (Norma Penghitungan Penghasilan Neto)</option>
                    <option>Pembukuan</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Status Penggunaan NPPN</label>
                <select disabled>
                    <option value="">Pilih Status</option>
                    <option>Sudah Memberitahukan kepada DJP</option>
                    <option>Belum Memberitahukan kepada DJP</option>
                    <option>Tidak Menggunakan NPPN</option>
                </select>
            </div>

            <div class="akun-form-group">
                <label>Total Peredaran Bruto Setahun</label>
                <input type="text" placeholder="Rp 0" disabled>
            </div>

            <div class="akun-form-group">
                <label>Persentase Norma (%)</label>
                <input type="number" placeholder="Sesuai norma yang berlaku" disabled>
            </div>

        </div>

        <div class="akun-table-note">
            <span>
                NPPN dapat digunakan oleh wajib pajak orang pribadi
                yang memenuhi persyaratan peredaran bruto kurang dari Rp4,8 miliar.
            </span>
            <span>Persentase norma harus mengikuti ketentuan DJP.</span>
        </div>
    </div>

    {{-- 03. RINGKASAN PAJAK --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Penghasilan Bruto</span>
            <strong>Rp 0</strong>
            <small>Total penerimaan setahun</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Penghasilan Neto</span>
            <strong>Rp 0</strong>
            <small>Hasil penghitungan penghasilan neto</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Penghasilan Kena Pajak</span>
            <strong>Rp 0</strong>
            <small>Setelah pengurangan PTKP</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">PPh Terutang</span>
            <strong>Rp 0</strong>
            <small>Hasil penghitungan tarif progresif</small>
        </div>

    </div>

    {{-- 04. REKAP PENGHASILAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>03. Rekapitulasi Penghasilan</h3>
                <p>Penghasilan bruto dari pekerjaan bebas dan sumber lainnya.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Sumber Penghasilan</th>
                        <th>Keterangan</th>
                        <th style="text-align:right;">Penghasilan Bruto (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Jasa Notaris</td>
                        <td>Penghasilan pekerjaan bebas Notaris</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jasa PPAT</td>
                        <td>Penghasilan pekerjaan bebas PPAT</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Penghasilan Lainnya</td>
                        <td>Penghasilan lain yang perlu dilaporkan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="3">TOTAL PENGHASILAN BRUTO</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- 05. PENGHITUNGAN NETO --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>04. Penghitungan Penghasilan Neto</h3>
                <p>Rincian penghitungan penghasilan neto sebelum PTKP.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>Uraian</th>
                        <th style="text-align:right;">Jumlah (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Total Penghasilan Bruto</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>Persentase Norma / Biaya Usaha</td>
                        <td style="text-align:right;">-</td>
                    </tr>
                    <tr>
                        <td>Penghasilan Neto</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>Penghasilan Tidak Kena Pajak (PTKP)</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th>PENGHASILAN KENA PAJAK (PKP)</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- 06. TARIF PROGRESIF --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>05. Penghitungan PPh Orang Pribadi</h3>
                <p>
                    Tarif progresif diterapkan secara bertingkat
                    pada setiap lapisan Penghasilan Kena Pajak.
                </p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>Lapisan PKP</th>
                        <th style="text-align:right;">Tarif</th>
                        <th style="text-align:right;">PPh per Lapisan (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Sampai dengan Rp60.000.000</td>
                        <td style="text-align:right;">5%</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>Di atas Rp60.000.000 s.d. Rp250.000.000</td>
                        <td style="text-align:right;">15%</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>Di atas Rp250.000.000 s.d. Rp500.000.000</td>
                        <td style="text-align:right;">25%</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>Di atas Rp500.000.000 s.d. Rp5.000.000.000</td>
                        <td style="text-align:right;">30%</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>Di atas Rp5.000.000.000</td>
                        <td style="text-align:right;">35%</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL PPh TERUTANG</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Tarif diterapkan secara progresif, bukan satu tarif untuk seluruh PKP.</span>
            <span>Tarif berdasarkan ketentuan PPh orang pribadi.</span>
        </div>

    </div>

    {{-- 07. KREDIT PAJAK --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>06. Kredit Pajak dan Angsuran</h3>
                <p>Catat pajak yang telah dipotong, dipungut, atau dibayar.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Kredit Pajak</th>
                        <th>Keterangan</th>
                        <th style="text-align:right;">Jumlah (Rp)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>PPh Pasal 21</td>
                        <td>Pajak yang telah dipotong pihak lain</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>PPh Pasal 23</td>
                        <td>Pajak yang telah dipotong pihak lain, jika relevan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>PPh Pasal 25</td>
                        <td>Angsuran pajak selama tahun berjalan</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Kredit Pajak Lainnya</td>
                        <td>Sesuai bukti potong atau pembayaran yang sah</td>
                        <td style="text-align:right;">0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="3">TOTAL KREDIT PAJAK</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- 08. STATUS SPT --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>07. Status Akhir SPT Tahunan</h3>
                <p>Ringkasan pajak terutang setelah dikurangi kredit pajak.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <tbody>
                    <tr>
                        <td>PPh Terutang</td>
                        <td style="text-align:right;">Rp 0</td>
                    </tr>
                    <tr>
                        <td>Total Kredit Pajak</td>
                        <td style="text-align:right;">Rp 0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th>PAJAK KURANG / LEBIH BAYAR</th>
                        <th style="text-align:right;">Rp 0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Status SPT: Belum dihitung.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
