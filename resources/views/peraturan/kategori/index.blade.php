@extends('layouts.app')
@section('title', 'Kategori Peraturan')
@section('page-title', 'Kategori Peraturan')
@section('content')
<div class="en-home en-reference-peraturan">
<section class="en-home-card"><div class="en-home-heading"><h3>Kelola Kategori Peraturan</h3><a href="{{ route('peraturan') }}">Kembali ke Peraturan</a><a class="pk-button" href="{{ route('peraturan.kategori.create') }}">+ Tambah Kategori</a></div>
@if(session('success'))<p class="pk-success" role="status">{{ session('success') }}</p>@endif
<div class="pk-scroll"><table class="pk-table"><thead><tr><th>No.</th><th>Kategori</th><th>Deskripsi</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($kategori as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->nama }}</td><td>{{ $item->deskripsi }}</td><td>{{ $item->urutan }}</td><td>{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td><td><a href="{{ route('peraturan.kategori.edit',$item) }}">Edit</a></td></tr>@empty<tr><td colspan="6">Belum ada kategori.</td></tr>@endforelse
</tbody></table></div></section></div>@endsection
