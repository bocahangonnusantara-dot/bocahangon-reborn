@extends('layouts.app')
@section('page-title','Pembayaran Slip Gaji')
@section('content')
<div class="sg-page"><header class="sg-head"><div><h1>Pembayaran Slip Gaji</h1><p>{{ $r->nomor_slip }}</p></div><a class="sg-btn" href="{{ route('pembukuan.slip-gaji.show',$r->id) }}">Kembali</a></header>
<section class="sg-panel"><h2>1. Informasi Slip Gaji</h2><div class="sg-fields"><div>Nama Karyawan<p>{{ $r->nama_karyawan }}</p></div><div>Periode<p>{{ \Carbon\Carbon::create($r->tahun,$r->bulan,1)->locale('id')->translatedFormat('F Y') }}</p></div><div>Status<p>Belum Dibayar</p></div></div><div class="sg-stats">@foreach(['Total Penghasilan'=>$r->bruto,'Total Potongan'=>$r->total_potongan,'Gaji Bersih'=>$r->neto] as $label=>$value)<div><span>{{ $label }}</span><strong>Rp {{ number_format($value,0,',','.') }}</strong></div>@endforeach</div></section>
<section class="sg-panel"><h2>2. Informasi Pembayaran</h2>
@foreach($errors->all() as $error)<p class="sg-error">{{ $error }}</p>@endforeach
@if(!empty($terperiksa))<p style="color:#15803d;font-weight:600">Validasi berhasil. Periksa kembali data sebelum menyimpan pembayaran.</p>@endif
<form id="sgBayarForm" data-neto="{{ $r->neto }}" method="POST" action="{{ route('pembukuan.slip-gaji.pembayaran.periksa',$r->id) }}">@csrf<input type="hidden" name="versi" value="{{ $versi }}">
<div class="sg-fields"><label>Tanggal Pembayaran<input type="date" name="tanggal" min="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" value="{{ old('tanggal',$d['tanggal']??now()->toDateString()) }}" required></label>
<label>Metode Pembayaran<select name="metode" required><option value="">Pilih metode</option>@foreach(['tunai'=>'Tunai','transfer_bank'=>'Transfer Bank'] as $key=>$label)<option value="{{ $key }}" @selected(old('metode',$d['metode']??'')===$key)>{{ $label }}</option>@endforeach</select></label>
<label>Akun Sumber Dana<select name="akun_id" required><option value="">Pilih Kas atau Bank</option>@foreach($akun as $a)<option value="{{ $a->id }}" @selected(old('akun_id',$d['akun_id']??'')==$a->id)>{{ $a->kode_akun }} - {{ $a->nama_akun }}</option>@endforeach</select></label></div>
<label style="margin-top:16px">Nomor Referensi Pembayaran<input name="referensi" maxlength="150" value="{{ old('referensi',$d['referensi']??'') }}"></label><label style="margin-top:16px">Keterangan<textarea name="keterangan" rows="3" maxlength="2000">{{ old('keterangan',$d['keterangan']??'') }}</textarea></label>
<p>Pembayaran dicatat pada tanggal hari ini. Jurnal dan pelunasan kasbon dibuat saat pembayaran disimpan.</p><div class="sg-actions"><a class="sg-btn" href="{{ route('pembukuan.slip-gaji.show',$r->id) }}">Batal</a><button type="submit" class="sg-btn sg-primary">Periksa Pembayaran</button>@if(!empty($terperiksa))<button type="submit" id="sgSimpanBayar" formaction="{{ route('pembukuan.slip-gaji.pembayaran.simpan',$r->id) }}" class="sg-btn sg-primary">Simpan Pembayaran</button>@endif</div></form></section></div>
@endsection
