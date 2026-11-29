@php
    $formatRupiah = static function ($value) {
        [$bulat, $sen] = array_pad(
            explode('.', (string) $value, 2),
            2,
            '00'
        );

        return preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $bulat)
            . ((int) $sen
                ? ',' . str_pad($sen, 2, '0', STR_PAD_RIGHT)
                : '');
    };

    $alamat = trim(implode(', ', array_filter([
        $profile->alamat_kantor,

        ($profile->kantor_rt && $profile->kantor_rw)
            ? 'RT ' . $profile->kantor_rt
                . '/RW ' . $profile->kantor_rw
            : null,

        $wilayahKantor,

        $profile->kantor_kode_pos,
    ])));

    $tanggalKwitansi = \Carbon\Carbon::parse(
        $kwitansi->tanggal_kwitansi
    )->locale('id')->translatedFormat('d F Y');

    $metodePembayaran = match ($kwitansi->metode_pembayaran) {
        'tunai' => 'Tunai',
        'transfer' => 'Transfer Bank',
        default => '-',
    };

    $statusInvoice = match ($kwitansi->status_invoice) {
        'lunas' => 'Lunas',
        'dibayar_sebagian' => 'Dibayar Sebagian',
        default => '-',
    };
@endphp

<article class="kwitansi-document">

    {{-- =========================================
         01. KOP KANTOR
    ========================================= --}}

    <header class="kwitansi-document-header">

        <div class="kwitansi-document-profesi">
            NOTARIS &amp; PPAT
        </div>

        <h1>{{ mb_strtoupper($namaNotaris) }}</h1>

        <p>{{ $alamat }}</p>

        @if ($profile->telepon_kantor || $profile->email_kantor)

            <p>
                {{ implode(' | ', array_filter([
                    $profile->telepon_kantor,
                    $profile->email_kantor
                ])) }}
            </p>

        @endif

    </header>


    {{-- =========================================
         02. JUDUL DOKUMEN
    ========================================= --}}

    <h2 class="kwitansi-document-title">
        KWITANSI
    </h2>


    {{-- =========================================
         03. IDENTITAS KWITANSI
    ========================================= --}}

    <table class="kwitansi-document-meta">

        <tbody>

            <tr>
                <th>No. Kwitansi</th>
                <td>: {{ $kwitansi->nomor_kwitansi }}</td>
            </tr>

            <tr>
                <th>Tanggal</th>
                <td>: {{ $tanggalKwitansi }}</td>
            </tr>

            <tr>
                <th>No. Invoice</th>
                <td>: {{ $kwitansi->nomor_invoice }}</td>
            </tr>

            <tr>
                <th>Nama Klien</th>
                <td>: {{ $kwitansi->nama_klien }}</td>
            </tr>

            <tr>
                <th>Telah Diterima Dari</th>
                <td>: {{ $kwitansi->diterima_dari }}</td>
            </tr>

            <tr>
                <th>Metode Pembayaran</th>
                <td>: {{ $metodePembayaran }}</td>
            </tr>

        </tbody>

    </table>


    {{-- =========================================
         04. NOMINAL PEMBAYARAN
    ========================================= --}}

    <section class="kwitansi-document-payment">

        <div class="kwitansi-document-payment-label">
            JUMLAH PEMBAYARAN (Rp)
        </div>

        <div class="kwitansi-document-payment-amount">

            {{ $formatRupiah($kwitansi->jumlah_pembayaran) }}

        </div>

    </section>

    <p class="kwitansi-document-terbilang">

        <strong>Terbilang:</strong>

        {{ $terbilangPembayaran }}

    </p>


    {{-- =========================================
         05. URAIAN PEMBAYARAN
    ========================================= --}}

    <section class="kwitansi-document-description">

        <table class="kwitansi-document-meta">

            <tbody>

                <tr>

    <th>Untuk Pembayaran</th>

    <td>: Pembayaran biaya pekerjaan berdasarkan Invoice Nomor {{ $kwitansi->nomor_invoice }}.</td>

</tr>

                <tr>

    <th>Keterangan</th>

    <td>: {{ $kwitansi->keterangan ?: '-' }}</td>

</tr>

            </tbody>

        </table>

    </section>


    {{-- =========================================
         06. RINCIAN PEMBAYARAN
    ========================================= --}}

    <section class="kwitansi-document-summary">

        <h3>RINCIAN PEMBAYARAN</h3>

        <table class="kwitansi-document-summary-table">

            <thead>

                <tr>
                    <th>Uraian</th>
                    <th>Jumlah (Rp)</th>
                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>Tagihan Sebelum Pembayaran</td>

                    <td class="kwitansi-document-amount">

                        {{ $formatRupiah(
                            $kwitansi->tagihan_sebelum_pembayaran
                        ) }}

                    </td>

                </tr>

                <tr>

                    <td>Total Dibayar</td>

                    <td class="kwitansi-document-amount">

                        {{ $formatRupiah(
                            $kwitansi->jumlah_pembayaran
                        ) }}

                    </td>

                </tr>

                <tr class="kwitansi-document-total">

                    <th>Sisa Tagihan</th>

                    <td class="kwitansi-document-amount">

                        {{ $formatRupiah(
                            $kwitansi->sisa_tagihan_saat_kwitansi
                        ) }}

                    </td>

                </tr>

            </tbody>

        </table>

        <p class="kwitansi-document-status">

            <strong>Status Invoice:</strong>

            {{ $statusInvoice }}

        </p>

    </section>


    {{-- =========================================
         07. TANDA TANGAN
    ========================================= --}}

    <section class="kwitansi-document-signature">

        <p>
            {{ $wilayahKantor ? $wilayahKantor . ', ' : '' }}
            {{ $tanggalKwitansi }}
        </p>

        <p>Penerima Pembayaran</p>

        <div class="kwitansi-document-signature-space"></div>

        <strong>{{ $namaNotaris }}</strong>

    </section>


    {{-- =========================================
         08. PENUTUP
    ========================================= --}}

    <footer class="kwitansi-document-footer">

        Terima kasih atas kepercayaan Anda.

    </footer>

</article>