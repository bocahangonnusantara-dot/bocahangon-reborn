
@extends('layouts.app')

@section('title', $judul)
@section('page-title', $judul)

@section('content')

<div class="welcome-card">

    <p>
        <a href="{{ route('input-data') }}">
            ← Kembali ke Input Data
        </a>
    </p>

    <h2>{{ $judul }}</h2>

    <p>
        Halaman pengelolaan data {{ $judul }}
        eNotarius.
    </p>

    <p>
        Formulir, tabel data, dan fitur pengelolaan
        akan dibuat pada tahap berikutnya.
    </p>

</div>

@endsection
