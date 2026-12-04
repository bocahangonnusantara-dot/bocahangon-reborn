@extends('layouts.app')

@section('title', 'Tanda Terima Pendaftaran')
@section('page-title', 'Tanda Terima Pendaftaran')

@section('content')
<section class="pendaftaran-placeholder">
    <a class="pendaftaran-back-link" href="{{ route('pendaftaran.index') }}">← Kembali ke Pendaftaran</a>
    <h2>Tanda Terima Pendaftaran</h2>
    <p>Halaman pengelolaan tanda terima pendaftaran.</p>
    <p class="pendaftaran-placeholder-note">Kerangka halaman ini siap untuk dikembangkan.</p>
</section>
@endsection
