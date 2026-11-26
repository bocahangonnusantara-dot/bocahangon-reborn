@extends('layouts.app')

@section('title', 'Master KBLI 2025 - eNotarius')
@section('page-title', 'Master KBLI 2025')

@section('content')
<div class="kbli-page">
    <header class="kbli-header">
        <div class="kbli-header-copy">
            <p class="kbli-eyebrow">Sistem eNotarius / Master Data</p>
            <h1>Klasifikasi Baku Lapangan Usaha Indonesia (KBLI)</h1>
            <p class="kbli-subtitle">Telusuri kode, klasifikasi, dan uraian kegiatan usaha untuk memahami bidang usaha serta kebutuhan perizinan secara lebih cepat.</p>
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

    @if ($selected)
        @php($selectedCategory = strtoupper(substr((string) ($selected['category'] ?? ''), 0, 1)))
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

        <article class="kbli-detail">
            <div class="kbli-detail-meta">
                <span class="kbli-detail-badge">KBLI {{ $selected['category'] ?? '-' }}</span>
                <span class="kbli-detail-badge">Kode {{ $selected['code'] ?? '' }}</span>
            </div>
            <div class="kbli-detail-content">
                <h2>{{ $selected['title'] ?? 'Judul KBLI belum tersedia' }}</h2>

                @if (!empty($selected['scope']))
                    <section class="kbli-description-section is-included">
                        <h3>Kelompok ini mencakup</h3>
                        <div class="kbli-description">{!! nl2br(e($selected['scope'])) !!}</div>
                    </section>
                @endif

                @if (!empty($selected['exclusions']))
                    <section class="kbli-description-section is-excluded">
                        <h3>Kelompok ini tidak mencakup</h3>
                        <div class="kbli-description">{!! nl2br(e($selected['exclusions'])) !!}</div>
                    </section>
                @endif

                @if (empty($selected['scope']) && empty($selected['exclusions']) && !empty($selected['description']))
                    <section class="kbli-description-section is-general">
                        <h3>Uraian</h3>
                        <div class="kbli-description">{!! nl2br(e($selected['description'])) !!}</div>
                    </section>
                @endif

                @if (!empty($selected['conversion_2020']))
                    <section class="kbli-description-section is-reference">
                        <h3>Padanan KBLI 2020</h3>
                        <div class="kbli-description">{{ $selected['conversion_2020'] }}</div>
                    </section>
                @endif

                @if (!empty($selected['source_url']) && parse_url($selected['source_url'], PHP_URL_SCHEME) === 'https')
                    <p class="kbli-detail-source"><a href="{{ $selected['source_url'] }}" target="_blank" rel="noopener noreferrer">Lihat sumber data</a></p>
                @endif

            </div>
        </article>
    @else
        @if ($category !== '')
            <div class="kbli-toolbar">
                <form class="kbli-search" method="get" action="{{ route('kbli.index') }}">
                    <input type="hidden" name="kategori" value="{{ $category }}">
                    <label class="visually-hidden" for="kbli-category-search">Cari KBLI</label>
                    <div class="kbli-search-shell">
                        <span class="kbli-search-icon" aria-hidden="true"></span>
                        <input id="kbli-category-search" type="search" name="q" value="{{ $query }}" placeholder="Cari kode atau uraian kegiatan usaha...">
                    </div>
                    <button class="kbli-button kbli-button-primary" type="submit">Cari</button>
                    @if ($query !== '' || $category !== '')
                        <a class="kbli-button kbli-button-ghost" href="{{ route('kbli.index', ['kategori' => $category]) }}">Reset</a>
                    @endif
                </form>
            </div>

            <nav class="kbli-breadcrumb" aria-label="Breadcrumb">
                <div class="kbli-breadcrumb-shell">
                    <a class="kbli-breadcrumb-link" href="{{ route('kbli.index') }}">Semua kategori</a>
                    <span class="kbli-breadcrumb-separator" aria-hidden="true">&#8250;</span>
                    <span class="kbli-breadcrumb-current">Kategori {{ $category }} - {{ $categories[$category] }}</span>
                </div>
            </nav>

            <h2 class="kbli-section-title">Kategori {{ $category }} - {{ $categories[$category] }}</h2>
            <p class="kbli-count">Ditemukan <span data-kbli-result-count>{{ $filtered->count() }}</span> kode dalam kategori ini.</p>

            @if ($categoryRecords->isNotEmpty())
                <section class="kbli-list" aria-label="Daftar kode KBLI">
                    @foreach ($categoryRecords as $record)
                        <a class="kbli-row" data-kbli-code-search="{{ implode(' ', array_filter([$record['code'] ?? '', $record['title'] ?? '', $record['description'] ?? '', $record['scope'] ?? ''])) }}" @if ($query !== '' && ! $filtered->contains('code', $record['code'] ?? null)) hidden @endif href="{{ route('kbli.index', ['kode' => $record['code'] ?? '']) }}">
                            <span class="kbli-code">
                                <span class="kbli-code-label">Kode KBLI</span>
                                <span>{{ $record['code'] ?? '' }}</span>
                            </span>
                            <span class="kbli-row-content">
                                <span class="kbli-row-heading">
                                    <span class="kbli-row-title">{{ $record['title'] ?? 'Judul belum tersedia' }}</span>
                                    <span class="kbli-row-category">KBLI 2025</span>
                                </span>
                                <span class="kbli-row-description">{{ \Illuminate\Support\Str::limit($record['description'] ?? $record['scope'] ?? '', 150) }}</span>
                            </span>
                            <span class="kbli-arrow" aria-hidden="true"></span>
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
                    @php($visibleCategoryCount = collect($categories)->filter(fn ($name, $letter) => $query === '' || mb_stripos($letter . ' ' . $name, $query) !== false)->count())
                    <div class="kbli-overview-count">
                        <strong data-kbli-category-count>{{ $visibleCategoryCount }}</strong> kategori usaha
                        <span class="kbli-overview-filter-label" data-kbli-category-query @if ($query === '') hidden @endif>@if ($query !== '') hasil untuk &ldquo;{{ $query }}&rdquo; @endif</span>
                    </div>
                    <div class="kbli-overview-tools" role="group" aria-label="Pilihan tampilan kategori">
                        <button class="kbli-view-toggle is-active" type="button" data-view="list" aria-label="Tampilan daftar" aria-pressed="true" title="Tampilan daftar">
                            
                        </button>
                        <button class="kbli-view-toggle" type="button" data-view="grid" aria-label="Tampilan grid" aria-pressed="false" title="Tampilan grid">
                            
                        </button>
                    </div>
                </div>

                <form class="kbli-search kbli-overview-search" method="get" action="{{ route('kbli.index') }}">
                    <label class="visually-hidden" for="kbli-overview-search">Cari kategori KBLI</label>
                    <div class="kbli-search-shell">
                        <span class="kbli-search-icon" aria-hidden="true"></span>
                        <input id="kbli-overview-search" type="search" name="q" value="{{ $query }}" placeholder="Cari nama kategori atau huruf, misalnya pertanian atau A...">
                    </div>
                    <button class="kbli-button kbli-button-primary" type="submit">Cari kategori</button>
                    @if ($query !== '')
                        <a class="kbli-button kbli-button-ghost" href="{{ route('kbli.index') }}">Reset</a>
                    @endif
                </form>

                <div class="kbli-category-list" aria-label="Kategori KBLI 2025">
                    @foreach ($categories as $letter => $name)
                        <a class="kbli-category-row" data-kbli-category-letter="{{ strtolower($letter) }}" data-kbli-category-search="{{ strtolower($name) }}" @if ($query !== '' && mb_stripos($letter . ' ' . $name, $query) === false) hidden @endif href="{{ route('kbli.index', ['kategori' => $letter]) }}">
                            <span class="kbli-category-identity">
                                <span class="kbli-category-icon"></span>
                                <span class="kbli-category-letter">{{ $letter }}</span>
                            </span>
                            <span class="kbli-category-name">{{ $name }}</span>
                            <span class="kbli-category-action">
                                <span class="kbli-category-pill">KBLI 2025</span>
                                <span class="kbli-category-arrow" aria-hidden="true">&#8250;</span>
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

    <p class="kbli-footnote">
        Rujukan: <a href="https://oss.go.id/id/kbli" target="_blank" rel="noopener noreferrer">Direktori OSS</a>
        dan <a href="https://www.bps.go.id/id/publication/2025/12/24/a9b2f130776c7bea36008556/klasifikasi-baku-lapangan-usaha-indonesia-kbli-2025-.html" target="_blank" rel="noopener noreferrer">Publikasi KBLI 2025 BPS</a>.
        Verifikasi uraian dan persyaratan perizinan pada sumber resmi sebelum digunakan.
    </p>
</div>
@endsection


