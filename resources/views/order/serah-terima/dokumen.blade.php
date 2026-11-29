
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


<article class="st-document">

    {{-- =========================================
         02. KOP KANTOR NOTARIS & PPAT
    ========================================= --}}

    <header class="st-document-header">

        <div class="st-document-profesi">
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
         03. JUDUL DAN NOMOR SERAH TERIMA
    ========================================= --}}

    <section class="st-document-heading">

        <h2 class="st-document-title">
            SERAH TERIMA DOKUMEN
        </h2>

        <p class="st-document-number">
            Nomor: {{ $serahTerima->nomor_serah_terima }}
        </p>

    </section>


    {{-- =========================================
         04. IDENTITAS PENYERAHAN
    ========================================= --}}

    <table class="st-document-meta">

        <tbody>

            <tr>
                <th>Tanggal</th>
                <td class="st-document-separator">:</td>
                <td>{{ $tanggalSerahTerima }}</td>
            </tr>

            <tr>
                <th>Nomor Order</th>
                <td class="st-document-separator">:</td>
                <td>{{ $formatTeks($nomorOrder) }}</td>
            </tr>

            <tr>
                <th>Nama Klien</th>
                <td class="st-document-separator">:</td>
                <td>{{ $serahTerima->nama_klien }}</td>
            </tr>

            <tr>
                <th>Alamat</th>
                <td class="st-document-separator">:</td>
                <td>{{ $formatTeks($serahTerima->alamat_klien) }}</td>
            </tr>

            <tr>
                <th>Kontak</th>
                <td class="st-document-separator">:</td>
                <td>{{ $formatTeks($serahTerima->kontak_klien) }}</td>
            </tr>

            <tr>
                <th>Diserahkan oleh</th>
                <td class="st-document-separator">:</td>
                <td>{{ $serahTerima->diserahkan_oleh }}</td>
            </tr>

            <tr>
                <th>Diterima oleh</th>
                <td class="st-document-separator">:</td>
                <td>{{ $serahTerima->diterima_oleh }}</td>
            </tr>

        </tbody>

    </table>


    {{-- =========================================
         05. PERNYATAAN PENYERAHAN
    ========================================= --}}

    <p class="st-document-introduction">

        Dengan ini menyatakan telah menyerahkan dokumen
        dengan rincian sebagai berikut:

    </p>


    {{-- =========================================
         06. TABEL RINCIAN DOKUMEN
    ========================================= --}}

    <section class="st-document-items">

        <h3 class="st-document-section-title">
            RINCIAN DOKUMEN YANG DISERAHKAN
        </h3>

        <table class="st-document-items-table">

            <colgroup>
                <col class="st-document-col-no">
                <col class="st-document-col-nama">
                <col class="st-document-col-atas-nama">
                <col class="st-document-col-jenis">
                <col class="st-document-col-jumlah">
                <col class="st-document-col-keterangan">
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

                        <td class="st-document-cell-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="st-document-nama-dokumen">
                                {{ $dokumen->nama_dokumen }}
                            </div>

                            @if (filled($dokumen->nomor_dokumen))

                                <div class="st-document-nomor-dokumen">
                                    No. {{ $dokumen->nomor_dokumen }}
                                </div>

                            @endif

                            <div class="st-document-nomor-dokumen">
                                @if ($dokumen->sumber_dokumen === 'tanda_terima')
                                    Tanda Terima: {{ $formatTeks($dokumen->tandaTerimaDokumen?->tandaTerima?->nomor_tanda_terima) }}
                                @else
                                    Hasil Pekerjaan
                                @endif
                            </div>

                        </td>

                        <td>
                            {{ $formatTeks($dokumen->atas_nama) }}
                        </td>

                        <td class="st-document-cell-center">
                            {{ $formatJenisDokumen(
                                $dokumen->jenis_dokumen
                            ) }}
                        </td>

                        <td class="st-document-cell-center">

                            {{ number_format(
                                $dokumen->jumlah,
                                0,
                                ',',
                                '.'
                            ) }}

                            {{ $dokumen->satuan }}

                        </td>

                        <td class="st-document-cell-keterangan">
                            {{ $formatTeks($dokumen->keterangan) }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="st-document-cell-empty">

                            Tidak terdapat rincian dokumen.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>


        {{-- =========================================
             07. RINGKASAN JUMLAH ITEM
        ========================================= --}}

        <table class="st-document-summary-table">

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
         08. KETERANGAN PENYERAHAN
    ========================================= --}}

    <section class="st-document-description">

        <h3 class="st-document-section-title">
            KETERANGAN PENYERAHAN
        </h3>

        <p class="st-document-description-text">
            {{ $formatTeks($serahTerima->keterangan) }}
        </p>

    </section>


    {{-- =========================================
         09. PERNYATAAN PENUTUP
    ========================================= --}}

    <p class="st-document-closing">

        Demikian Serah Terima ini dibuat sebagai
        bukti penyerahan dokumen tersebut.

    </p>


    {{-- =========================================
         10. TANDA TANGAN
    ========================================= --}}

    <section class="st-document-signature">

        <p class="st-document-signature-date">

            {{ $wilayahKantor ? $wilayahKantor . ', ' : '' }}
            {{ $tanggalSerahTerima }}

        </p>

        <table class="st-document-signature-table">

            <tbody>

                <tr>

                    <td>

                        <p>Yang Menyerahkan,</p>

                        <div class="st-document-signature-space"></div>

                        <strong>
                            {{ $serahTerima->diserahkan_oleh }}
                        </strong>

                    </td>

                    <td>

                        <p>Yang Menerima,</p>

                        <div class="st-document-signature-space"></div>

                        <strong>
                            {{ $serahTerima->diterima_oleh }}
                        </strong>

                    </td>

                </tr>

            </tbody>

        </table>

    </section>


    {{-- =========================================
         11. FOOTER DOKUMEN
    ========================================= --}}

    <footer class="st-document-footer">

        Terima kasih atas kepercayaan Anda.

    </footer>

</article>
