@extends('layouts.app')

@section('page-title', 'Detail Estimasi Biaya')

@section('content')
<div class="estimasi-page estimasi-detail-page estimasi-detail-modern">

    {{-- HEADER --}}
    <div class="layanan-header estimasi-header estimasi-detail-hero">
        <div class="estimasi-header-info">
            <span class="estimasi-detail-eyebrow">DETAIL ESTIMASI BIAYA</span>
            <h1>{{ $estimasi->nomor_estimasi }}</h1>
            <p>{{ \Carbon\Carbon::parse($estimasi->tanggal_estimasi)->translatedFormat('d F Y') }}</p>
        </div>
        <div class="estimasi-detail-hero-actions">
            <span class="estimasi-detail-status estimasi-detail-status--{{ $estimasi->status }}">
                @switch($estimasi->status)
                    @case('menunggu_konfirmasi') Menunggu Konfirmasi @break
                    @case('disetujui') Disetujui @break
                    @case('tidak_dilanjutkan') Tidak Dilanjutkan @break
                    @default {{ ucwords(str_replace('_', ' ', $estimasi->status)) }}
                @endswitch
            </span>
            <a href="{{ route('order.estimasi-biaya') }}" class="estimasi-btn-kembali">Kembali ke Daftar</a>
            <a
    href="{{ route('order.estimasi-biaya.preview', $estimasi->id) }}"
    class="estimasi-btn-preview"
    target="_blank"
    rel="noopener"
>
    🖨 Preview & Cetak
</a>
        </div>
    </div>

    {{-- INFORMASI UTAMA: DUA KARTU BERDAMPINGAN --}}
    <div class="estimasi-detail-grid">
        <section class="estimasi-table-wrapper estimasi-detail-info-card">
            <h3>Informasi Estimasi</h3>
            <dl class="estimasi-detail-fields">
                <div><dt>Nomor Estimasi</dt><dd>{{ $estimasi->nomor_estimasi }}</dd></div>
                <div><dt>Tanggal</dt><dd>{{ \Carbon\Carbon::parse($estimasi->tanggal_estimasi)->format('d-m-Y') }}</dd></div>
                <div><dt>Dibuat Oleh</dt><dd>{{ $estimasi->dibuat_oleh ?: '-' }}</dd></div>
                <div><dt>Status</dt><dd>{{ ucwords(str_replace('_', ' ', $estimasi->status)) }}</dd></div>
            </dl>
        </section>
        <section class="estimasi-table-wrapper estimasi-detail-info-card">
            <h3>Identitas Klien</h3>
            <dl class="estimasi-detail-fields">
                <div><dt>Nama Klien</dt><dd>{{ $estimasi->nama_klien ?: '-' }}</dd></div>
                <div><dt>Jenis Klien</dt><dd>{{ ucwords(str_replace('_', ' ', $estimasi->jenis_klien)) }}</dd></div>
                <div><dt>Kontak</dt><dd>{{ $estimasi->kontak_klien ?: '-' }}</dd></div>
                <div><dt>Email</dt><dd>{{ $estimasi->email_klien ?: '-' }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $estimasi->alamat_klien ?: '-' }}</dd></div>
            </dl>
        </section>
    </div>

    {{-- DAFTAR LAYANAN --}}
    <div class="estimasi-table-wrapper estimasi-detail-layanan">
        <h3>Layanan Terpilih</h3>

        <table class="estimasi-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Layanan</th>
                    <th>Uraian Layanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->layanan_utama ?: '-' }}</td>
                        <td>{{ $item->uraian_layanan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">
                            Tidak ada layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- DATA OBJEK --}}
    <div class="estimasi-table-wrapper estimasi-detail-objek">
        <h3>Data Objek</h3>

        <table class="estimasi-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Alas Hak</th>
                    <th>Nomor</th>
                    <th>Pemegang Hak</th>
                    <th>Luas Tanah</th>
                    <th>Luas Bangunan</th>
                    <th>NJOP</th>
                    <th>Nilai Transaksi</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($objek as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->alas_hak }}</td>
                        <td>{{ $item->nomor }}</td>
                        <td>{{ $item->pemegang_hak ?: '-' }}</td>
                        <td>{{ number_format($item->luas_tanah, 2, ',', '.') }} m²</td>
                        <td>{{ number_format($item->luas_bangunan, 2, ',', '.') }} m²</td>
                        <td>Rp {{ number_format($item->njop, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->nilai_transaksi, 0, ',', '.') }}</td>
                        <td>
                            {{ $item->lokasi ?: '-' }}
                            @if ($item->kelurahan_nama)
                                , {{ $item->kelurahan_nama }}
                            @endif
                            @if ($item->kecamatan_nama)
                                , {{ $item->kecamatan_nama }}
                            @endif
                            @if ($item->kabupaten_nama)
                                , {{ $item->kabupaten_nama }}
                            @endif
                            @if ($item->provinsi_nama)
                                , {{ $item->provinsi_nama }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Tidak ada data objek.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- RINCIAN BIAYA --}}
    <div class="estimasi-table-wrapper estimasi-detail-rincian">
        <h3>Rincian Biaya Layanan</h3>

        <table class="estimasi-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Uraian Pekerjaan</th>
                    <th>Dasar Perhitungan</th>
                    <th>Rumus</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rincian as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->uraian_layanan }}</td>
                        <td>{{ $item->dasar_perhitungan }}</td>
                        <td>{{ $item->rumus ?: '-' }}</td>
                        <td>
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada rincian biaya.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- KOMPONEN PAJAK --}}
    <div class="estimasi-table-wrapper estimasi-detail-pajak">
        <h3>Komponen Pajak</h3>

        <table class="estimasi-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Pajak</th>
                    <th>Dasar Pengenaan</th>
                    <th>Tarif</th>
                    <th>NPOPTKP</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pajak as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ strtoupper($item->jenis_pajak) }}</td>
                        <td>
                            Rp {{ number_format($item->dasar_pengenaan, 0, ',', '.') }}
                        </td>
                        
