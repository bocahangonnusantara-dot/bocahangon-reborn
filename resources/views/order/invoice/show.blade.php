@extends('layouts.app')
@section('page-title', 'Detail Invoice')
@section('content')
@php
    $rupiah = fn ($nilai) => number_format((float) $nilai, 0, ',', '.');
    $tanggal = fn ($nilai) => $nilai ? \Illuminate\Support\Carbon::parse($nilai)->format('d-m-Y') : '-';
    $status = ['belum_dibayar' => 'Belum Dibayar', 'dibayar_sebagian' => 'Dibayar Sebagian', 'lunas' => 'Lunas'][$invoice->status] ?? $invoice->status;
@endphp
<div class="invoice-page">

    <div class="invoice-header">

        <div class="invoice-header-info">
            <h1>Detail Invoice</h1>
            <p>{{ $invoice->nomor_invoice }} — {{ $invoice->nama_klien }}</p>
        </div>

        <div class="invoice-header-actions">

            <a class="invoice-btn-kembali"
               href="{{ route('order.invoice', ['tab' => 'invoice']) }}">
                Kembali ke Invoice
            </a>

            <a class="invoice-btn-preview"
               href="{{ route('order.invoice.preview', $invoice->id) }}">
                Preview Invoice
            </a>

        </div>

    </div>

    <div class="invoice-form invoice-detail">
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>1. Referensi Order Pekerjaan</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content">
                <div class="invoice-form-grid">
                    <div class="invoice-form-group">
                        <label>Nomor Order</label>
                        <input type="text" readonly aria-label="Nomor Order" value="{{ $order->nomor_order ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Tanggal Order</label>
                        <input type="text" readonly aria-label="Tanggal Order" value="{{ $tanggal($order->tanggal_order ?? null) }}">
                    </div>
                </div>
            </div>
        </details>
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>2. Informasi Invoice</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content">
                <div class="invoice-form-grid">
                    <div class="invoice-form-group">
                        <label>Nomor Invoice</label>
                        <input type="text" readonly aria-label="Nomor Invoice" value="{{ $invoice->nomor_invoice }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Tanggal Invoice</label>
                        <input type="text" readonly aria-label="Tanggal Invoice" value="{{ $tanggal($invoice->tanggal_invoice) }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Dibuat Oleh</label>
                        <input type="text" readonly aria-label="Dibuat Oleh" value="{{ $invoice->dibuat_oleh ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Status</label>
                        <input type="text" readonly aria-label="Status" value="{{ $status }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Keterangan Invoice</label>
                        <textarea rows="3" readonly aria-label="Keterangan Invoice">{{ $invoice->keterangan ?? '-' }}</textarea>
                    </div>
                </div>
            </div>
        </details>
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>3. Identitas Klien</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content">
                <div class="invoice-form-grid">
                    <div class="invoice-form-group">
                        <label>Ditagihkan Kepada</label>
                        <input type="text" readonly aria-label="Ditagihkan Kepada" value="{{ $invoice->nama_klien ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Kontak</label>
                        <input type="text" readonly aria-label="Kontak" value="{{ $invoice->kontak_klien ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Email</label>
                        <input type="text" readonly aria-label="Email" value="{{ $invoice->email_klien ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Alamat</label>
                        <textarea rows="3" readonly aria-label="Alamat">{{ $invoice->alamat_klien ?? '-' }}</textarea>
                    </div>
                </div>
            </div>
        </details>
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>4. Data Objek</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content">
                <div class="invoice-daftar-kelompok">
                    @forelse ($daftarObjek as $objek)
                        <div class="invoice-kelompok-card">
                            <div class="invoice-kelompok-header"><div class="invoice-kelompok-nama">Objek {{ $loop->iteration }} — {{ $objek->alas_hak }} No. {{ $objek->nomor }}</div></div>
                            <div class="invoice-section-content">
                <div class="invoice-form-grid">
                    <div class="invoice-form-group">
                        <label>Alas Hak</label>
                        <input type="text" readonly aria-label="Alas Hak" value="{{ $objek->alas_hak ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Nomor Alas Hak / Sertipikat</label>
                        <input type="text" readonly aria-label="Nomor Alas Hak / Sertipikat" value="{{ $objek->nomor ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Nama Pemegang Hak</label>
                        <input type="text" readonly aria-label="Nama Pemegang Hak" value="{{ $objek->pemegang_hak ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Luas Tanah</label>
                        <input type="text" readonly aria-label="Luas Tanah" value="{{ rtrim(rtrim(number_format((float) $objek->luas_tanah, 2, ',', '.'), '0'), ',') . ' m²' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Luas Bangunan</label>
                        <input type="text" readonly aria-label="Luas Bangunan" value="{{ rtrim(rtrim(number_format((float) $objek->luas_bangunan, 2, ',', '.'), '0'), ',') . ' m²' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Nilai NJOP (Rp)</label>
                        <input type="text" readonly aria-label="Nilai NJOP (Rp)" value="{{ $rupiah($objek->njop) }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Nilai Transaksi (Rp)</label>
                        <input type="text" readonly aria-label="Nilai Transaksi (Rp)" value="{{ $rupiah($objek->nilai_transaksi) }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Provinsi</label>
                        <input type="text" readonly aria-label="Provinsi" value="{{ $objek->provinsi_nama ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Kabupaten / Kota</label>
                        <input type="text" readonly aria-label="Kabupaten / Kota" value="{{ $objek->kabupaten_nama ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Kecamatan</label>
                        <input type="text" readonly aria-label="Kecamatan" value="{{ $objek->kecamatan_nama ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Desa / Kelurahan</label>
                        <input type="text" readonly aria-label="Desa / Kelurahan" value="{{ $objek->kelurahan_nama ?? '-' }}">
                    </div>
                    <div class="invoice-form-group">
                        <label>Lokasi Objek</label>
                        <textarea rows="3" readonly aria-label="Lokasi Objek">{{ $objek->lokasi ?? '-' }}</textarea>
                    </div>
                </div>
                            </div>
                        </div>
                    @empty
                        <p class="invoice-form-note">Tidak ada data objek pada Invoice ini.</p>
                    @endforelse
                </div>
            </div>
        </details>
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>5. Rincian Tagihan</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content">
                <div class="invoice-daftar-kelompok">
                    @forelse ($kelompokTagihan as $kelompok)
                        <div class="invoice-kelompok-card">
                            @if ($kelompokTagihan->count() > 1)
                                <div class="invoice-kelompok-header"><div class="invoice-kelompok-nama">{{ $kelompok->nama_kelompok }}</div></div>
                            @endif
                            <div class="invoice-rincian-wrapper">
                                <table class="invoice-rincian-table">
                                    <thead><tr><th>No.</th><th>Uraian Biaya</th><th>Jumlah (Rp)</th></tr></thead>
                                    <tbody>
                                        @forelse ($kelompok->rincian as $rincian)
                                            <tr><td>{{ $loop->iteration }}</td><td>{{ $rincian->uraian_biaya }}</td><td>{{ number_format((float) $rincian->jumlah, 0, ',', '.') }}</td></tr>
                                        @empty
                                            <tr><td colspan="3">Tidak ada rincian.</td></tr>
                                        @endforelse
                                    </tbody>
                                    @if ($kelompokTagihan->count() > 1)
                                        <tfoot><tr><td colspan="2">Subtotal</td><td>{{ number_format((float) $kelompok->subtotal, 0, ',', '.') }}</td></tr></tfoot>
                                    @endif
                                </table>
                            </div>
                        </div>
                    @empty
                        <p class="invoice-form-note">Tidak ada rincian tagihan.</p>
                    @endforelse
                </div>
                <div class="invoice-total-tagihan"><span class="invoice-total-label">TOTAL TAGIHAN (Rp)</span><strong class="invoice-total-nominal">{{ $rupiah($invoice->total_tagihan) }}</strong></div>
            </div>
        </details>
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>6. Informasi Rekening Pembayaran</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content">
                <div class="invoice-rekening-wrapper">
                    <table class="invoice-rekening-table">
                        <thead><tr><th>No.</th><th>Nama Bank</th><th>Nomor Rekening</th><th>Atas Nama</th></tr></thead>
                        <tbody>
                            @forelse ($daftarRekening as $rekening)
                                <tr><td>{{ $loop->iteration }}</td><td>{{ $rekening->nama_bank }}</td><td>{{ $rekening->nomor_rekening }}</td><td>{{ $rekening->atas_nama }}</td></tr>
                            @empty
                                <tr><td colspan="4">Tidak ada rekening pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </details>
        <details class="invoice-form-section" open>
            <summary class="invoice-section-title"><span>7. Ringkasan Pembayaran</span><span class="invoice-section-chevron">&#9662;</span></summary>
            <div class="invoice-section-content invoice-payment-summary">
                @php
                    $totalPembayaran = (float) $invoice->total_tagihan;
                    $persenPembayaran = $totalPembayaran > 0
                        ? max(0, min(100, (float) $invoice->total_dibayar / $totalPembayaran * 100))
                        : ($invoice->status === 'lunas' ? 100 : 0);
                    $kelasStatusPembayaran = match ($invoice->status) {
                        'lunas' => 'lunas',
                        'dibayar_sebagian' => 'sebagian',
                        default => 'belum',
                    };
                @endphp
                <div class="invoice-payment-heading">KOMPONEN TAGIHAN</div>
                <dl class="invoice-payment-lines">
                    <div><dt>Subtotal Layanan (Rp)</dt><dd>{{ $rupiah($invoice->subtotal_layanan) }}</dd></div>
                    <div><dt>Subtotal PPh (Rp)</dt><dd>{{ $rupiah($invoice->subtotal_pph) }}</dd></div>
                    <div><dt>Subtotal BPHTB (Rp)</dt><dd>{{ $rupiah($invoice->subtotal_bphtb) }}</dd></div>
                </dl>
                <div class="invoice-payment-total"><span>TOTAL TAGIHAN (Rp)</span><strong>{{ $rupiah($invoice->total_tagihan) }}</strong></div>
                <div class="invoice-payment-cards">
                    <div class="invoice-payment-card invoice-payment-paid">
                        <span>Total Dibayar (Rp)</span>
                        <strong>{{ $rupiah($invoice->total_dibayar) }}</strong>
                        <small>Pembayaran diterima</small>
                    </div>
                    <div class="invoice-payment-card {{ (float) $invoice->sisa_tagihan > 0 ? 'invoice-payment-due' : 'invoice-payment-paid' }}">
                        <span>Sisa Tagihan (Rp)</span>
                        <strong>{{ $rupiah($invoice->sisa_tagihan) }}</strong>
                        <small>Tagihan belum terbayar</small>
                    </div>
                </div>
                <div class="invoice-payment-progress-panel">
                    <div class="invoice-payment-row"><strong>Status Pembayaran</strong><span class="invoice-payment-status invoice-payment-status-{{ $kelasStatusPembayaran }}">{{ $status }}</span></div>
                    <div class="invoice-payment-row"><span>Progres Pembayaran</span><strong>{{ number_format($persenPembayaran, 1, ',', '.') }}%</strong></div>
                    <progress class="invoice-payment-progress {{ $kelasStatusPembayaran === 'lunas' ? 'is-lunas' : '' }}" value="{{ $persenPembayaran }}" max="100" aria-label="Progres pembayaran"></progress>
                    <div class="invoice-payment-row invoice-payment-caption"><span>{{ $rupiah($invoice->total_dibayar) }} terbayar (Rp)</span><span>dari {{ $rupiah($invoice->total_tagihan) }} (Rp)</span></div>
                </div>
            </div>
        </details>
    </div>
</div>
@endsection
