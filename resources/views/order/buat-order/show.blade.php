@extends('layouts.app')

@section('page-title', 'Detail Order Pekerjaan')

@section('content')

<div class="estimasi-page estimasi-detail-page estimasi-detail-modern buat-order-detail-page">

    {{-- =========================================
         HEADER DETAIL ORDER
    ========================================= --}}

    <div class="layanan-header estimasi-header estimasi-detail-hero">

        <div class="estimasi-header-info">

            <span class="estimasi-detail-eyebrow">
                DETAIL ORDER PEKERJAAN
            </span>

            <h1>{{ $order->nomor_order }}</h1>

            <p>
                {{ \Carbon\Carbon::parse(
                    $order->tanggal_order
                )->translatedFormat('d F Y') }}
            </p>

        </div>

        <div class="estimasi-detail-hero-actions">

            <span class="estimasi-detail-status estimasi-detail-status--{{ $order->status }}">

                @switch($order->status)

                    @case('baru')
                        Baru
                        @break

                    @case('dalam_proses')
                        Dalam Proses
                        @break

                    @case('selesai')
                        Selesai
                        @break

                    @default
                        {{ ucwords(str_replace('_', ' ', $order->status)) }}

                @endswitch

            </span>

            <a href="{{ route('order.buat-order') }}"
               class="estimasi-btn-kembali">

                Kembali ke Daftar

            </a>

        </div>

    </div>


    {{-- =========================================
         1. INFORMASI ORDER
         2. IDENTITAS KLIEN
    ========================================= --}}

    <div class="estimasi-detail-grid">

        <section class="estimasi-table-wrapper estimasi-detail-info-card">

            <h3>Informasi Order</h3>

            <dl class="estimasi-detail-fields">

                <div>
                    <dt>Nomor Order</dt>
                    <dd>{{ $order->nomor_order }}</dd>
                </div>

                <div>
                    <dt>Tanggal Order</dt>
                    <dd>
                        {{ \Carbon\Carbon::parse(
                            $order->tanggal_order
                        )->format('d-m-Y') }}
                    </dd>
                </div>

                <div>
                    <dt>Dibuat Oleh</dt>
                    <dd>{{ $order->dibuat_oleh ?: '-' }}</dd>
                </div>

                <div>
                    <dt>Sumber Order</dt>
                    <dd>
                        {{ $order->estimasi_biaya_id
                            ? 'Estimasi Biaya'
                            : 'Order Langsung' }}
                    </dd>
                </div>

                @if ($estimasiAsal)

                    <div>
                        <dt>Nomor Estimasi Asal</dt>
                        <dd>{{ $estimasiAsal->nomor_estimasi }}</dd>
                    </div>

                @endif

                <div>
                    <dt>Status</dt>
                    <dd>
                        {{ ucwords(str_replace('_', ' ', $order->status)) }}
                    </dd>
                </div>

            </dl>

        </section>


        {{-- IDENTITAS KLIEN --}}

        <section class="estimasi-table-wrapper estimasi-detail-info-card">

            <h3>Identitas Klien</h3>

            <dl class="estimasi-detail-fields">

                <div>
                    <dt>Sumber Klien</dt>
                    <dd>
                        {{ $order->sumber_klien === 'terdaftar'
                            ? 'Klien Terdaftar'
                            : 'Manual' }}
                    </dd>
                </div>

                <div>
                    <dt>Nama Klien</dt>
                    <dd>{{ $order->nama_klien ?: '-' }}</dd>
                </div>

                <div>
                    <dt>Jenis Klien</dt>
                    <dd>
                        {{ ucwords(str_replace('_', ' ', $order->jenis_klien)) }}
                    </dd>
                </div>

                <div>
                    <dt>Kontak</dt>
                    <dd>{{ $order->kontak_klien ?: '-' }}</dd>
                </div>

                <div>
                    <dt>Email</dt>
                    <dd>{{ $order->email_klien ?: '-' }}</dd>
                </div>

                <div>
                    <dt>Alamat</dt>
                    <dd>{{ $order->alamat_klien ?: '-' }}</dd>
                </div>

            </dl>

        </section>

    </div>


    {{-- =========================================
         3. DAFTAR LAYANAN
    ========================================= --}}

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

                @forelse ($daftarLayanan as $item)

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


    {{-- =========================================
         4. DATA OBJEK
    ========================================= --}}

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
                    <th style="text-align: right;">NJOP (Rp)</th>
                    <th style="text-align: right;">Nilai Transaksi (Rp)</th>
                    <th>Lokasi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($daftarObjek as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->alas_hak }}</td>

                        <td>{{ $item->nomor }}</td>

                        <td>{{ $item->pemegang_hak ?: '-' }}</td>

                        <td>
                            {{ number_format(
                                $item->luas_tanah, 2, ',', '.'
                            ) }} m&sup2;
                        </td>

                        <td>
                            {{ number_format(
                                $item->luas_bangunan, 2, ',', '.'
                            ) }} m&sup2;
                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            {{ number_format(
                                $item->njop, 0, ',', '.'
                            ) }}
                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            {{ number_format(
                                $item->nilai_transaksi, 0, ',', '.'
                            ) }}
                        </td>

                        <td>

                            {{ implode(', ', array_filter([
                                $item->lokasi,
                                $item->kelurahan_nama,
                                $item->kecamatan_nama,
                                $item->kabupaten_nama,
                                $item->provinsi_nama,
                            ])) ?: '-' }}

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


    {{-- =========================================
         5A. RINCIAN BIAYA LAYANAN
    ========================================= --}}

    <div class="estimasi-table-wrapper estimasi-detail-rincian">

        <h3>Rincian Biaya Layanan</h3>

        <table class="estimasi-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Uraian Pekerjaan</th>
                    <th>Dasar Perhitungan</th>
                    <th>Rumus</th>
                    <th style="text-align: right;">Jumlah (Rp)</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($daftarRincian as $item)

                    @php
                        $objekRincian = $objekMap->get(
                            $item->objek_uuid
                        );
                    @endphp

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            {{ $item->uraian_layanan }}

                            @if ($objekRincian)

                                <small class="buat-order-detail-referensi">

                                    {{ $objekRincian->alas_hak }}
                                    No. {{ $objekRincian->nomor }}

                                </small>

                            @endif

                        </td>

                        <td>

                            @switch($item->dasar_perhitungan)

                                @case('nominal')
                                    Nominal
                                    @break

                                @case('njop')
                                    NJOP
                                    @break

                                @case('transaksi')
                                    Nilai Transaksi
                                    @break

                                @case('luas')
                                    Luas Tanah
                                    @break

                                @default
                                    {{ $item->dasar_perhitungan }}

                            @endswitch

                        </td>

                        <td>{{ preg_replace('/\bRp\.?\s*(?=\d)/iu', '', $item->rumus ?: '-') }}</td>

                        <td style="text-align: right; white-space: nowrap;">
                            {{ number_format(
                                $item->jumlah, 0, ',', '.'
                            ) }}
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


    {{-- =========================================
         5B. KOMPONEN PAJAK
    ========================================= --}}

    <div class="estimasi-table-wrapper estimasi-detail-pajak">

        <h3>Komponen Pajak</h3>

        <table class="estimasi-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Pajak</th>
                    <th>Objek</th>
                    <th style="text-align: right;">Dasar Pengenaan (Rp)</th>
                    <th>Tarif</th>
                    <th style="text-align: right;">NPOPTKP (Rp)</th>
                    <th style="text-align: right;">Jumlah (Rp)</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($daftarPajak as $item)

                    @php
                        $objekPajak = $objekMap->get(
                            $item->objek_uuid
                        );
                    @endphp

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            {{ $item->jenis_pajak === 'pph'
                                ? 'PPh'
                                : strtoupper($item->jenis_pajak) }}

                            @if ($item->jenis_layanan_pajak)

                                <small class="buat-order-detail-referensi">

                                    {{ strtoupper(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $item->jenis_layanan_pajak
                                        )
                                    ) }}

                                </small>

                            @endif

                        </td>

                        <td>

                            @if ($objekPajak)

                                {{ $objekPajak->alas_hak }}
                                No. {{ $objekPajak->nomor }}

                            @else

                                -

                            @endif

                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            {{ number_format(
                                $item->dasar_pengenaan, 0, ',', '.'
                            ) }}
                        </td>

                        <td>
                            {{ rtrim(rtrim(number_format(
                                (float) $item->tarif,
                                4, ',', '.'
                            ), '0'), ',') }} %
                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            {{ number_format(
                                $item->npoptkp, 0, ',', '.'
                            ) }}
                        </td>

                        <td style="text-align: right; white-space: nowrap;">
                            {{ number_format(
                                $item->jumlah, 0, ',', '.'
                            ) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Tidak ada komponen pajak.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- =========================================
         6. RINGKASAN BIAYA ORDER
    ========================================= --}}

    <section class="estimasi-table-wrapper estimasi-ringkasan-card">

        <h3>Ringkasan Biaya Order</h3>

        @php
            $barisRingkasan = collect();
            foreach ($daftarRincian as $rincian) {
                $barisRingkasan->push([
                    'objek' => (string) $rincian->objek_uuid,
                    'uraian' => $rincian->uraian_layanan,
                    'jenis' => 'Layanan',
                    'jumlah' => $rincian->jumlah,
                ]);
            }
            foreach ($daftarPajak as $pajak) {
                $barisRingkasan->push([
                    'objek' => (string) $pajak->objek_uuid,
                    'uraian' => $pajak->jenis_pajak === 'pph' ? 'PPh' : strtoupper($pajak->jenis_pajak),
                    'jenis' => strtoupper($pajak->jenis_pajak),
                    'jumlah' => $pajak->jumlah,
                ]);
            }
            $kelompokRingkasan = collect();
            if (count($daftarObjek) > 1) {
                $indeksObjek = 0;
                foreach ($daftarObjek as $objek) {
                    $hurufObjek = '';
                    for ($n = ++$indeksObjek; $n > 0; $n = intdiv($n - 1, 26)) {
                        $hurufObjek = chr(65 + ($n - 1) % 26) . $hurufObjek;
                    }
                    $kelompokRingkasan->push([
                        'judul' => $hurufObjek . '. ' . $objek->alas_hak . ' No. ' . $objek->nomor,
                        'subtotal' => 'Subtotal Objek ' . $hurufObjek,
                        'rincian' => $barisRingkasan->filter(fn ($r) => $r['objek'] === (string) $objek->objek_uuid),
                    ]);
                }
                $kelompokRingkasan->push([
                    'judul' => 'Pekerjaan Umum',
                    'subtotal' => 'Subtotal Pekerjaan Umum',
                    'rincian' => $barisRingkasan->filter(fn ($r) => $r['objek'] === ''),
                ]);
                $kelompokRingkasan->push([
                    'judul' => 'Objek Tidak Ditemukan - Periksa Rincian',
                    'subtotal' => 'Subtotal Rincian Belum Terhubung',
                    'rincian' => $barisRingkasan->filter(fn ($r) => $r['objek'] !== '' && !$objekMap->has($r['objek'])),
                ]);
            }
            $nomorRingkasan = 1;
        @endphp

        @if (count($daftarObjek) > 1 && $barisRingkasan->isNotEmpty())
            <table class="estimasi-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Uraian Pekerjaan</th>
                        <th>Jenis</th>
                        <th style="text-align: right;">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kelompokRingkasan as $kelompok)
                        @if ($kelompok['rincian']->isNotEmpty())
                            <tr style="background-color: #e9eef5;">
                                <td colspan="4" style="text-align: left; font-weight: bold;">{{ $kelompok['judul'] }}</td>
                            </tr>
                            @foreach ($kelompok['rincian'] as $rincian)
                                <tr>
                                    <td>{{ $nomorRingkasan++ }}</td>
                                    <td>{{ $rincian['uraian'] }}</td>
                                    <td>{{ $rincian['jenis'] }}</td>
                                    <td style="text-align: right; white-space: nowrap;">{{ number_format($rincian['jumlah'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr style="background-color: #e9eef5;">
                                <td colspan="3" style="text-align: left; font-weight: bold;">{{ $kelompok['subtotal'] }}</td>
                                <td style="text-align: right; font-weight: bold; white-space: nowrap;">{{ number_format($kelompok['rincian']->sum('jumlah'), 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="estimasi-ringkasan-content">

            <div class="estimasi-ringkasan-row">

                <span>Subtotal Layanan (Rp)</span>

                <strong>
                    {{ number_format(
                        $order->subtotal_layanan, 0, ',', '.'
                    ) }}
                </strong>

            </div>

            <div class="estimasi-ringkasan-row">

                <span>Subtotal PPh (Rp)</span>

                <strong>
                    {{ number_format(
                        $order->subtotal_pph, 0, ',', '.'
                    ) }}
                </strong>

            </div>

            <div class="estimasi-ringkasan-row">

                <span>Subtotal BPHTB (Rp)</span>

                <strong>
                    {{ number_format(
                        $order->subtotal_bphtb, 0, ',', '.'
                    ) }}
                </strong>

            </div>

            <div class="estimasi-ringkasan-total">

                <span>TOTAL BIAYA ORDER (Rp)</span>

                <strong>
                    {{ number_format(
                        $order->total_biaya, 0, ',', '.'
                    ) }}
                </strong>

            </div>

        </div>

    </section>


    {{-- =========================================
         7. CATATAN ORDER
    ========================================= --}}

    <section class="estimasi-table-wrapper estimasi-detail-info-card buat-order-detail-catatan">

        <h3>Catatan Order</h3>

        <div class="buat-order-detail-catatan-content">

            {{ $order->catatan ?: 'Tidak ada catatan tambahan.' }}

        </div>

    </section>

</div>

@endsection
