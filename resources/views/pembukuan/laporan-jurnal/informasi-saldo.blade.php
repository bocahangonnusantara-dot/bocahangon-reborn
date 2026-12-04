@extends('layouts.app')
@section('page-title', 'Informasi Saldo')
@section('content')
@php
$rupiah = static function ($v) { $v = (string)$v; $neg = str_starts_with($v,'-'); [$a,$b] = array_pad(explode('.',ltrim($v,'-'),2),2,'00'); return ($neg ? '-Rp ' : 'Rp ').preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $a).($b !== '00' ? ','.str_pad($b,2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page lj-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Informasi Saldo</h1><p>Ringkasan keuangan berdasarkan jurnal pusat.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.laporan-jurnal') }}">← Kembali</a></div>
<div class="lj-notice">Laporan sementara mencakup jurnal pusat. Integrasi otomatis Hutang, Piutang dan Aset belum lengkap.</div>
<section class="lj-panel">
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" class="lj-filter" action="{{ route('pembukuan.laporan-jurnal.informasi-saldo') }}">
<label>Per tanggal<input type="date" name="akhir" value="{{ $akhir }}" required></label>
<div class="lj-actions"><button type="submit">Tampilkan</button><a href="{{ route('pembukuan.laporan-jurnal.informasi-saldo') }}">Reset</a></div>
</form></section>
<div class="lj-summary">@foreach(['kas'=>'Saldo Kas','bank'=>'Saldo Bank','kasBank'=>'Total Kas & Bank','ekuitas'=>'Total Ekuitas','hutang'=>'Saldo Kewajiban','piutang'=>'Saldo Piutang Neto'] as $key=>$label)<div class="lj-panel"><small>{{ $label }}</small><strong>{{ $rupiah($laporan['total'][$key]) }}</strong></div>@endforeach</div><section class="lj-panel"><h2>Saldo masing-masing akun</h2><div class="lj-scroll"><table><thead><tr><th>Nama Akun</th><th>Debit</th><th>Kredit</th></tr></thead><tbody>@foreach($laporan['rincian'] as $r)<tr><td style="text-align:left">{{ $r['nama'] }}</td><td>{{ $rupiah($r['debit']) }}</td><td>{{ $rupiah($r['kredit']) }}</td></tr>@endforeach</tbody></table></div></section></div>
@endsection
