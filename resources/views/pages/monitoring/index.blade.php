@extends('layouts.app')

@section('title', 'Monitoring')
@section('page-title', 'Monitoring')

@section('content')
<section class="monitoring-page">
    <header class="monitoring-page-intro">
        <p>Pilih modul monitoring yang ingin dibuka.</p>
    </header>

    <nav class="monitoring-module-grid" aria-label="Daftar modul monitoring">
        @foreach ($modules as $module)
            <a class="monitoring-module-card" href="{{ route($module['route']) }}">
                <span class="monitoring-module-copy">
                    <strong>{{ $module['title'] }}</strong>
                    <span>{{ $module['description'] }}</span>
                </span>
                <span class="monitoring-module-arrow" aria-hidden="true">↗</span>
            </a>
        @endforeach
    </nav>
</section>
@endsection
