@extends('layouts.app')
@section('page-title', 'Laporan Jurnal')
@section('content')
<div class="pembukuan-akun-page">
<div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Laporan Jurnal</h1><p>Pengelolaan laporan keuangan kantor Notaris & PPAT.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan') }}">← Kembali ke Pembukuan</a></div>
<div class="pembukuan-akun-grid">
@foreach ([['Buku Besar','📒','Mutasi dan saldo akun.'],['Neraca Saldo','⚖️','Rekap saldo seluruh akun.'],['Neraca','📊','Posisi keuangan.'],['Rugi Laba','📈','Pendapatan dan beban.'],['Informasi Saldo','💰','Informasi saldo akun.'],['Laporan Bulanan','📅','Rekap bulanan.'],['Laporan Tahunan','📑','Rekap tahunan.']] as $i => $menu)
@if(in_array($i,[0,1,2,3,4,5,6],true))<a class="pembukuan-akun-card pembukuan-akun-card-aktif" href="{{ route('pembukuan.laporan-jurnal.'.['buku-besar','neraca-saldo','neraca','rugi-laba','informasi-saldo','laporan-bulanan','laporan-tahunan'][$i]) }}"><div class="pembukuan-akun-icon">{{ $menu[1] }}</div><h3>{{ $menu[0] }}</h3><p>{{ $menu[2] }}</p></a>
@else<div class="pembukuan-akun-card"><div class="pembukuan-akun-icon">{{ $menu[1] }}</div><h3>{{ $menu[0] }}</h3><p>{{ $menu[2] }}</p><small>Belum tersedia</small></div>@endif
@endforeach
</div></div>
@endsection
