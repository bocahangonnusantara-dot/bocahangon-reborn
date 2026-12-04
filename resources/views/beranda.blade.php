@extends('layouts.app')
@section('title', 'Beranda')
@section('page-title', 'Beranda')
@section('content')
<div class="en-home">
    <section class="en-home-hero">
        <div><span class="en-home-kicker">PUSAT KENDALI KANTOR</span>
        <h2>Selamat datang, {{ $namaPengguna }}</h2>
        <p>{{ $namaProfil ?: 'Kantor Notaris & PPAT' }}</p>
        <p>Kelola pekerjaan dan aktivitas kantor dalam satu tempat.</p></div>
        <div class="en-home-date">{{ $tanggalBeranda }}</div>
    </section>
    <section aria-labelledby="en-stat"><h3 id="en-stat">Ringkasan Operasional</h3><p class="en-home-period">Seluruh periode · Dalam Proses merupakan bagian dari Order Aktif.</p>
        <div class="en-home-stats">
        @foreach ([['👥','Total Klien','input-data'],['📋','Order Aktif','order.buat-order'],['⚙️','Dalam Proses','order.buat-order'],['📝','Pendaftaran',null],['✓','Pekerjaan Selesai','order.buat-order'],['🧾','Invoice Belum Lunas','order.invoice']] as [$ikon,$label,$rute])
            <article class="en-home-card en-home-stat"><span class="en-home-icon" aria-hidden="true">{{ $ikon }}</span><p>{{ $label }}</p><strong>{{ $statistik[$label][0] === null ? "—" : number_format($statistik[$label][0], 0, ",", ".") }}</strong><small>{{ $statistik[$label][1] }}</small>
            @if ($rute && Route::has($rute))<a href="{{ route($rute) }}">Buka modul →</a>@endif</article>
        @endforeach
        </div>
    </section>
    <section class="en-home-pair">
        <article class="en-home-card"><h3>Statistik Pekerjaan</h3><p class="en-home-period">Order masuk · {{ $tahunGrafik }}</p>
        <div class="en-home-bars" aria-label="Jumlah order per bulan">
        @foreach(['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'] as $i=>$bulan)
            @php($jumlah = (int) $bulanan->get($i+1,0))
            <div class="en-home-bar"><strong>{{ $jumlah }}</strong><div class="en-home-bar-track"><span style="height:{{ 100*$jumlah/max(1,(int)$bulanan->max()) }}%"></span></div><small>{{ $bulan }}</small></div>
        @endforeach
        </div><p class="en-home-period">Status saat ini · order tahun {{ $tahunGrafik }}</p>
        <div class="en-home-feed">@foreach($statusGrafik as $status=>$jumlah)<div><span>{{ ['baru'=>'Baru','dalam_proses'=>'Dalam Proses','selesai'=>'Selesai'][$status] ?? $status }}</span><strong>{{ $jumlah }}</strong></div>@endforeach</div>
        <p class="en-home-period">Komposisi layanan · jumlah item layanan</p><div class="en-home-feed">@forelse($layananGrafik as $item)<div class="en-home-service"><section><span>{{ $item->kategori }}</span><div class="en-home-service-track" aria-hidden="true"><span style="width:{{ 100*$item->jumlah/max(1,$layananGrafik->sum('jumlah')) }}%"></span></div></section><strong>{{ $item->jumlah }}</strong></div>@empty<p>Belum ada layanan tahun ini.</p>@endforelse</div>
        <p class="en-home-period">Tanggal penyelesaian belum tersedia; grafik tidak mengasumsikan tanggal selesai.</p></article>
        <article class="en-home-card"><h3>Agenda & Pengingat</h3><div class="en-home-feed">@forelse($agenda as [$label,$detail,$rute,$urgensi])<div class="en-home-alert en-home-alert-{{ $urgensi }}"><section><strong>{{ $label }}</strong><p>{{ $detail }}</p></section>@if(Route::has($rute))<a href="{{ route($rute) }}">Buka →</a>@endif</div>@empty<p>Belum ada pengingat yang tersedia.</p>@endforelse</div><p class="en-home-period">Agenda penandatanganan dan target pekerjaan belum terintegrasi.</p></article>
    </section>
    @if($ringkasanKeuangan !== null)
    <section class="en-home-card" aria-labelledby="en-finance">
        <div class="en-home-heading"><h3 id="en-finance">Ringkasan Keuangan</h3><a href="{{ route('pembukuan') }}">Buka Pembukuan →</a></div>
        <p class="en-home-period">{{ $periodeKeuangan }} · Berdasarkan jurnal Pembukuan</p>
        <div class="en-home-finance">
        @foreach ([['💼','Saldo Kas & Bank','saldoAkhir'],['↙','Kas Masuk','masuk'],['↗','Kas Keluar','keluar'],['📊','Laba / Rugi','hasil'],['📄','Total Hutang','hutang'],['📋','Total Piutang','piutang']] as [$ikon,$label,$key])
            @php($nilai = $ringkasanKeuangan[$key])
            <article class="en-home-finance-item">
                <span class="en-home-icon" aria-hidden="true">{{ $ikon }}</span>
                <p>{{ $label }}</p>
                <strong class="{{ bccomp($nilai, '0', 2) < 0 ? 'en-home-negative' : ($key === 'masuk' || ($key === 'hasil' && bccomp($nilai, '0', 2) > 0) ? 'en-home-positive' : '') }}">{{ bccomp($nilai, '0', 2) < 0 ? '−' : '' }}Rp{{ number_format(abs((float) $nilai), 2, ',', '.') }}</strong>
            </article>
        @endforeach
        </div>
        <p class="en-home-muted en-home-finance-note">Saldo, hutang dan piutang pada akhir periode; arus kas dan laba/rugi selama periode. Hutang mencakup kewajiban tercatat, termasuk dana titipan yang telah dijurnal.</p>
    </section>
    @endif
    <section class="en-home-card"><h3>Akses Cepat</h3><div class="en-home-links">
        @foreach ([['👤','Tambah Klien Perorangan','input-data.klien-perorangan.create'],['🏢','Tambah Klien Badan Hukum','input-data.klien-badan-hukum.create'],['🧮','Estimasi Biaya','order.estimasi-biaya'],['📋','Buat Order','order.buat-order.create'],['📄','Invoice','order.invoice'],['🧾','Kwitansi','order.kwitansi'],['📑','Layanan Akta','layanan'],['📚','Pembukuan','pembukuan']] as [$ikon,$label,$rute])
            @if(Route::has($rute))<a href="{{ route($rute) }}"><span aria-hidden="true">{{ $ikon }}</span>{{ $label }}</a>@endif
        @endforeach
    </div></section>
    @include('link.dashboard')
    <section class="en-home-pair en-home-pair-independent"><article class="en-home-card"><div class="en-home-heading"><h3>Order Pekerjaan Terakhir</h3><a href="{{ route('order.buat-order') }}">Lihat Order →</a></div>@if($orderTerakhir->isEmpty())
        <div class="en-home-empty">Belum ada order pekerjaan.</div>
    @else
        <div class="en-home-orders">
        @foreach($orderTerakhir as $order)
            <a class="en-home-order" href="{{ route('order.buat-order.show', ['id' => $order->id]) }}">
                <div><strong>{{ $order->nomor_order }}</strong><p>{{ $order->nama_klien }}</p><small>{{ $order->nama_layanan ?: 'Layanan belum tersedia' }}</small></div>
                <div class="en-home-order-meta"><small>{{ \Carbon\Carbon::parse($order->tanggal_order)->format('d-m-Y') }}</small><span>{{ ['baru'=>'Baru','dalam_proses'=>'Dalam Proses','selesai'=>'Selesai'][$order->status] ?? $order->status }}</span></div>
            </a>
        @endforeach
        </div>
    @endif</article><article class="en-home-card"><h3>Aktivitas Terakhir</h3><div class="en-home-feed">@forelse($aktivitas as $item)<div><section><strong>{{ $item['label'] }}</strong><p>{{ $item['ref'] }}</p><small>{{ $item['aktor'] ?: 'Pengguna tidak tercatat' }} · {{ \Carbon\Carbon::parse($item['waktu'])->format('d-m-Y H:i') }}</small></section></div>@empty<p>Belum ada aktivitas tercatat.</p>@endforelse</div><p class="en-home-period">Riwayat pencatatan terpilih, bukan audit log lengkap. Pencatatan jurnal dapat berkaitan dengan Kwitansi yang sama.</p></article></section>
</div>
@endsection
