@extends('layouts.app')

@section('title', 'Minuta Akta')
@section('page-title', 'Minuta Akta')

@section('content')
<section class="proses-placeholder" aria-labelledby="proses-placeholder-title">
    <a class="proses-back-link" href="{{ route('proses.index') }}">← Kembali ke Menu Proses</a>
    <h2 id="proses-placeholder-title">Minuta Akta</h2>
    <p>Halaman pengelolaan minuta akta Notaris.</p>
    <p class="proses-placeholder-note">Kerangka halaman ini siap untuk dikembangkan.</p>
</section>
@endsection