<td>
    {{ rtrim(rtrim(number_format((float) $item->tarif, 4, ',', '.'), '0'), ',') }} %
</td>

                        <td>
                            Rp {{ number_format($item->npoptkp, 0, ',', '.') }}
                        </td>
                        <td>
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Tidak ada komponen pajak.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    
    {{-- RINGKASAN ESTIMASI BIAYA --}}
    <section class="estimasi-table-wrapper estimasi-ringkasan-card">
        <h3>Ringkasan Estimasi Biaya</h3>
        <div class="estimasi-ringkasan-content">
            <div class="estimasi-ringkasan-row"><span>Subtotal Layanan</span><strong>Rp {{ number_format($estimasi->subtotal_layanan, 0, ',', '.') }}</strong></div>
            <div class="estimasi-ringkasan-row"><span>Subtotal PPh</span><strong>Rp {{ number_format($estimasi->subtotal_pph, 0, ',', '.') }}</strong></div>
            <div class="estimasi-ringkasan-row"><span>Subtotal BPHTB</span><strong>Rp {{ number_format($estimasi->subtotal_bphtb, 0, ',', '.') }}</strong></div>
            <div class="estimasi-ringkasan-total">
                <span>TOTAL ESTIMASI BIAYA</span>
                <strong>Rp {{ number_format($estimasi->total_estimasi, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    {{-- KEPUTUSAN KLIEN --}}
    <section class="estimasi-table-wrapper estimasi-keputusan estimasi-detail-keputusan">
        <h3>Keputusan Klien</h3>
        <p class="estimasi-keputusan-deskripsi">Tentukan status estimasi biaya berdasarkan keputusan yang diberikan oleh klien.</p>
        <div class="estimasi-keputusan-info">
            <span>Status Saat Ini:</span>
            <strong>
                @switch($estimasi->status)
                    @case('menunggu_konfirmasi') Menunggu Konfirmasi @break
                    @case('disetujui') Disetujui @break
                    @case('tidak_dilanjutkan') Tidak Dilanjutkan @break
                    @default {{ ucwords(str_replace('_', ' ', $estimasi->status)) }}
                @endswitch
            </strong>
        </div>
        @if ($estimasi->status === 'menunggu_konfirmasi')
            <div class="estimasi-keputusan-aksi" data-status-url="{{ route('order.estimasi-biaya.update-status', $estimasi->id) }}">
                <button type="button" class="estimasi-btn-setujui" data-status="disetujui">Setujui Estimasi</button>
                <button type="button" class="estimasi-btn-tolak" data-status="tidak_dilanjutkan">Tidak Dilanjutkan</button>
            </div>
        @elseif ($estimasi->status === 'disetujui')

    <div class="estimasi-keputusan-info">
        <strong>
            Estimasi biaya telah disetujui oleh klien.
        </strong>
    </div>

    {{-- TOMBOL TINDAK LANJUT / LIHAT ORDER --}}
<div class="estimasi-tindak-lanjut-aksi">

    @if ($estimasi->order_id)

        @if ($estimasi->order_deleted_at)

            <button
                type="button"
                class="estimasi-btn-tindak-lanjut"
                disabled
            >
                Order Diarsipkan
            </button>

        @else

            <a
                href="{{ route('order.buat-order.show', $estimasi->order_id) }}"
                class="estimasi-btn-tindak-lanjut"
                title="{{ $estimasi->nomor_order }}"
            >
                Lihat Order →
            </a>

        @endif

    @else

        <a
            href="{{ route('order.buat-order.create', [
                'estimasi_id' => $estimasi->id
            ]) }}"
            class="estimasi-btn-tindak-lanjut"
            id="estimasiTindakLanjut"
        >
            Tindak Lanjut →
        </a>

    @endif

</div>
        @elseif ($estimasi->status === 'tidak_dilanjutkan')
            <div class="estimasi-keputusan-info"><strong>Estimasi biaya tidak dilanjutkan oleh klien.</strong></div>
        @endif
    </section>
</div>
@endsection
