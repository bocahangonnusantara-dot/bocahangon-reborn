<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Estimasi Biaya {{ $estimasi->nomor_estimasi }}</title>

    <style>
        {!! file_get_contents(resource_path('css/pages/order/estimasi-pdf.css')) !!}
    </style>
</head>

<body>

    @php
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

    <div class="estimasi-dokumen-ringkas">

        {{-- JUDUL DOKUMEN --}}

        <div class="estimasi-dokumen-kepala">

            <h1>ESTIMASI BIAYA</h1>

            <p>
                Nomor: {{ $estimasi->nomor_estimasi }}
            </p>

            <p>
                Tanggal:
                {{ \Carbon\Carbon::parse($estimasi->tanggal_estimasi)->locale('id')->translatedFormat('d F Y') }}
            </p>

        </div>

        {{-- IDENTITAS KLIEN --}}

        @if ($estimasi->nama_klien)

            <table class="estimasi-identitas">
                <tr>
                    <td class="identitas-label">Nama Klien</td>
                    <td class="identitas-pemisah">:</td>
                    <td class="identitas-nilai">
                        {{ $estimasi->nama_klien }}
                    </td>
                </tr>
            </table>

        @endif

        {{-- DATA OBJEK --}}

        @foreach ($objek as $item)

            @if ($objek->count() > 1)

                <h2 class="estimasi-objek-judul">
                    Objek {{ $loop->iteration }}
                </h2>

            @endif

            <table class="estimasi-identitas">

                <tr>
                    <td class="identitas-label">
                        Alas Hak / Sertipikat
                    </td>

                    <td class="identitas-pemisah">:</td>

                    <td class="identitas-nilai">
                        {{ trim(($item->alas_hak ?: '') . ' No. ' . ($item->nomor ?: '')) }}
                    </td>
                </tr>

                @if ($item->pemegang_hak)

                    <tr>
                        <td class="identitas-label">Atas Nama</td>
                        <td class="identitas-pemisah">:</td>
                        <td class="identitas-nilai">
                            {{ $item->pemegang_hak }}
                        </td>
                    </tr>

                @endif

                @if ($item->luas_tanah !== null)

                    <tr>
                        <td class="identitas-label">Luas Tanah</td>
                        <td class="identitas-pemisah">:</td>
                        <td class="identitas-nilai">
                            {{ number_format((float) $item->luas_tanah, 2, ',', '.') }} m²
                        </td>
                    </tr>

                @endif

                @if ($item->luas_bangunan !== null && (float) $item->luas_bangunan > 0)

                    <tr>
                        <td class="identitas-label">Luas Bangunan</td>
                        <td class="identitas-pemisah">:</td>
                        <td class="identitas-nilai">
                            {{ number_format((float) $item->luas_bangunan, 2, ',', '.') }} m²
                        </td>
                    </tr>

                @endif

                @if ($item->njop !== null)

                    <tr>
                        <td class="identitas-label">Nilai NJOP</td>
                        <td class="identitas-pemisah">:</td>
                        <td class="identitas-nilai">
                            Rp {{ number_format((float) $item->njop, 0, ',', '.') }}
                        </td>
                    </tr>

                @endif

                @if ($item->nilai_transaksi !== null && (float) $item->nilai_transaksi > 0)

                    <tr>
                        <td class="identitas-label">Nilai Transaksi</td>
                        <td class="identitas-pemisah">:</td>
                        <td class="identitas-nilai">
                            Rp {{ number_format((float) $item->nilai_transaksi, 0, ',', '.') }}
                        </td>
                    </tr>

                @endif

                @php
                    $lokasi = collect([
                        $item->lokasi,
                        $item->kelurahan_nama,
                        $item->kecamatan_nama,
                        $item->kabupaten_nama,
                        $item->provinsi_nama,
                    ])->filter()->implode(', ');
                @endphp

                @if ($lokasi)

                    <tr>
                        <td class="identitas-label">Lokasi</td>
                        <td class="identitas-pemisah">:</td>
                        <td class="identitas-nilai">
                            {{ $lokasi }}
                        </td>
                    </tr>

                @endif

            </table>

        @endforeach

        {{-- RINCIAN BIAYA --}}

        <h2 class="estimasi-biaya-judul">
            Biaya-Biaya:
        </h2>

        <table class="estimasi-tabel-ringkas">

            <thead>
                <tr>
                    <th class="kolom-no">No.</th>
                    <th class="kolom-uraian">URAIAN</th>
                    <th class="kolom-biaya">BIAYA</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($daftarBiaya as $baris)

                    <tr class="{{ $loop->even ? 'baris-genap' : '' }}">

                        <td class="kolom-no">
                            {{ $loop->iteration }}.
                        </td>

                        <td class="kolom-uraian">
                            {{ $baris['uraian'] }}
                        </td>

                        <td class="kolom-biaya">
                            Rp {{ number_format($baris['jumlah'], 0, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3">
                            Belum ada rincian biaya.
                        </td>
                    </tr>

                @endforelse

                <tr class="estimasi-jumlah">

                    <td colspan="2" class="jumlah-label">
                        JUMLAH
                    </td>

                    <td class="kolom-biaya">
                        Rp {{ number_format($jumlahTersimpan, 0, ',', '.') }}
                    </td>

                </tr>

            </tbody>

        </table>

        {{-- VALIDASI TOTAL --}}

        @unless ($sesuai)

            <p class="estimasi-peringatan">
                Perhatian: total rincian
                (Rp {{ number_format($jumlahBaris, 0, ',', '.') }})
                berbeda dari total tersimpan
                (Rp {{ number_format($jumlahTersimpan, 0, ',', '.') }}).
                Periksa data sebelum dokumen diberikan kepada klien.
            </p>

        @endunless

        {{-- CATATAN --}}

        <p class="estimasi-catatan-ringkas">
            Catatan: Nilai di atas merupakan estimasi biaya
            dan dapat berubah sesuai perkembangan pekerjaan.
        </p>

    </div>

</body>
</html>