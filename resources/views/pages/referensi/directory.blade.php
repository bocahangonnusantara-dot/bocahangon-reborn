@extends('layouts.app')

@section('title', $title . ' - eNotarius')
@section('page-title', $title)

@section('content')
<div class="directory-page">
    <header class="directory-header">
        <div>
            <p class="directory-eyebrow">Referensi</p>
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>
        </div>
    </header>

    <form class="directory-search" method="get" action="{{ url()->current() }}">
        <label class="visually-hidden" for="directory-query">Cari {{ strtolower($title) }}</label>
        <input
            id="directory-query"
            type="search"
            name="q"
            value="{{ $query }}"
            placeholder="Cari nama, kategori, atau keterangan...">
        <button type="submit">Cari</button>
        @if ($query !== '')
            <a href="{{ url()->current() }}">Reset</a>
        @endif
    </form>

    <p class="directory-count" aria-live="polite">{{ $filteredLinks->count() }} tautan ditemukan</p>

    @if ($filteredLinks->isNotEmpty())
        <section class="directory-list" aria-label="Daftar {{ strtolower($title) }}">
            @foreach ($filteredLinks as $link)
                <article class="directory-item">
                    <div class="directory-item-copy">
                        <span class="directory-category">{{ $link['category'] }}</span>
                        <h2>{{ $link['name'] }}</h2>
                        <p>{{ $link['description'] }}</p>
                        <span class="directory-url">{{ parse_url($link['url'], PHP_URL_HOST) }}</span>
                    </div>
                    <a
                        class="directory-open"
                        href="{{ $link['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer">
                        <span>Buka situs</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </article>
            @endforeach
        </section>
    @else
        <div class="directory-empty">
            <h2>Tautan tidak ditemukan</h2>
            <p>Coba gunakan kata kunci yang berbeda.</p>
        </div>
    @endif
</div>
@endsection
