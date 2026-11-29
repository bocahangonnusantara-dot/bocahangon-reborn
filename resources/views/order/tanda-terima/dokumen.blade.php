
{{-- =========================================
     01. PERSIAPAN FORMAT DATA
========================================= --}}

@php
    $alamatKantor = trim(implode(', ', array_filter([
        $profile->alamat_kantor,

        ($profile->kantor_rt && $profile->kantor_rw)
            ? 'RT ' . $profile->kantor_rt
                . '/RW ' . $profile->kantor_rw
            : null,

        $wilayahKantor,

        $profile->kantor_kode_pos,
    ])));

    $formatTeks = static function ($nilai) {
        return filled($nilai) ? $nilai : '-';
    };

    $formatJenisDokumen = static function ($jenis) {
        return match ($jenis) {
            'asli' => 'Asli',
            'fotokopi' => 'Fotokopi',
            default => filled($jenis)
                ? ucfirst($jenis)
                : '-',
        };
    };
@endphp


<article class="tt-document">

    {{-- =========================================
         02. KOP KANTOR NOTARIS & PPAT
    ========================================= --}}

    <header class="tt-document-header">

        <div class="tt-document-profesi">
            NOTARIS &amp; PPAT
        </div>

        <h1>
            {{ mb_strtoupper($namaNotaris) }}
        </h1>

        <p>{{ $alamatKantor }}</p>

        @if ($profile->telepon_kantor || $profile->email_kantor)

            <p>
                {{ implode(' | ', array_filter([
                    $profile->telepon_kantor,
                    $profile->email_kantor,
                ])) }}
            </p>

        @endif

    </header>


    {{-- =========================================
         03. JUDUL DAN NOMOR TANDA TERIMA
    ========================================= --}}

    <section class="tt-document-heading">

        <h2 class="tt-document-title">
            TANDA TERIMA DOKUMEN
        </h2>

        <p class="tt-document-number">
            Nomor: {{ $tandaTerima->nomor_tanda_terima }}
        </p>

    </section>


    {{-- =========================================
         04. IDENTITAS PENERIMAAN
    ========================================= --}}

    <table class="tt-document-meta">

        <tbody>

            <tr>
                <th>Tanggal</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $tanggalTandaTerima }}</td>
            </tr>

            <tr>
                <th>Nomor Order</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $formatTeks($nomorOrder) }}</td>
            </tr>

            <tr>
                <th>Nama Klien</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $tandaTerima->nama_klien }}</td>
            </tr>

            <tr>
                <th>Alamat</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $formatTeks($tandaTerima->alamat_klien) }}</td>
            </tr>

            <tr>
                <th>Kontak</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $formatTeks($tandaTerima->kontak_klien) }}</td>
            </tr>

            <tr>
                <th>Diserahkan oleh</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $tandaTerima->diserahkan_oleh }}</td>
            </tr>

            <tr>
                <th>Diterima oleh</th>
                <td class="tt-document-separator">:</td>
                <td>{{ $tandaTerima->diterima_oleh }}</td>
            </tr>

        </tbody>

    </table>


    {{-- =========================================
         05. PERNYATAAN PENERIMAAN
    ========================================= --}}

    <p class="tt-document-introduction">

        Dengan ini menyatakan telah menerima dokumen
        dengan rincian sebagai berikut:

    </p>


    {{-- =========================================
         06. TABEL RINCIAN DOKUMEN
    ========================================= --}}

    <section class="tt-document-items">

        <h3 class="tt-document-section-title">
            RINCIAN DOKUMEN YANG DITERIMA
        </h3>

        <table class="tt-document-items-table">

            <colgroup>
                <col class="tt-document-col-no">
                <col class="tt-document-col-nama">
                <col class="tt-document-col-atas-nama">
                <col class="tt-document-col-jenis">
                <col class="tt-document-col-jumlah">
                <col class="tt-document-col-keterangan">
            </colgroup>

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Nama / Nomor Dokumen</th>
                    <th>Atas Nama</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($daftarDokumen as $dokumen)

                    <tr>

                        <td class="tt-document-cell-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="tt-document-nama-dokumen">
                                {{ $dokumen->nama_dokumen }}
                            </div>

                            @if (filled($dokumen->nomor_dokumen))

                                <div class="tt-document-nomor-dokumen">
                                    No. {{ $dokumen->nomor_dokumen }}
                                </div>

                            @endif

                        </td>

                        <td>
                            {{ $formatTeks($dokumen->atas_nama) }}
                        </td>

                        <td class="tt-document-cell-center">
                            {{ $formatJenisDokumen(
                                $dokumen->jenis_dokumen
                            ) }}
                        </td>

                        <td class="tt-document-cell-center">

                            {{ number_format(
                                $dokumen->jumlah,
                                0,
                                ',',
                                '.'
                            ) }}

                            {{ $dokumen->satuan }}

                        </td>

                        <td class="tt-document-cell-keterangan">
                            {{ $formatTeks($dokumen->keterangan) }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="tt-document-cell-empty">

                            Tidak terdapat rincian dokumen.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>


        {{-- =========================================
             07. RINGKASAN JUMLAH ITEM
        ========================================= --}}

        <table class="tt-document-summary-table">

            <tbody>

                <tr>

                    <th>Total Item Dokumen</th>

                    <td>
                        {{ number_format(
                            $jumlahItemDokumen,
                            0,
                            ',',
                            '.'
                        ) }} item
                    </td>

                </tr>

            </tbody>

        </table>

    </section>


    {{-- =========================================
         08. KETERANGAN PENERIMAAN
    ========================================= --}}

    <section class="tt-document-description">

        <h3 class="tt-document-section-title">
            KETERANGAN PENERIMAAN
        </h3>

        <p class="tt-document-description-text">
            {{ $formatTeks($tandaTerima->keterangan) }}
        </p>

    </section>


    {{-- =========================================
         09. PERNYATAAN PENUTUP
    ========================================= --}}

    <p class="tt-document-closing">

        Demikian Tanda Terima ini dibuat sebagai
        bukti penerimaan dokumen tersebut.

    </p>


    {{-- =========================================
         10. TANDA TANGAN
    ========================================= --}}

    <section class="tt-document-signature">

        <p class="tt-document-signature-date">

            {{ $wilayahKantor ? $wilayahKantor . ', ' : '' }}
            {{ $tanggalTandaTerima }}

        </p>

        <table class="tt-document-signature-table">

            <tbody>

                <tr>

                    <td>

                        <p>Yang Menyerahkan,</p>

                        <div class="tt-document-signature-space"></div>

                        <strong>
                            {{ $tandaTerima->diserahkan_oleh }}
                        </strong>

                    </td>

                    <td>

                        <p>Yang Menerima,</p>

                        <div class="tt-document-signature-space"></div>

                        <strong>
                            {{ $tandaTerima->diterima_oleh }}
                        </strong>

                    </td>

                </tr>

            </tbody>

        </table>

    </section>


    {{-- =========================================
         11. FOOTER DOKUMEN
    ========================================= --}}

    <footer class="tt-document-footer">

        Terima kasih atas kepercayaan Anda.

    </footer>

</article>
