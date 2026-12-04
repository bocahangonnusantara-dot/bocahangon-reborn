@extends('layouts.app')
@section('page-title', 'Laporan Tahunan')
@section('content')
@php
$rupiah = static function ($v) { $v = (string)$v; $neg = str_starts_with($v,'-'); [$a,$b] = array_pad(explode('.',ltrim($v,'-'),2),2,'00'); return ($neg ? '-Rp ' : 'Rp ').preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $a).($b !== '00' ? ','.str_pad($b,2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page lj-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Laporan Tahunan</h1><p>Ringkasan keuangan berdasarkan jurnal pusat.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.laporan-jurnal') }}">← Kembali</a></div>
<div class="lj-notice">Laporan sementara mencakup jurnal pusat. Integrasi otomatis Hutang, Piutang dan Aset belum lengkap.</div>
<section class="lj-panel">
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" class="lj-filter" action="{{ route('pembukuan.laporan-jurnal.laporan-tahunan') }}">
<label>Tahun<input type="number" name="tahun" min="1900" max="9999" value="{{ $tahun }}" required></label>
<div class="lj-actions"><button type="submit">Tampilkan</button><a href="{{ route('pembukuan.laporan-jurnal.laporan-tahunan') }}">Reset</a></div>
</form></section>
<div class="lj-summary">@foreach(['saldoAwal'=>'Saldo Awal Kas & Bank','masuk'=>'Arus Kas Masuk','keluar'=>'Arus Kas Keluar','saldoAkhir'=>'Saldo Akhir Kas & Bank','pendapatan'=>'Pendapatan','beban'=>'Beban','hasil'=>'Laba / Rugi','hutang'=>'Saldo Kewajiban','piutang'=>'Saldo Piutang Neto'] as $key=>$label)<div class="lj-panel"><small>{{ $label }}</small><strong>{{ $rupiah($laporan[$key]) }}</strong></div>@endforeach</div><section class="lj-panel"><p>Arus kas dihitung neto per transaksi Kas/Bank; transfer internal dikecualikan. Saldo awal modal yang dicatat dalam periode termasuk arus masuk. Jurnal pembalik termasuk dalam mutasi.</p></section><section class="lj-panel"><h2>Rekap Januari–Desember</h2><div class="lj-scroll"><table class="lj-annual"><thead><tr><th>Bulan</th>@foreach(['saldoAwal'=>'Saldo Awal Kas & Bank','masuk'=>'Arus Kas Masuk','keluar'=>'Arus Kas Keluar','saldoAkhir'=>'Saldo Akhir Kas & Bank','pendapatan'=>'Pendapatan','beban'=>'Beban','hasil'=>'Laba / Rugi','hutang'=>'Saldo Kewajiban','piutang'=>'Saldo Piutang Neto'] as $label)<th>{{ $label }}</th>@endforeach</tr></thead><tbody>@foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i=>$nama)<tr><td>{{ $nama }}</td>@foreach(['saldoAwal'=>'Saldo Awal Kas & Bank','masuk'=>'Arus Kas Masuk','keluar'=>'Arus Kas Keluar','saldoAkhir'=>'Saldo Akhir Kas & Bank','pendapatan'=>'Pendapatan','beban'=>'Beban','hasil'=>'Laba / Rugi','hutang'=>'Saldo Kewajiban','piutang'=>'Saldo Piutang Neto'] as $key=>$label)<td>{{ $rupiah($rincian[$i+1][$key]) }}</td>@endforeach</tr>@endforeach</tbody><tfoot><tr><th>Rekap Tahun</th>@foreach(['saldoAwal'=>'Saldo Awal Kas & Bank','masuk'=>'Arus Kas Masuk','keluar'=>'Arus Kas Keluar','saldoAkhir'=>'Saldo Akhir Kas & Bank','pendapatan'=>'Pendapatan','beban'=>'Beban','hasil'=>'Laba / Rugi','hutang'=>'Saldo Kewajiban','piutang'=>'Saldo Piutang Neto'] as $key=>$label)<th>{{ $rupiah($laporan[$key]) }}</th>@endforeach</tr></tfoot></table></div></section></div>
@endsection
