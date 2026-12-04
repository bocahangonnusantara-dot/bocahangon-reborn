@extends('layouts.app')
@section('page-title', 'Neraca Saldo')
@section('content')
@php
$rupiah = static function ($v) { $v = (string)$v; $neg = str_starts_with($v,'-'); [$a,$b] = array_pad(explode('.',ltrim($v,'-'),2),2,'00'); return ($neg ? '-Rp ' : 'Rp ').preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $a).($b !== '00' ? ','.str_pad($b,2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page lj-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Neraca Saldo</h1><p>Rekap saldo dan mutasi seluruh akun berdasarkan periode.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.laporan-jurnal') }}">← Kembali</a></div>
<div class="lj-notice">Laporan sementara mencakup jurnal pusat. Integrasi otomatis Hutang, Piutang dan Aset belum lengkap.</div>
<section class="lj-panel">
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" class="lj-filter" action="{{ route('pembukuan.laporan-jurnal.neraca-saldo') }}">
<label>Periode awal<input type="date" name="awal" value="{{ $awal }}" required></label>
<label>Periode akhir<input type="date" name="akhir" value="{{ $akhir }}" required></label>
<div class="lj-actions"><button type="submit">Tampilkan</button><a href="{{ route('pembukuan.laporan-jurnal.neraca-saldo') }}">Reset</a></div>
</form></section>
<div class="lj-summary">@foreach(['akhirDebit'=>'Total Saldo Debit','akhirKredit'=>'Total Saldo Kredit'] as $key=>$label)<div class="lj-panel"><small>{{ $label }}</small><strong>{{ $rupiah($laporan['total'][$key]) }}</strong></div>@endforeach
<div class="lj-panel"><small>Selisih saldo akhir</small><strong>{{ $rupiah($laporan['selisih']['akhir']) }}</strong></div><div class="lj-panel"><small>Status jurnal</small><strong>{{ collect($laporan['selisih'])->every(fn($s)=>bccomp($s,'0',2)===0) ? 'Seimbang' : 'Tidak seimbang' }}</strong></div></div>
<section class="lj-panel"><h2>Neraca Saldo</h2><div class="lj-scroll lj-trial"><table><thead><tr><th rowspan="2">Kode</th><th rowspan="2">Nama Akun</th><th colspan="2">Saldo Awal</th><th colspan="2">Mutasi Periode</th><th colspan="2">Saldo Akhir</th></tr><tr>@for($i=0;$i<3;$i++)<th>Debit</th><th>Kredit</th>@endfor</tr></thead><tbody>
@foreach($laporan['rincian'] as $r)<tr><td>{{ $r['akun']->kode_akun }}</td><td>{{ $r['akun']->nama_akun }}{{ !$r['akun']->is_active ? ' (Nonaktif)' : '' }}</td>@foreach($laporan['total'] as $key=>$value)<td>{{ $rupiah($r[$key]) }}</td>@endforeach</tr>@endforeach
</tbody><tfoot><tr><th colspan="2">Total</th>@foreach($laporan['total'] as $value)<th>{{ $rupiah($value) }}</th>@endforeach</tr><tr><th colspan="2">Selisih (D - K)</th>@foreach($laporan['selisih'] as $value)<th colspan="2">{{ $rupiah($value) }}</th>@endforeach</tr></tfoot></table></div></section></div>
@endsection
