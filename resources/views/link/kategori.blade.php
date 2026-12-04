@extends('layouts.app')
@section('title', 'Link')
@section('page-title', 'Link')
@section('content')
<div class="en-home en-reference en-reference-link">
<section class="en-home-card"><div class="lk-tools"><h3>Kelola Kategori</h3><a href="{{ route('link') }}">Kembali</a></div>@foreach($errors->all() as $error)<p class="lk-error">{{ $error }}</p>@endforeach
<h4>Tambah Kategori</h4><form class="lk-form" method="POST" action="{{ route('link.kategori.store') }}">@csrf<label>Nama<input name="nama" required maxlength="150"></label><label>Deskripsi<input name="deskripsi" maxlength="1000"></label><label>Urutan<input type="number" name="urutan" value="0" min="0" max="9999" required></label><input type="hidden" name="aktif" value="1"><button>Simpan Kategori</button></form>
@foreach($kategori as $k)<article class="lk-item">@if($k->user_id === null)<div><strong>{{ $k->nama }}</strong><p>Kategori Umum</p></div>@else<form class="lk-form" method="POST" action="{{ route('link.kategori.update',$k->id) }}">@csrf @method('PUT')<label>Nama<input name="nama" required maxlength="150" value="{{ $k->nama }}"></label><label>Deskripsi<input name="deskripsi" maxlength="1000" value="{{ $k->deskripsi }}"></label><label>Urutan<input type="number" name="urutan" min="0" max="9999" value="{{ $k->urutan }}" required></label><label>Status<select name="aktif"><option value="1" @selected($k->aktif)>Aktif</option><option value="0" @selected(!$k->aktif)>Nonaktif</option></select></label><button>Simpan Perubahan</button></form>@endif</article>@endforeach</section>
</div>
@endsection
