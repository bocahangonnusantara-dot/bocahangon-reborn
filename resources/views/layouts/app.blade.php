<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'eNotarius') - eNotarius</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@if (session('success'))
    <div
        id="global-notification"
        data-type="success"
        data-message="{{ session('success') }}"
        hidden
    ></div>
@elseif (session('error'))
    <div
        id="global-notification"
        data-type="error"
        data-message="{{ session('error') }}"
        hidden
    ></div>
@endif
<body>

    <div class="app-container">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        <div class="main-wrapper">

            {{-- Header --}}
            @include('partials.header')

            {{-- Konten Halaman --}}
            <main class="main-content {{ request()->routeIs('surat-surat.*') ? 'main-content-surat-surat' : '' }}">
                @if (request()->routeIs('surat-surat.*'))
                    @include('pages.surat-surat.partials.breadcrumb')
                @endif
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
