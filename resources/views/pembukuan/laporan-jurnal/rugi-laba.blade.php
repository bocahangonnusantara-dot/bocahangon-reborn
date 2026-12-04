@extends('layouts.app')
@section('page-title', 'Rugi Laba')
@section('content')
@php
$rupiah = static function ($v) { $v = (string)$v; $neg = str_starts_with($v,'-'); [$a,$b] = array_pad(explode('.',ltrim($v,'-'),2),2,'00'); return ($neg ? '-Rp ' : 'Rp ').preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $a).($b !== '00' ? ','.str_pad($b,2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page lj-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Rugi Laba</h1><p>Pendapatan dan beban berdasarkan periode.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.laporan-jurnal') }}">← Kembali</a></div>
<div class="lj-notice">Laporan sementara mencakup jurnal pusat. Integrasi otomatis Hutang, Piutang dan Aset belum lengkap.</div>
<section class="lj-panel">
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" class="lj-filter" action="{{ route('pembukuan.laporan-jurnal.rugi-laba') }}">
<label>Periode awal<input type="date" name="awal" value="{{ $awal }}" required></label>
<label>Periode akhir<input type="date" name="akhir" value="{{ $akhir }}" required></label>
<div class="lj-actions"><button type="submit">Tampilkan</button><a href="{{ route('pembukuan.laporan-jurnal.rugi-laba') }}">Reset</a></div>
</form></section>
<div class="lj-summary">@foreach(['pendapatan'=>'Total Pendapatan','beban'=>'Total Beban'] as $key=>$label)<div class="lj-panel"><small>{{ $label }}</small><strong>{{ $rupiah($laporan['total'][$key]) }}</strong></div>@endforeach
<div class="lj-panel"><small>Laba / Rugi Bersih</small><strong>{{ $rupiah($laporan['hasil']) }}</strong></div></div>
<section class="lj-panel"><h2>Rugi Laba</h2><div class="lj-scroll"><table class="lj-statement"><thead><tr><th>Nama Akun</th><th>Nominal</th></tr></thead><tbody>
@foreach(['pendapatan'=>'Pendapatan','beban'=>'Beban'] as $key=>$label)<tr><th colspan="2">{{ $label }}</th></tr>
@foreach($laporan['rincian'][$key] as $r)<tr><td>{{ $r['nama'] }}</td><td>{{ $rupiah($r['nilai']) }}</td></tr>@endforeach
<tr><th>Total {{ $label }}</th><th>{{ $rupiah($laporan['total'][$key]) }}</th></tr>@endforeach
</tbody><tfoot><tr><th>Laba / Rugi Bersih</th><th>{{ $rupiah($laporan['hasil']) }}</th></tr></tfoot></table></div></section></div>
@endsection
