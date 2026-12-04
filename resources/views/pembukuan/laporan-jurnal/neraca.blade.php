@extends('layouts.app')
@section('page-title', 'Neraca')
@section('content')
@php
$rupiah = static function ($v) { $v = (string)$v; $neg = str_starts_with($v,'-'); [$a,$b] = array_pad(explode('.',ltrim($v,'-'),2),2,'00'); return ($neg ? '-Rp ' : 'Rp ').preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $a).($b !== '00' ? ','.str_pad($b,2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page lj-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Neraca</h1><p>Posisi keuangan sampai tanggal terpilih.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.laporan-jurnal') }}">← Kembali</a></div>
<div class="lj-notice">Laporan sementara mencakup jurnal pusat. Integrasi otomatis Hutang, Piutang dan Aset belum lengkap.</div>
<section class="lj-panel">
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" class="lj-filter" action="{{ route('pembukuan.laporan-jurnal.neraca') }}">
<label>Per tanggal<input type="date" name="akhir" value="{{ $akhir }}" required></label>
<div class="lj-actions"><button type="submit">Tampilkan</button><a href="{{ route('pembukuan.laporan-jurnal.neraca') }}">Reset</a></div>
</form></section>
<div class="lj-summary">@foreach(['aset'=>'Total Aset','kewajiban'=>'Total Kewajiban','ekuitas'=>'Total Ekuitas'] as $key=>$label)<div class="lj-panel"><small>{{ $label }}</small><strong>{{ $rupiah($laporan['total'][$key]) }}</strong></div>@endforeach
<div class="lj-panel"><small>Total Kewajiban & Ekuitas</small><strong>{{ $rupiah($laporan['hasil']) }}</strong></div></div>
<section class="lj-panel"><h2>Neraca</h2><div class="lj-scroll"><table class="lj-statement"><thead><tr><th>Nama Akun</th><th>Nominal</th></tr></thead><tbody>
@foreach(['aset'=>'Aset','kewajiban'=>'Kewajiban','ekuitas'=>'Ekuitas'] as $key=>$label)<tr><th colspan="2">{{ $label }}</th></tr>
@foreach($laporan['rincian'][$key] as $r)<tr><td>{{ $r['nama'] }}</td><td>{{ $rupiah($r['nilai']) }}</td></tr>@endforeach
<tr><th>Total {{ $label }}</th><th>{{ $rupiah($laporan['total'][$key]) }}</th></tr>@endforeach
</tbody><tfoot><tr><th>Total Kewajiban & Ekuitas</th><th>{{ $rupiah($laporan['hasil']) }}</th></tr><tr><th>Selisih / Status</th><th>{{ $rupiah($laporan['selisih']) }} — {{ bccomp($laporan['selisih'],'0',2)===0 ? 'Seimbang' : 'Tidak seimbang' }}</th></tr></tfoot></table></div></section></div>
@endsection
