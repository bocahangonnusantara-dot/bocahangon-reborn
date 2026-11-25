<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Estimasi {{ $estimasi->nomor_estimasi }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="estimasi-preview-sederhana">
    @php
        // Daftar biaya diambil dari rincian dan pajak yang sudah tersimpan.
        $daftarBiaya = collect();
        foreach ($rincian as $item) {
            $daftarBiaya->push([
                'uraian' => $item->uraian_layanan ?: 'Biaya layanan',
                'jumlah' => (float) $item->jumlah,
            ]);
        }
        foreach ($pajak as $item) {
            $jenis = strtoupper((string) $item->jenis_pajak);
            $namaPajak = match ($jenis) {
                'PPH' => 'PPh (Pajak Penghasilan)',
                'BPHTB' => 'BPHTB (Bea Perolehan Hak atas Tanah dan Bangunan)',
                default => $jenis,
            };
            $daftarBiaya->push([
                'uraian' => $namaPajak,
                'jumlah' => (float) $item->jumlah,
            ]);
        }
        $jumlahBaris = $daftarBiaya->sum('jumlah');
        $jumlahTersimpan = (float) $estimasi->total_estimasi;
        $sesuai = abs($jumlahBaris - $jumlahTersimpan) < 0.5;
    @endphp

    {{-- =========================================
     TOOLBAR PREVIEW ESTIMASI BIAYA
========================================= --}}

<div class="preview-toolbar">

    <a
        href="{{ route('order.estimasi-biaya.show', $estimasi->id) }}"
        class="preview-btn-kembali"
    >
        ← Kembali ke Detail
    </a>

    <div class="preview-toolbar-actions">

        <span class="preview-label">
            Pratinjau Estimasi Biaya • A4
        </span>

        {{-- TOMBOL CETAK --}}
        <button
            type="button"
            class="preview-btn-cetak"
            onclick="window.print()"
        >
            🖨 Cetak
        </button>

        {{-- TOMBOL UNDUH PDF --}}
        <a
            href="{{ route('order.estimasi-biaya.pdf', $estimasi->id) }}"
            class="preview-btn-pdf"
        >
            ↓ Unduh PDF
        </a>

        </div>

</div>

<main class="preview-sheet estimasi-dokumen-ringkas">

        <header class="estimasi-dokumen-kepala">
            <h1>ESTIMASI BIAYA</h1>
            <p>Nomor: {{ $estimasi->nomor_estimasi }}</p>
            <p>Tanggal: {{ \Carbon\Carbon::parse($estimasi->tanggal_estimasi)->translatedFormat('d F Y') }}</p>
        </header>

        @if ($estimasi->nama_klien)
            <div class="estimasi-identitas">
                <div><span>Nama Klien</span><span>: {{ $estimasi->nama_klien }}</span></div>
            </div>
        @endif

        @foreach ($objek as $item)
            @if ($objek->count() > 1)
                <h2 class="estimasi-objek-judul">Objek {{ $loop->iteration }}</h2>
            @endif
            <div class="estimasi-identitas">
                <div><span>Alas Hak / Sertipikat</span><span>: {{ trim(($item->alas_hak ?: '') . ' No. ' . ($item->nomor ?: '')) }}</span></div>
                @if ($item->pemegang_hak)
                    <div><span>Atas Nama</span><span>: {{ $item->pemegang_hak }}</span></div>
                @endif
                @if ($item->luas_tanah !== null)
                    <div><span>Luas Tanah</span><span>: {{ number_format((float) $item->luas_tanah, 2, ',', '.') }} m²</span></div>
                @endif
                @if ($item->luas_bangunan !== null && (float) $item->luas_bangunan > 0)
                    <div><span>Luas Bangunan</span><span>: {{ number_format((float) $item->luas_bangunan, 2, ',', '.') }} m²</span></div>
                @endif
                @if ($item->njop !== null)
                    <div><span>Nilai NJOP</span><span>: Rp {{ number_format((float) $item->njop, 0, ',', '.') }}</span></div>
                @endif
                @if ($item->nilai_transaksi !== null && (float) $item->nilai_transaksi > 0)
                    <div><span>Nilai Transaksi</span><span>: Rp {{ number_format((float) $item->nilai_transaksi, 0, ',', '.') }}</span></div>
                @endif
                @php
                    $lokasi = collect([$item->lokasi, $item->kelurahan_nama, $item->kecamatan_nama, $item->kabupaten_nama, $item->provinsi_nama])->filter()->implode(', ');
                @endphp
                @if ($lokasi)
                    <div><span>Lokasi</span><span>: {{ $lokasi }}</span></div>
                @endif
            </div>
        @endforeach

        <h2 class="estimasi-biaya-judul">Biaya-Biaya:</h2>
        <table class="estimasi-tabel-ringkas">
            <thead>
                <tr><th>No.</th><th>URAIAN</th><th>BIAYA</th></tr>
            </thead>
            <tbody>
                @forelse ($daftarBiaya as $baris)
                    <tr>
                        <td>{{ $loop->iteration }}.</td>
                        <td>{{ $baris['uraian'] }}</td>
                        <td>Rp {{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada rincian biaya.</td></tr>
                @endforelse
                <tr class="estimasi-jumlah">
                    <td colspan="2">JUMLAH</td>
                    <td>Rp {{ number_format($jumlahTersimpan, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        @unless ($sesuai)
            <p class="estimasi-peringatan">
                Perhatian: total rincian (Rp {{ number_format($jumlahBaris, 0, ',', '.') }})
                berbeda dari total tersimpan (Rp {{ number_format($jumlahTersimpan, 0, ',', '.') }}).
                Periksa data sebelum dokumen diberikan kepada klien.
            </p>
        @endunless

        <p class="estimasi-catatan-ringkas">Catatan: Nilai di atas merupakan estimasi biaya dan dapat berubah sesuai perkembangan pekerjaan.</p>
    </main>
</body>
</html>
