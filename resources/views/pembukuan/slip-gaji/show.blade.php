@extends('layouts.app')
@section('page-title','Detail Slip Gaji')
@section('content')
@php $rp=fn($v)=>number_format($v,0,',','.'); @endphp
<div class="sg-page">
<header class="sg-head"><div><h1>Detail Slip Gaji</h1><p>{{ $r->nomor_slip }}</p></div><div class="sg-actions">@if($r->status==='belum_dibayar')<a class="sg-btn" href="{{ route('pembukuan.slip-gaji.edit',$r->id) }}">Edit</a> <a class="sg-btn sg-primary" href="{{ route('pembukuan.slip-gaji.pembayaran',$r->id) }}">Bayar Gaji</a>@endif <a class="sg-btn" href="{{ route('pembukuan.slip-gaji.preview',$r->id) }}">Preview</a> <a class="sg-btn" href="{{ route('pembukuan.slip-gaji.pdf',$r->id) }}">PDF</a> <a class="sg-btn" href="{{ route('pembukuan.slip-gaji.cetak',$r->id) }}" target="_blank" rel="noopener">Cetak</a><a class="sg-btn" href="{{ route('pembukuan.slip-gaji',['bulan'=>$r->bulan,'tahun'=>$r->tahun]) }}">&larr; Kembali</a></div></header>
@if(session('success'))<p data-sg-success>{{ session('success') }}</p>@endif
<div class="sg-stats">@foreach(['Total Penghasilan'=>$r->bruto,'Total Potongan'=>$r->total_potongan,'Gaji Bersih'=>$r->neto] as $label=>$value)<div class="sg-panel"><span>{{ $label }}</span><strong>Rp {{ $rp($value) }}</strong></div>@endforeach<div class="sg-panel"><span>Status</span><strong>{{ $r->status==='dibayar'?'Dibayar':($r->status==='belum_dibayar'?'Belum Dibayar':$r->status) }}</strong></div></div>
<section class="sg-panel"><h2>1. Identitas Karyawan</h2><div class="sg-fields"><div>Nama Karyawan<p>{{ $r->nama_karyawan }}</p></div><div>Jabatan<p>{{ $r->jabatan ?: '—' }}</p></div><div>Periode<p>{{ \Carbon\Carbon::create($r->tahun,$r->bulan,1)->locale('id')->translatedFormat('F Y') }}</p></div></div></section>
@foreach([['2. Komponen Penghasilan',$income,$r->bruto],['3. Komponen Potongan',$deduction,$r->total_potongan]] as [$judul,$komponen,$total])
<section class="sg-panel"><h2>{{ $judul }}</h2><div class="sg-scroll"><table><thead><tr><th>Uraian</th><th class="sg-num">Jumlah (Rp)</th></tr></thead><tbody>@foreach($komponen as $key=>$label)<tr><td>{{ $label }}</td><td class="sg-num">{{ $rp($r->$key) }}</td></tr>@endforeach<tr><td><strong>Total</strong></td><td class="sg-num"><strong>{{ $rp($total) }}</strong></td></tr></tbody></table></div></section>
@endforeach
<section class="sg-panel"><h2>4. Ringkasan Gaji</h2><div class="sg-stats"><div><span>Gaji Bersih</span><strong id="sgNeto">Rp {{ $rp($r->neto) }}</strong></div></div><p>Keterangan</p><div style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $r->keterangan ?: '—' }}</div>@if($r->status==='belum_dibayar')<p>Slip belum merupakan bukti pembayaran.</p>@endif</section>
@if($r->status==='dibayar' && $r->snapshot_pembayaran)
@php $bayar=$r->snapshot_pembayaran; @endphp
<section class="sg-panel"><h2>5. Riwayat Pembayaran</h2><div class="sg-fields">@foreach(['Tanggal'=>\Carbon\Carbon::parse($bayar['tanggal'])->format('d-m-Y'),'Metode'=>$bayar['metode']==='tunai'?'Tunai':'Transfer Bank','Akun'=>$bayar['akun'],'Nomor Jurnal'=>$bayar['nomor_transaksi'],'Referensi'=>$bayar['referensi']??'—','Dicatat Oleh'=>$bayar['nama_pengguna'],'Waktu'=>$bayar['waktu'],'Keterangan'=>$bayar['keterangan']??'—'] as $label=>$nilai)<div>{{ $label }}<p>{{ $nilai }}</p></div>@endforeach</div></section>
@endif
</div>
@endsection
