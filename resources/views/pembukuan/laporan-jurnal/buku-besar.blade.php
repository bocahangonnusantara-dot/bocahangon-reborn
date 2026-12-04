@extends('layouts.app')
@section('page-title', 'Buku Besar')
@section('content')
@php
$rupiah = static function ($v) { $v = (string)$v; $neg = str_starts_with($v,'-'); [$a,$b] = array_pad(explode('.',ltrim($v,'-'),2),2,'00'); return ($neg ? '-Rp ' : 'Rp ').preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $a).($b !== '00' ? ','.str_pad($b,2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page lj-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Buku Besar</h1><p>Mutasi dan saldo akun berdasarkan periode.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.laporan-jurnal') }}">← Kembali</a></div>
<div class="lj-notice">Laporan sementara mencakup jurnal pusat. Integrasi otomatis Hutang, Piutang dan Aset belum lengkap.</div>
<section class="lj-panel">
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" class="lj-filter" action="{{ route('pembukuan.laporan-jurnal.buku-besar') }}">
<label>Periode awal<input type="date" name="awal" value="{{ $awal }}" required></label>
<label>Periode akhir<input type="date" name="akhir" value="{{ $akhir }}" required></label>
<label>Akun pembukuan<select name="akun_id" required><option value="">Pilih akun</option>@foreach($akunList as $a)<option value="{{ $a->id }}" @selected($akun && $akun->id === $a->id)>{{ $a->kode_akun }} - {{ $a->nama_akun }}{{ !$a->is_active ? ' (Nonaktif)' : '' }}</option>@endforeach</select></label>
<div class="lj-actions"><button type="submit">Tampilkan</button><a href="{{ route('pembukuan.laporan-jurnal.buku-besar') }}">Reset</a></div>
</form></section>
@if($laporan)
<div class="lj-summary">@foreach(['saldoAwal'=>'Saldo Awal','debit'=>'Total Debit','kredit'=>'Total Kredit','saldoAkhir'=>'Saldo Akhir'] as $key=>$label)<div class="lj-panel"><small>{{ $label }}</small><strong>{{ $rupiah($laporan[$key]) }}</strong></div>@endforeach</div>
<section class="lj-panel"><h2>{{ $akun->kode_akun }} - {{ $akun->nama_akun }}</h2><p>Saldo normal: {{ ucfirst($akun->saldo_normal) }}</p><div class="lj-scroll"><table><thead><tr><th>Tanggal</th><th>Nomor</th><th>Uraian</th><th>Debit</th><th>Kredit</th><th>Saldo</th></tr></thead><tbody>
<tr><td colspan="3">Saldo awal periode</td><td></td><td></td><td>{{ $rupiah($laporan['saldoAwal']) }}</td></tr>
@forelse($laporan['rincian'] as $r)<tr><td>{{ \Carbon\Carbon::parse($r->tanggal_transaksi)->format('d-m-Y') }}</td><td>{{ $r->nomor_transaksi }}</td><td>{{ $r->uraian }} @if($r->transaksi_asal_id)<small>(Pembalik)</small>@elseif($r->status === 'dibalik')<small>(Dibatalkan)</small>@endif</td><td>{{ $rupiah($r->debit) }}</td><td>{{ $rupiah($r->kredit) }}</td><td>{{ $rupiah($r->saldo) }}</td></tr>@empty<tr><td colspan="6">Tidak ada mutasi pada periode ini.</td></tr>@endforelse
</tbody><tfoot><tr><th colspan="3">Total / Saldo akhir</th><th>{{ $rupiah($laporan['debit']) }}</th><th>{{ $rupiah($laporan['kredit']) }}</th><th>{{ $rupiah($laporan['saldoAkhir']) }}</th></tr></tfoot></table></div></section>
@else<section class="lj-panel">Pilih akun dan periode untuk menampilkan Buku Besar.</section>@endif
</div>
@endsection
