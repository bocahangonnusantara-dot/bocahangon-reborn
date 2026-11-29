@php
    $formatRupiah = static function ($value) {
        [$bulat, $sen] = array_pad(explode('.', (string) $value, 2), 2, '00');
        return preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $bulat)
            . ((int) $sen ? ',' . str_pad($sen, 2, '0', STR_PAD_RIGHT) : '');
    };
    $berkelompok = $kelompokTagihan->count() > 1;
    $nomor = 0;
    $alamat = trim(implode(', ', array_filter([
        $profile->alamat_kantor,
        ($profile->kantor_rt && $profile->kantor_rw) ? 'RT ' . $profile->kantor_rt . '/RW ' . $profile->kantor_rw : null,
        $wilayahKantor,
        $profile->kantor_kode_pos,
    ])));
@endphp
<article class="invoice-document">
    <header class="invoice-document-header">
        <div class="invoice-document-profesi">NOTARIS &amp; PPAT</div>
        <h1>{{ mb_strtoupper($namaNotaris) }}</h1>
        <p>{{ $alamat }}</p>
        @if($profile->telepon_kantor || $profile->email_kantor)
            <p>{{ implode(' | ', array_filter([$profile->telepon_kantor, $profile->email_kantor])) }}</p>
        @endif
    </header>
    <h2 class="invoice-document-title">INVOICE</h2>
    <table class="invoice-document-meta">
        <tbody>
            <tr><th>No. Invoice</th><td>: {{ $invoice->nomor_invoice }}</td></tr>
            <tr><th>Ditagihkan kepada</th><td>: {{ $invoice->nama_klien }}</td></tr>
            <tr><th>Tanggal</th><td>: {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->translatedFormat('d F Y') }}</td></tr>
            <tr><th>Keterangan</th><td>: {{ $invoice->keterangan ?: '-' }}</td></tr>
        </tbody>
    </table>
    <table class="invoice-document-tagihan">
        <thead><tr><th>No.</th><th>Uraian Pekerjaan</th><th>Jumlah (Rp)</th></tr></thead>
        <tbody>
            @foreach($kelompokTagihan as $kelompok)
                @if($berkelompok)
                    <tr class="invoice-document-group"><th colspan="3">{{ $loop->iteration <= 26 ? chr(64 + $loop->iteration) : $loop->iteration }}. {{ $kelompok->nama_kelompok }}</th></tr>
                    @php $nomor = 0; @endphp
                @endif
                @foreach($kelompok->rincian as $rincian)
                    <tr><td>{{ ++$nomor }}</td><td>{{ $rincian->uraian_biaya }}</td><td class="invoice-document-amount">{{ $formatRupiah($rincian->jumlah) }}</td></tr>
                @endforeach
                @if($berkelompok)
                    <tr class="invoice-document-subtotal"><th colspan="2">Subtotal</th><td class="invoice-document-amount">{{ $formatRupiah($kelompok->subtotal) }}</td></tr>
                @endif
            @endforeach
            <tr class="invoice-document-total"><th colspan="2">TOTAL TAGIHAN</th><td class="invoice-document-amount">{{ $formatRupiah($invoice->total_tagihan) }}</td></tr>
        </tbody>
    </table>
    <p class="invoice-document-terbilang"><strong>Terbilang:</strong> {{ $terbilangTagihan }}</p>
    @if($daftarRekening->isNotEmpty())
        <section class="invoice-document-payment">
            <h3>Informasi Rekening Pembayaran</h3>
            <table><thead><tr><th>Bank</th><th>Nomor Rekening</th><th>Atas Nama</th></tr></thead><tbody>
                @foreach($daftarRekening as $rekening)
                    <tr><td>{{ $rekening->nama_bank }}</td><td>{{ $rekening->nomor_rekening }}</td><td>{{ $rekening->atas_nama }}</td></tr>
                @endforeach
            </tbody></table>
        </section>
    @endif
    <section class="invoice-document-signature">
        <p>Notaris &amp; PPAT</p>
        @if($wilayahPpat)<p>{{ $wilayahPpat }}</p>@endif
        <div class="invoice-document-signature-space"></div>
        <strong>{{ $namaNotaris }}</strong>
    </section>
</article>
