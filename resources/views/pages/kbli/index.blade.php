@extends('layouts.app')

@section('title', 'Master KBLI 2025 - eNotarius')
@section('page-title', 'Master KBLI 2025')

@section('content')
@php
    $searchScope = in_array(request()->query('search_scope'), ['all', 'code', 'title', 'description', 'category'], true)
        ? request()->query('search_scope')
        : ($category === '' ? 'category' : 'all');
    if ($category !== '' && $searchScope === 'category') {
        $searchScope = 'all';
    }
    $scopeFiltered = $filtered->filter(function ($record) use ($searchScope, $query) {
        if (in_array($searchScope, ['all', 'category'], true) || $query === '') {
            return true;
        }

        $field = match ($searchScope) {
            'code' => implode(' ', [(string) ($record['sequence'] ?? ''), (string) ($record['code'] ?? '')]),
            'title' => $record['title'] ?? '',
            'description' => implode(' ', array_filter([$record['description'] ?? '', $record['scope'] ?? '', $record['exclusions'] ?? ''])),
        };

        return mb_stripos((string) $field, $query) !== false;
    })->values();
    $isGlobalCodeSearch = $category === '' && $query !== '' && $searchScope !== 'category';
@endphp

<div class="kbli-page">
    <header class="kbli-header">
        <div class="kbli-header-copy">
            <p class="kbli-eyebrow">Sistem eNotarius / Master Data</p>
            <h1>Pencarian KBLI</h1>
            <p class="kbli-subtitle">Temukan klasifikasi usaha berdasarkan kode, judul, atau uraian kegiatan.</p>
        </div>

        <div class="kbli-header-meta">
            <div class="kbli-record-badge" aria-label="Jumlah data KBLI">
                <strong>{{ number_format($recordCount ?? 0, 0, ',', '.') }}</strong>
                <span>kode KBLI</span>
            </div>
            <a class="kbli-button" href="https://oss.go.id/id/kbli" target="_blank" rel="noopener noreferrer">
                Direktori resmi <span aria-hidden="true">&#8599;</span>
            </a>
        </div>
    </header>

    @if (! $selected)
        <section class="kbli-search-panel" aria-label="Pencarian KBLI">
            <form class="kbli-search" method="get" action="{{ route('kbli.index') }}" data-kbli-search-form data-kbli-context="{{ $category !== '' || $isGlobalCodeSearch ? 'category' : 'catalog' }}">
                @if ($category !== '')
                    <input type="hidden" name="kategori" value="{{ $category }}">
                @endif
                <label class="visually-hidden" for="{{ $category !== '' ? 'kbli-category-search' : ($isGlobalCodeSearch ? 'kbli-global-search' : 'kbli-overview-search') }}">Cari KBLI</label>
                <div class="kbli-search-shell">
                    <span class="kbli-search-icon" aria-hidden="true"><i data-lucide="search"></i></span>
                    <input id="{{ $category !== '' ? 'kbli-category-search' : ($isGlobalCodeSearch ? 'kbli-global-search' : 'kbli-overview-search') }}" type="search" name="q" value="{{ $query }}" placeholder="{{ $category !== '' || $isGlobalCodeSearch ? 'Cari kode, nama kegiatan usaha, atau uraian...' : 'Cari nama kategori atau huruf...' }}" autocomplete="off">
                </div>
                @if ($category !== '' || $isGlobalCodeSearch)
                <div class="kbli-search-select">
                    <i data-lucide="sliders-horizontal" aria-hidden="true"></i>
                    <div class="kbli-search-select-copy">
                        <label for="kbli-search-scope">Cari berdasarkan</label>
                        <select id="kbli-search-scope" name="search_scope" aria-label="Cakupan pencarian">
                            <option value="all" @selected($searchScope === 'all')>Semua</option>
                            <option value="code" @selected($searchScope === 'code')>Kode KBLI</option>
                            <option value="title" @selected($searchScope === 'title')>Nama kegiatan usaha</option>
                            <option value="description" @selected($searchScope === 'description')>Uraian</option>
                        </select>
                    </div>
                </div>
                @else
                    <input type="hidden" name="search_scope" value="category">
                @endif
                <div class="kbli-version-badge" aria-label="Versi data KBLI">
                    <i data-lucide="calendar-days" aria-hidden="true"></i><span>KBLI 2025</span>
                </div>
            </form>
            <div class="kbli-active-filters" aria-label="Filter aktif">
                <span class="kbli-active-label" data-kbli-active-label @if ($query === '' && ($category === '' || $searchScope === 'all')) hidden @endif>Filter aktif</span>
                <span class="kbli-filter-chip" data-kbli-scope-chip @if ($category === '' || $searchScope === 'all') hidden @endif>{{ ['code' => 'Kode KBLI', 'title' => 'Nama kegiatan usaha', 'description' => 'Uraian'][$searchScope] ?? '' }}</span>
                <span class="kbli-filter-chip kbli-filter-query" data-kbli-query-chip @if ($query === '') hidden @endif>{{ $query }}</span>
                <a class="kbli-reset-link" data-kbli-reset href="{{ route('kbli.index', $category !== '' ? ['kategori' => $category] : []) }}" @if ($query === '' && ($category === '' || $searchScope === 'all')) hidden @endif>Reset</a>
            </div>
        </section>
    @endif

    @if ($selected)
        @php
            $selectedCategory = strtoupper(substr((string) ($selected['category'] ?? ''), 0, 1));
            $numericCode = preg_replace('/\D+/', '', (string) ($selected['code'] ?? ''));
            $classificationLevel = match (strlen($numericCode)) {
                2 => 'Golongan Pokok',
                3 => 'Golongan',
                4 => 'Subgolongan',
                5 => 'Kelompok',
                default => null,
            };
            $descriptionItems = static function ($value) {
                $text = trim((string) $value);
                if ($text === '') {
                    return collect();
                }

                $parts = preg_split('/(?<=;)\s*(?=-\s*)|\r?\n\s*(?=-\s*)/u', $text) ?: [$text];

                return collect($parts)
                    ->map(fn ($item) => trim((string) preg_replace('/^\s*[-\x{2013}]\s*/u', '', trim($item))))
                    ->filter(fn ($item) => $item !== '')
                    ->values();
            };
            $includedItems = $descriptionItems($selected['scope'] ?? '');
            $excludedItems = $descriptionItems($selected['exclusions'] ?? '');
            $generalDescription = $includedItems->isEmpty() && $excludedItems->isEmpty()
                ? (string) ($selected['description'] ?? '')
                : '';
        @endphp

        <nav class="kbli-breadcrumb" aria-label="Breadcrumb">
            <div class="kbli-breadcrumb-shell">
                <a class="kbli-breadcrumb-link" href="{{ route('kbli.index') }}">Semua kategori</a>
                <span class="kbli-breadcrumb-separator" aria-hidden="true">&#8250;</span>
                <a class="kbli-breadcrumb-link" href="{{ route('kbli.index', ['kategori' => $selectedCategory]) }}">
                    Kategori {{ $selectedCategory }}
                </a>
                <span class="kbli-breadcrumb-separator" aria-hidden="true">&#8250;</span>
                <span class="kbli-breadcrumb-current">Kode {{ $selected['code'] ?? '' }}</span>
            </div>
        </nav>

        <article class="kbli-detail-page">
            <header class="kbli-detail-identity">
                <div class="kbli-detail-code">
                    <span>KBLI 2025</span>
                    <strong>{{ $selected['code'] ?? '' }}</strong>
                </div>
                <div class="kbli-detail-heading">
                    <div class="kbli-detail-tags">
                        @if (!empty($selected['sequence']))
                            <span class="kbli-detail-sequence">Nomor urut {{ number_format($selected['sequence'], 0, ',', '.') }}</span>
                        @endif
                        @if ($classificationLevel)
                            <span class="kbli-detail-level"><i data-lucide="layers-3" aria-hidden="true"></i>{{ $classificationLevel }}</span>
                        @endif
                        @if (isset($categories[$selectedCategory]))
                            <a class="kbli-detail-category-link" href="{{ route('kbli.index', ['kategori' => $selectedCategory]) }}">Kategori {{ $selectedCategory }}</a>
                        @endif
                    </div>
                    <h2>{{ $selected['title'] ?? 'Judul KBLI belum tersedia' }}</h2>
                </div>
            </header>

            <div class="kbli-detail-layout">
                <div class="kbli-detail-main">
                    <section class="kbli-detail-panel kbli-description-panel" aria-labelledby="kbli-detail-description-title">
                        <div class="kbli-detail-panel-heading">
                            <span class="kbli-detail-panel-icon"><i data-lucide="file-text" aria-hidden="true"></i></span>
                            <h3 id="kbli-detail-description-title">Uraian</h3>
                        </div>

                        @if ($includedItems->isNotEmpty())
                            <section class="kbli-description-section is-included">
                                <h4>Kelompok ini mencakup</h4>
                                <ul class="kbli-description-list">
                                    @foreach ($includedItems as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($excludedItems->isNotEmpty())
                            <section class="kbli-description-section is-excluded">
                                <h4>Kelompok ini tidak mencakup</h4>
                                <ul class="kbli-description-list">
                                    @foreach ($excludedItems as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($generalDescription !== '')
                            <div class="kbli-description">{!! nl2br(e($generalDescription)) !!}</div>
                        @endif

                        @if (!empty($selected['conversion_2020']))
                            <section class="kbli-description-section is-reference">
                                <h4>Padanan KBLI 2020</h4>
                                <p class="kbli-description">{{ $selected['conversion_2020'] }}</p>
                            </section>
                        @endif
                    </section>
                </div>

                <aside class="kbli-detail-sidebar">
                    <section class="kbli-detail-panel" aria-labelledby="kbli-hierarchy-title">
                        <div class="kbli-detail-panel-heading">
                            <span class="kbli-detail-panel-icon"><i data-lucide="network" aria-hidden="true"></i></span>
                            <h3 id="kbli-hierarchy-title">Struktur klasifikasi</h3>
                        </div>
                        <ol class="kbli-hierarchy">
                            @if (isset($categories[$selectedCategory]))
                                <li>
                                    <a class="kbli-hierarchy-node" href="{{ route('kbli.index', ['kategori' => $selectedCategory]) }}">
                                        <span class="kbli-hierarchy-code">{{ $selectedCategory }}</span>
                                        <span class="kbli-hierarchy-copy">
                                            <span>Kategori</span>
                                            <strong>{{ $categories[$selectedCategory] }}</strong>
                                        </span>
                                    </a>
                                </li>
                            @endif
                            <li class="is-current">
                                <div class="kbli-hierarchy-node">
                                    <span class="kbli-hierarchy-code">{{ $selected['code'] ?? '' }}</span>
                                    <span class="kbli-hierarchy-copy">
                                        <span>{{ $classificationLevel ?? 'Kode KBLI' }}</span>
                                        <strong>{{ $selected['title'] ?? 'Judul KBLI belum tersedia' }}</strong>
                                    </span>
                                </div>
                            </li>
                        </ol>
                    </section>

                    <section class="kbli-detail-panel kbli-reference-panel" aria-labelledby="kbli-source-title">
                        <div class="kbli-detail-panel-heading">
                            <span class="kbli-detail-panel-icon"><i data-lucide="external-link" aria-hidden="true"></i></span>
                            <h3 id="kbli-source-title">Sumber dan referensi</h3>
                        </div>
                        <div class="kbli-reference-links">
                            @if (!empty($selected['source_url']) && parse_url($selected['source_url'], PHP_URL_SCHEME) === 'https')
                                <a href="{{ $selected['source_url'] }}" target="_blank" rel="noopener noreferrer">
                                    <span>Direktori resmi OSS</span>
                                    <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                                </a>
                            @endif
                            <a href="https://www.bps.go.id/id/publication/2025/12/24/a9b2f130776c7bea36008556/klasifikasi-baku-lapangan-usaha-indonesia-kbli-2025-.html" target="_blank" rel="noopener noreferrer">
                                <span>Publikasi KBLI 2025 BPS</span>
                                <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </section>
                </aside>
            </div>
        </article>
    @else
        @if ($category !== '' || $isGlobalCodeSearch)
            @if ($category !== '')
                <section class="kbli-category-row kbli-category-overview" data-kbli-category-letter="{{ strtolower($category) }}" aria-labelledby="kbli-category-title-{{ strtolower($category) }}">
                    <div class="kbli-category-identity kbli-category-overview-identity">
                        <span class="kbli-category-icon kbli-category-overview-icon" data-kbli-icon aria-hidden="true"></span>
                        <span class="kbli-category-letter kbli-category-overview-letter">{{ $category }}</span>
                    </div>
                    <div class="kbli-category-overview-copy">
                        <p class="kbli-category-overview-label">Kategori {{ $category }}</p>
                        <h2 id="kbli-category-title-{{ strtolower($category) }}">{{ $categories[$category] }}</h2>
                        <p class="kbli-category-overview-description">Klasifikasi kegiatan usaha dalam KBLI 2025.</p>
                    </div>
                    <div class="kbli-category-action kbli-category-overview-stat" aria-label="Jumlah kode dalam kategori">
                        <span class="kbli-category-overview-stat-label">Total kode KBLI</span>
                        <strong data-kbli-result-count>{{ $scopeFiltered->count() }}</strong>
                        <span class="kbli-category-overview-stat-caption">{{ $categoryRecords->count() }} kode terdaftar</span>
                    </div>
                </section>
            @else
                <div class="kbli-category-intro">
                    <div>
                        <p class="kbli-section-kicker">Hasil pencarian KBLI</p>
                        <h2 class="kbli-section-title">Kode KBLI ditemukan</h2>
                        <p class="kbli-count">Menampilkan <span data-kbli-result-count>{{ $scopeFiltered->count() }}</span> hasil pencarian.</p>
                    </div>
                </div>
            @endif

            @if ($categoryRecords->isNotEmpty())
                <div class="kbli-list-heading">
                    <h3 id="kbli-list-title">Daftar kegiatan usaha</h3>
                </div>
                <section class="kbli-list" aria-label="Daftar kode KBLI">
                    @foreach ($categoryRecords as $record)
                        <a class="kbli-row" data-kbli-code-search="{{ implode(' ', array_filter([$record['sequence'] ?? '', $record['code'] ?? '', $record['title'] ?? '', $record['description'] ?? '', $record['scope'] ?? '', $record['exclusions'] ?? ''])) }}" data-kbli-sequence="{{ $record['sequence'] ?? '' }}" data-kbli-code="{{ $record['code'] ?? '' }}" data-kbli-title="{{ $record['title'] ?? '' }}" data-kbli-description="{{ implode(' ', array_filter([$record['description'] ?? '', $record['scope'] ?? '', $record['exclusions'] ?? ''])) }}" @if ($query !== '' && ! $scopeFiltered->contains('code', $record['code'] ?? null)) hidden @endif href="{{ route('kbli.index', ['kode' => $record['code'] ?? '']) }}">
                            <span class="kbli-sequence" aria-label="Nomor urut {{ $record['sequence'] ?? '' }}">{{ number_format($record['sequence'] ?? 0, 0, ',', '.') }}</span>
                            <span class="kbli-code">
                                <span class="kbli-code-label">Kode KBLI</span>
                                <span>{{ $record['code'] ?? '' }}</span>
                            </span>
                            <span class="kbli-row-content">
                                <span class="kbli-row-heading">
                                    <span class="kbli-row-title">{{ $record['title'] ?? 'Judul belum tersedia' }}</span>
                                    <span class="kbli-row-category">KBLI 2025</span>
                                </span>
                            </span>
                            <span class="kbli-arrow" aria-hidden="true"><i data-lucide="chevron-right"></i></span>
                        </a>
                    @endforeach
                </section>
                <div class="kbli-empty" data-kbli-code-empty @if ($filtered->isNotEmpty()) hidden @endif>
                    <strong>Hasil pencarian tidak ditemukan.</strong>
                    <p>Coba ubah kata kunci pencarian untuk menemukan kode atau uraian yang sesuai.</p>
                </div>
            @else
                <div class="kbli-empty">
                    <strong>Hasil pencarian tidak ditemukan.</strong>
                    <p>Coba ubah kata kunci pencarian atau pilih kategori lain untuk menampilkan daftar KBLI yang sesuai.</p>
                    <a class="kbli-button" href="{{ route('kbli.index', ['kategori' => $category]) }}">Tampilkan semua kode</a>
                </div>
            @endif
        @else
            <div class="kbli-overview-shell">
                <div class="kbli-overview-toolbar">
                    @php($visibleCategoryCount = collect($categories)->filter(fn ($name, $letter) => $searchScope !== 'category' || $query === '' || mb_stripos($letter . ' ' . $name, $query) !== false)->count())
                    <div class="kbli-overview-count">
                        <strong data-kbli-category-count>{{ $visibleCategoryCount }}</strong> kategori usaha
                        <span class="kbli-overview-filter-label" data-kbli-category-query @if ($query === '') hidden @endif>@if ($query !== '') hasil untuk &ldquo;{{ $query }}&rdquo; @endif</span>
                    </div>
                    <div class="kbli-overview-tools" role="group" aria-label="Pilihan tampilan kategori">
                        <button class="kbli-view-toggle" type="button" data-view="list" aria-label="Tampilan daftar" aria-pressed="false" title="Tampilan daftar">
                            <i data-lucide="list" aria-hidden="true"></i>
                        </button>
                        <button class="kbli-view-toggle is-active" type="button" data-view="grid" aria-label="Tampilan grid" aria-pressed="true" title="Tampilan grid">
                            <i data-lucide="layout-grid" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="kbli-category-list is-grid" aria-label="Kategori KBLI 2025">
                    @foreach ($categories as $letter => $name)
                        <a class="kbli-category-row" data-kbli-category-letter="{{ strtolower($letter) }}" data-kbli-category-search="{{ strtolower($name) }}" @if ($searchScope === 'category' && $query !== '' && mb_stripos($letter . ' ' . $name, $query) === false) hidden @endif href="{{ route('kbli.index', ['kategori' => $letter]) }}">
                            <span class="kbli-category-identity">
                                <span class="kbli-category-icon" data-kbli-icon aria-hidden="true"></span>
                                <span class="kbli-category-letter">{{ $letter }}</span>
                            </span>
                            <span class="kbli-category-name">{{ $name }}</span>
                            <span class="kbli-category-action">
                                <span class="kbli-category-pill">KBLI 2025</span>
                                <span class="kbli-category-arrow" aria-hidden="true"><i data-lucide="arrow-up-right"></i></span>
                            </span>
                        </a>
                    @endforeach
                </div>
                <div class="kbli-empty" data-kbli-category-empty @if ($visibleCategoryCount > 0) hidden @endif>
                    <strong>Kategori tidak ditemukan.</strong>
                    <p>Coba kata kunci lain atau cari berdasarkan huruf kategori.</p>
                    <a class="kbli-button" href="{{ route('kbli.index') }}">Tampilkan semua kategori</a>
                </div>
            </div>
        @endif
    @endif

    @if (! $selected)
        <p class="kbli-footnote">
            Rujukan: <a href="https://oss.go.id/id/kbli" target="_blank" rel="noopener noreferrer">Direktori OSS</a>
            dan <a href="https://www.bps.go.id/id/publication/2025/12/24/a9b2f130776c7bea36008556/klasifikasi-baku-lapangan-usaha-indonesia-kbli-2025-.html" target="_blank" rel="noopener noreferrer">Publikasi KBLI 2025 BPS</a>.
            Verifikasi uraian dan persyaratan perizinan pada sumber resmi sebelum digunakan.
        </p>
    @endif
</div>
@endsection
