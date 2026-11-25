
@extends('layouts.app')

@section('title', $judul)

@section('page-title', $judul)

@section('content')

    <div class="welcome-card">

        <h2>{{ $judul }}</h2>

        <p>
            Selamat datang di modul {{ $judul }}
            eNotarius.
        </p>

        <p>
            Halaman ini sudah terhubung dengan
            navigasi utama.
        </p>

        <p>
            Fitur modul akan dikembangkan
            secara bertahap.
        </p>

    </div>

@endsection
