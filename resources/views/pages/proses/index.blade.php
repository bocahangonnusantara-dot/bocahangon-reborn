@extends('layouts.app')

@section('title', 'Proses')
@section('page-title', 'Proses')

@section('content')
@php
    $prosesPanel = request()->query('panel');
    $prosesPanel = is_string($prosesPanel) && in_array($prosesPanel, ['buat','detail','edit','lanjutkan','riwayat','laba-rugi','laba-rugi-detail'], true) ? $prosesPanel : null;
@endphp
@if($prosesPanel === 'laba-rugi')
    @include('pages.proses.laba-rugi-pekerjaan')
@elseif($prosesPanel === 'laba-rugi-detail')
    @include('pages.proses.laba-rugi-detail')
@elseif($prosesPanel)
    @include('pages.proses.navigasi-m9', ['prosesPanel' => $prosesPanel])
@else
@include('pages.operasional-dashboard-m9', ['opModule' => 'proses', 'opPart' => 'top'])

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
        <a class="proses-module-card" href="{{ route('proses.index', ['panel' => 'laba-rugi']) }}">
            <span class="proses-module-copy"><strong>Laba/Rugi Pekerjaan</strong><span>Buka analisis laba/rugi setiap Order.</span></span>
            <span class="proses-module-arrow" aria-hidden="true">&#8599;</span>
        </a>
    </nav>
</section>

@include('pages.proses.navigasi-m9', ['prosesPanel' => null])
@endif
@endsection
