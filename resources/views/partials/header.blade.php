
<header class="app-header">

    <div class="header-left">
        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Buka atau tutup sidebar"
            aria-expanded="true"
        >
            ☰
        </button>

        <div class="header-title">

    
@php
    if (request()->is('input-data', 'input-data/*')) {
        $pageTitle = 'Input Data';
    } elseif (request()->is('layanan', 'layanan/*')) {
        $pageTitle = 'Layanan';
    } else {
        $pageTitle = trim($__env->yieldContent('page-title', 'Beranda'));
    }
@endphp


    <h1>{{ $pageTitle }}</h1>

    <p>Sistem Manajemen Kantor Notaris & PPAT</p>

</div>
    </div>

    <div class="header-right">

        <div class="header-notification">
            <button
                type="button"
                class="notification-button"
                aria-label="Notifikasi"
                title="Notifikasi"
                disabled
            >
                🔔
            </button>
        </div>

        
<div class="header-user">

    {{-- Avatar Pengguna --}}
    <div class="user-avatar">
        EN
    </div>

    {{-- Informasi Pengguna --}}
    <div class="user-info">
        <span class="user-name">
            {{ auth()->user()->name }}
        </span>

        <small>eNotarius</small>
    </div>

    {{-- Tombol Logout --}}
    <form method="POST"
          action="{{ route('logout') }}"
          class="ml-4">
        @csrf

        <button
            type="submit"
            class="rounded-lg border border-red-200
                   px-3 py-2 text-sm font-medium
                   text-red-600 hover:bg-red-50
                   transition"
        >
            Logout
        </button>
    </form>

</div>


    </div>

</header>
