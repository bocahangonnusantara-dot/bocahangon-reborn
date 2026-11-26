@extends('layouts.app')

@section('title', 'Pendaftaran')
@section('page-title', 'Pendaftaran')

@section('content')
<section class="pendaftaran-page">
    <header class="pendaftaran-page-intro">
        <p>Pilih modul pendaftaran yang ingin dibuka.</p>
    </header>

    <nav class="pendaftaran-module-grid" aria-label="Daftar modul pendaftaran">
        @foreach ($modules as $module)
            <a class="pendaftaran-module-card" href="{{ route($module['route']) }}">
                <span class="pendaftaran-module-copy">
                    <strong>{{ $module['title'] }}</strong>
                    <span>{{ $module['description'] }}</span>
                </span>
                <span class="pendaftaran-module-arrow" aria-hidden="true">↗</span>
            </a>
        @endforeach
    </nav>
</section>
@endsection
