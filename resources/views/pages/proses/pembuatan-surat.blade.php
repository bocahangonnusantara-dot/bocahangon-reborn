@extends('layouts.app')

@section('title', 'Pembuatan Surat')
@section('page-title', 'Pembuatan Surat')

@section('content')
<section class="proses-placeholder" aria-labelledby="proses-placeholder-title">
    <a class="proses-back-link" href="{{ route('proses.index') }}">← Kembali ke Menu Proses</a>
    <h2 id="proses-placeholder-title">Pembuatan Surat</h2>
    <p>Halaman pengelolaan pembuatan surat-surat layanan Notaris dan PPAT.</p>
    <p class="proses-placeholder-note">Kerangka halaman ini siap untuk dikembangkan.</p>
</section>
@endsection
