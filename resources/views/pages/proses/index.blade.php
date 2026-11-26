@extends('layouts.app')

@section('title', 'Proses')
@section('page-title', 'Proses')

@section('content')
<section class="proses-page" aria-labelledby="proses-page-title">
    <header class="proses-page-intro">
        <h2 id="proses-page-title" class="visually-hidden">Menu Proses</h2>
        <p>Pilih proses pekerjaan yang ingin dibuka.</p>
    </header>

    <nav class="proses-module-grid" aria-label="Daftar proses pekerjaan">
        @foreach ($modules as $module)
            <a class="proses-module-card" href="{{ route($module['route']) }}">
                <span class="proses-module-copy">
                    <strong>{{ $module['title'] }}</strong>
                    <span>{{ $module['description'] }}</span>
                </span>
                <span class="proses-module-arrow" aria-hidden="true">↗</span>
            </a>
        @endforeach
    </nav>
</section>
@endsection
