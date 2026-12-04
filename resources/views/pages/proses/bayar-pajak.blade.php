@extends('layouts.app')

@section('title', 'Bayar Pajak')
@section('page-title', 'Bayar Pajak')

@section('content')
<section class="proses-placeholder" aria-labelledby="proses-placeholder-title">
    <a class="proses-back-link" href="{{ route('proses.index') }}">← Kembali ke Menu Proses</a>
    <h2 id="proses-placeholder-title">Bayar Pajak</h2>
    <p>Halaman pengelolaan pembayaran pajak layanan Notaris dan PPAT.</p>
    <p class="proses-placeholder-note">Kerangka halaman ini siap untuk dikembangkan.</p>
</section>
@endsection
