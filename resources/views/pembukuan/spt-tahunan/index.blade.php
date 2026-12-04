@extends('layouts.app')
@section('page-title','SPT Tahunan')
@section('content')
<div class="spt-page">
<header class="spt-header"><div><h1>SPT Tahunan</h1><p>Pengelolaan SPT Tahunan Notaris &amp; PPAT</p></div><a class="spt-btn" href="{{ route('pembukuan') }}">← Kembali</a></header>
<div class="spt-stats">@foreach(['total'=>'Total SPT','draft'=>'Draft SPT','siap_lapor'=>'Siap Lapor','dilaporkan'=>'Sudah Dilaporkan'] as $key=>$label)<div class="spt-panel"><span>{{ $label }}</span><strong>{{ $counts[$key] }}</strong></div>@endforeach</div>
<section class="spt-panel"><div class="spt-header"><h2>Daftar SPT Tahunan</h2><button class="spt-btn spt-primary" type="button" onclick="document.getElementById('sptCreate').showModal()">+ Buat SPT</button></div>
@if($errors->any())
    <div id="sptNotifikasiError"
         role="alert"
         class="spt-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
<form class="spt-filter"
      method="GET"
      action="{{ route('pembukuan.spt-tahunan') }}">
      <label>Tahun Pajak<select name="tahun"><option value="">Semua Tahun</option>@for($y=now()->year;$y>=2022;$y--)<option value="{{ $y }}" @selected(($filter['tahun']??null)==$y)>{{ $y }}</option>@endfor</select></label><label>Status<select name="status"><option value="">Semua Status</option>@foreach(['draft'=>'Draft','siap_lapor'=>'Siap Lapor','dilaporkan'=>'Sudah Dilaporkan'] as $k=>$v)<option value="{{ $k }}" @selected(($filter['status']??null)===$k)>{{ $v }}</option>@endforeach</select></label><button class="spt-btn" type="submit">Tampilkan</button><a class="spt-btn" href="{{ route('pembukuan.spt-tahunan') }}">Reset</a></form>
@php $rp=static fn($v)=>$v===null?'—':'Rp '.number_format((float)$v,0,',','.'); @endphp
<div class="spt-scroll"><table><thead><tr>@foreach(['No.','Tahun Pajak','Jenis SPT','Metode','Penghasilan Bruto','PPh Terutang','Kredit Pajak','Kurang / Lebih Bayar','Status','Aksi'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead><tbody>@forelse($rows as $spt)<tr><td>{{ $rows->firstItem()+$loop->index }}</td><td>{{ $spt->tahun_pajak }}</td><td>{{ $spt->pembetulan ? 'Pembetulan '.$spt->pembetulan : 'Normal' }}</td><td>{{ $spt->metode==='nppn'?'NPPN':'Pembukuan' }}</td><td>{{ $rp($spt->bruto) }}</td><td>{{ $rp($spt->pph_terutang) }}</td><td>{{ $rp($spt->kredit_pajak) }}</td><td>{{ $rp($spt->selisih_pajak) }}</td><td>{{ ucfirst(str_replace('_',' ',$spt->status)) }}</td><td><a class="spt-btn" href="{{ route('pembukuan.spt-tahunan.show',$spt) }}">Detail</a> @if($spt->status==='draft')<a class="spt-btn" href="{{ route('pembukuan.spt-tahunan.edit',$spt) }}">Edit</a>@endif</td></tr>@empty<tr><td colspan="10" class="spt-empty">Belum ada data SPT Tahunan.</td></tr>@endforelse</tbody></table></div>{{ $rows->links() }}</section>
<dialog id="sptCreate" class="spt-dialog"><form method="POST" action="{{ route('pembukuan.spt-tahunan.store') }}">@csrf<h2>Buat SPT Tahunan</h2><p>Tentukan tahun pajak dan metode penghitungan.</p><label>Tahun Pajak<select name="tahun_pajak" required>@for($y=now()->year;$y>=2022;$y--)<option value="{{ $y }}" @selected(old('tahun_pajak',now()->year)==$y)>{{ $y }}</option>@endfor</select></label><label>Jenis SPT<input value="Normal" readonly></label><label>Metode Penghitungan<select name="metode" required><option value="nppn" @selected(old('metode','nppn')==='nppn')>NPPN</option><option value="pembukuan" @selected(old('metode')==='pembukuan')>Pembukuan</option></select></label><p>Pemilihan metode masih berupa draft. Kelayakan NPPN diperiksa pada tahap perhitungan.</p><div class="spt-filter"><button class="spt-btn" type="button" onclick="this.closest('dialog').close()">Batal</button><button class="spt-btn spt-primary" type="submit">Lanjutkan</button></div></form></dialog>
</div>
@endsection
