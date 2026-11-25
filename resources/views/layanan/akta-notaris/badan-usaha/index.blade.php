
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page badan-usaha-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan/akta-notaris') }}">
            ← Kembali ke Akta Notaris
        </a>

        <h1>Badan Usaha</h1>

        <p>
            Pilih jenis badan usaha untuk melihat
            daftar layanan akta Notaris.
        </p>

    </div>

    <div class="layanan-grid badan-usaha-grid">

        @forelse ($badanUsaha as $item)

            @php
                $slug = match ($item->id) {
                    33 => 'cv',
                    34 => 'firma',
                    35 => 'persekutuan-perdata',
                    default => null,
                };

                $icon = match ($item->id) {
                    33 => '🏢',
                    34 => '🏛️',
                    35 => '🤝',
                    default => '📄',
                };
            @endphp

            @if ($slug)

                <a
                    href="{{ url('/layanan/akta-notaris/badan-usaha/' . $slug) }}"
                    class="layanan-card badan-usaha-card"
                >

                    <div class="layanan-icon">
                        {{ $icon }}
                    </div>

                    <h3>{{ $item->nama }}</h3>

                    <p>
                        Pendirian, perubahan, dan pembubaran
                        {{ $item->nama }}.
                    </p>

                </a>

            @endif

        @empty

            <p>Belum ada kategori Badan Usaha.</p>

        @endforelse

    </div>

</div>

@endsection
