
@php
    $menus = [
        [
            'label' => 'Beranda',
            'icon' => '🏠',
            'route' => 'beranda',
        ],
        [
            'label' => 'Input Data',
            'icon' => '🗂️',
            'route' => 'input-data',
        ],
        [
            'label' => 'Layanan',
            'icon' => '📑',
            'route' => 'layanan',
        ],
        [
            'label' => 'Order',
            'icon' => '📋',
            'route' => 'order',
        ],
        [
            'label' => 'Proses',
            'icon' => '⚙️',
            'route' => 'proses.index',
            'active' => 'proses.*',
        ],
        [
            'label' => 'Pendaftaran',
            'icon' => '📝',
            'route' => 'pendaftaran.index',
            'active' => 'pendaftaran.*',
        ],
        [
            'label' => 'Monitoring',
            'icon' => '📊',
            'route' => 'monitoring.index',
            'active' => 'monitoring.*',
        ],
        [
            'label' => 'Surat-Surat',
            'icon' => '✉️',
            'route' => 'surat-surat.index',
            'active' => 'surat-surat.*',
        ],
        [
            'label' => 'Pembukuan',
            'icon' => '📚',
            'route' => 'pembukuan.index',
            'active' => 'pembukuan.*',
        ],
        [
            'label' => 'Laporan Bulanan',
            'icon' => '📈',
            'route' => 'laporan-bulanan.index',
            'active' => 'laporan-bulanan.*',
        ],
        [
            'label' => 'Peraturan',
            'icon' => '⚖️',
            'route' => 'peraturan.index',
            'active' => 'peraturan.*',
        ],
        [
            'label' => 'Link',
            'icon' => '🔗',
            'route' => 'link-instansi.index',
            'active' => 'link-instansi.*',
        ],
        [
            'label' => 'KBLI',
            'icon' => '🏢',
            'route' => 'kbli.index',
        ],
    ];
@endphp

<aside class="app-sidebar" id="appSidebar">

    <div class="sidebar-brand">
        <div class="brand-logo">EN</div>

        <div class="brand-info">
            <h2>eNotarius</h2>
            <p>Notaris & PPAT</p>
        </div>
    </div>

    <nav class="sidebar-navigation"
         aria-label="Navigasi utama">

        <div class="sidebar-section-title">
            MENU UTAMA
        </div>

        <ul class="sidebar-menu">

            @foreach ($menus as $menu)
                <li class="sidebar-menu-item">

                    <a
                        href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}"
                        class="sidebar-menu-link {{ request()->routeIs($menu['active'] ?? $menu['route']) ? 'active' : '' }}"
                        @if (!Route::has($menu['route']))
                            aria-disabled="true"
                            title="Halaman belum tersedia"
                        @endif
                    >
                        <span class="menu-icon">
                            {{ $menu['icon'] }}
                        </span>

                        <span class="menu-text">
                            {{ $menu['label'] }}
                        </span>
                    </a>

                </li>
            @endforeach

        </ul>

    </nav>

    <div class="sidebar-footer">
        <small>eNotarius &copy; {{ date('Y') }}</small>
    </div>

</aside>
