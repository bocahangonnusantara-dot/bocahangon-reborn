@extends('layouts.app')
@section('page-title', $judul)
@section('content')
@php($formatRp = fn($n) => preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', explode('.', (string)$n)[0]).(isset(explode('.', (string)$n)[1]) && explode('.', (string)$n)[1] !== '00' ? ','.explode('.', (string)$n)[1] : ''))
<div class="transaksi-page">
@if($errors->any())<div role="alert" class="trx-batal-error">{{ $errors->first() }}</div>@endif
 <div class="transaksi-header"><div><div class="transaksi-breadcrumb">Pembukuan / Transaksi</div><h1>{{ $judul }}</h1><p>Daftar pencatatan transaksi kantor.</p></div><a class="transaksi-btn-kembali" href="{{ route('pembukuan.transaksi') }}">&larr; Kembali</a></div>
 <div class="transaksi-panel"><div class="transaksi-section-header"><div><h2>Total nominal transaksi aktif</h2><p>{{ $jumlah }} transaksi sesuai pencarian</p></div><strong>Rp {{ $formatRp($total) }}</strong></div></div>
 <div class="transaksi-panel"><div class="transaksi-section-header"><h2>Daftar {{ $judul }}</h2><a class="transaksi-btn-tambah" href="{{ route($basis.'.create') }}">+ Tambah</a></div>
 <form method="GET" class="trx-search"><input name="pencarian" value="{{ request('pencarian') }}" placeholder="Nomor, uraian atau pihak"><button class="transaksi-btn-cari">Cari</button><a class="transaksi-btn-reset" href="{{ route($basis) }}">Reset</a></form>
 <div class="transaksi-table-wrapper"><table class="transaksi-table"><thead><tr><th>Nomor</th><th>Tanggal</th><th>Pihak / Uraian</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
 @forelse($daftar as $item)<tr><td>{{ $item->nomor_transaksi }}</td><td>{{ $item->tanggal_transaksi->format('d-m-Y') }}</td><td>{{ $item->nama_pihak }}<div>{{ $item->uraian }}</div></td><td>Rp {{ $formatRp($item->total_nominal) }}</td><td>{{ $item->transaksi_asal_id ? 'Jurnal pembalik' : ($item->status === 'dibalik' ? 'Dibatalkan' : 'Aktif') }}</td><td><a class="transaksi-btn-detail" href="{{ route($basis.'.show',$item->id) }}">Detail</a>
@if($item->status === 'aktif' && !$item->transaksi_asal_id && $item->sumber_pencatatan === 'manual' && $item->jenis_transaksi !== 'modal_awal')
<form method="POST" action="{{ route($basis.'.batalkan', $item->id) }}" class="trx-batal-form">
    @csrf
    <input type="hidden" name="alasan">
    <button type="submit" class="trx-btn-batal">Batalkan</button>
</form>
@endif</td></tr>@empty<tr><td colspan="6">Belum ada transaksi.</td></tr>@endforelse
 </tbody></table></div>{{ $daftar->links() }}</div>
</div>
@endsection