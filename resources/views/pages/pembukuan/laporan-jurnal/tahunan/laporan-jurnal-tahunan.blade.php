
@extends('layouts.app')

@section('title', 'Laporan Jurnal Tahunan')
@section('page-title', 'Laporan Jurnal Tahunan')

@section('content')

<div class="page-header">
    <h1>Laporan Jurnal Tahunan</h1>
    <p>
        Rekapitulasi aktivitas transaksi dan kondisi keuangan kantor
        Notaris & PPAT selama satu tahun pembukuan.
    </p>
</div>

<div class="pembukuan-akun">

    {{-- FILTER TAHUN --}}
    <div class="akun-panel">
        <div class="akun-panel-header">
            <div>
                <h3>Pengaturan Laporan Tahunan</h3>
                <p>Pilih tahun buku yang ingin ditampilkan.</p>
            </div>
        </div>

        <div class="akun-form-grid">
            <div class="akun-form-group">
                <label>Tahun Buku</label>
                <select disabled>
                    <option value="">Pilih Tahun</option>
                </select>
            </div>
        </div>

        <div style="display:flex; gap:10px; margin-top:20px; flex-wrap:wrap;">
            <button type="button" class="btn-tambah-akun" disabled>
                Tampilkan Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Cetak Laporan
            </button>

            <button type="button" class="btn-tambah-akun" disabled>
                Ekspor Excel
            </button>
        </div>
    </div>

    {{-- RINGKASAN TAHUNAN --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Transaksi Jurnal</span>
            <strong>0</strong>
            <small>Jumlah jurnal selama satu tahun</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Debit</span>
            <strong>Rp 0</strong>
            <small>Akumulasi debit tahunan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Kredit</span>
            <strong>Rp 0</strong>
            <small>Akumulasi kredit tahunan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Status Jurnal</span>
            <strong>Belum Dihitung</strong>
            <small>Keseimbangan debit dan kredit</small>
        </div>

    </div>

    {{-- RINGKASAN HASIL USAHA --}}
    <div class="akun-summary-grid">

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Pendapatan</span>
            <strong>Rp 0</strong>
            <small>Pendapatan selama satu tahun</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Total Beban</span>
            <strong>Rp 0</strong>
            <small>Beban selama satu tahun</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Laba / Rugi Bersih</span>
            <strong>Rp 0</strong>
            <small>Hasil usaha tahunan</small>
        </div>

        <div class="akun-summary-card">
            <span class="akun-summary-label">Jumlah Bulan Aktif</span>
            <strong>0</strong>
            <small>Bulan dengan aktivitas pembukuan</small>
        </div>

    </div>

    {{-- REKAPITULASI PER BULAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Rekapitulasi Pembukuan Per Bulan</h3>
                <p>Ringkasan aktivitas keuangan selama tahun buku terpilih.</p>
            </div>
        </div>

        <div class="akun-table-wrapper">
            <table class="akun-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Bulan</th>
                        <th style="text-align:right;">Pendapatan (Rp)</th>
                        <th style="text-align:right;">Beban (Rp)</th>
                        <th style="text-align:right;">Laba / Rugi (Rp)</th>
                        <th>Jumlah Jurnal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ([
                        'Januari', 'Februari', 'Maret', 'April',
                        'Mei', 'Juni', 'Juli', 'Agustus',
                        'September', 'Oktober', 'November', 'Desember'
                    ] as $index => $bulan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $bulan }}</td>
                            <td style="text-align:right;">0</td>
                            <td style="text-align:right;">0</td>
                            <td style="text-align:right;">0</td>
                            <td>0</td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL TAHUNAN</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th>0</th>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- DAFTAR JURNAL TAHUNAN --}}
    <div class="akun-panel">

        <div class="akun-panel-header">
            <div>
                <h3>Daftar Jurnal Tahunan</h3>
                <p>Riwayat seluruh jurnal pada tahun buku terpilih.</p>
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
                        <th style="text-align:right;">Debit (Rp)</th>
                        <th style="text-align:right;">Kredit (Rp)</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:35px 15px;">
                            <strong>Belum ada jurnal tahunan.</strong>
                            <br>
                            <small>
                                Jurnal pembukuan pada tahun terpilih
                                nantinya akan ditampilkan di sini.
                            </small>
                        </td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4">TOTAL TAHUNAN</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th style="text-align:right;">Rp 0</th>
                        <th>-</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="akun-table-note">
            <span>Rekapitulasi bersumber dari seluruh transaksi jurnal selama tahun buku terpilih.</span>
            <span>Belum terhubung ke database.</span>
        </div>

    </div>

</div>

@endsection
