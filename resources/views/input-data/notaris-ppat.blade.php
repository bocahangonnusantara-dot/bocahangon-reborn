
@extends('layouts.app')

@section('content')

@php
    $bagian = [
        'Identitas Pribadi',
        'Alamat Rumah',
        'Alamat Kantor',
        'SK Pengangkatan Notaris',
        'Berita Acara Sumpah Notaris',
        'Masa Jabatan dan Perpanjangan SK Notaris',
        'SK Notaris Pembuat Akta Koperasi (NPAK)',
        'SK Pengangkatan PPAT',
        'Berita Acara Sumpah PPAT',
        'Sertifikat Kegiatan',
        'Riwayat Pendidikan',
        'Pengalaman Kerja',
        'Riwayat Rekanan Bank/Lembaga Keuangan',
    ];

    $partials = [
        'identitas-pribadi',
        'alamat-rumah',
        'alamat-kantor',
        'sk-pengangkatan-notaris',
        'berita-acara-sumpah-notaris',
        'masa-jabatan-notaris',
        'sk-npak',
        'sk-pengangkatan-ppat',
        'berita-acara-sumpah-ppat',
        'sertifikat-kegiatan',
        'riwayat-pendidikan',
        'pengalaman-kerja',
        'riwayat-rekanan-bank',
    ];
@endphp

<div class="notaris-page">

    {{-- HEADER --}}
    <header class="notaris-heading">

        <a href="{{ url('/input-data') }}">
            &larr; Kembali ke Input Data
        </a>

        <h2>Data Notaris & PPAT</h2>

        <p>
            Pengelolaan identitas, pengangkatan,
            sertifikasi dan riwayat profesional.
        </p>

    </header>

    {{-- FORM UTAMA --}}
    <form
        id="form-notaris-ppat"
        method="POST"
        action="{{ route('notaris-ppat.simpan') }}"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="notaris-dashboard">

            
<div class="notaris-dashboard notaris-dashboard-full">

    {{-- NAVIGASI DROPDOWN --}}
    <div class="notaris-section-selector">

        <label for="notaris-pilih-bagian">
            Pilih Bagian Formulir
        </label>

        <select
            id="notaris-pilih-bagian"
            class="notaris-section-dropdown"
        >
            @foreach ($bagian as $index => $judul)
                <option value="{{ $index }}">
                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    — {{ $judul }}
                </option>
            @endforeach
        </select>

        <p class="notaris-section-hint">
            Pilih bagian untuk melihat atau memperbarui data.
        </p>

    </div>

    {{-- PANEL KANAN --}}
    <div class="notaris-dashboard-content">


                <div class="notaris-dashboard-header">

                    <small>
                        FORMULIR DATA NOTARIS & PPAT
                    </small>

                    <h3 id="notaris-active-title">
                        01 Identitas Pribadi
                    </h3>

                </div>

                {{-- FORMULIR 13 BAGIAN --}}
                <div class="notaris-accordion">

                    @foreach ($bagian as $index => $judul)

                        <details
                            id="notaris-section-{{ $index }}"
                            class="notaris-section"
                            {{ $index === 0 ? 'open' : '' }}
                            @if ($index !== 0) hidden @endif
                        >

                            <summary>
                                {{ $index + 1 }}. {{ $judul }}
                            </summary>

                            <div class="notaris-section-body">

                                @include(
                                    'input-data.notaris-ppat.' . $partials[$index]
                                )

                                {{-- SIMPAN PER BAGIAN --}}
                                @if ($index <= 8)

                                    <div class="mt-6 flex items-center justify-end gap-3 border-t pt-4">

                                        <span
                                            class="text-sm text-slate-500"
                                            data-status-bagian="{{ $index }}"
                                        ></span>

                                        <button
                                            type="button"
                                            class="btn-simpan-bagian rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                                            data-bagian="{{ $index }}"
                                        >
                                            Simpan {{ $judul }}
                                        </button>

                                    </div>

                                @endif

                            </div>

                        </details>

                    @endforeach

                </div>

                {{-- NAVIGASI SEBELUMNYA / SELANJUTNYA --}}
                <div class="notaris-dashboard-footer">

                    <button
                        type="button"
                        id="notaris-prev-section"
                        disabled
                    >
                        &larr; Sebelumnya
                    </button>

                    <button
                        type="button"
                        id="notaris-next-section"
                    >
                        Selanjutnya &rarr;
                    </button>

                </div>

            </div>

        </div>

        {{-- AKSI UTAMA --}}
        <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t pt-6">

            <a
                href="{{ url('/input-data/notaris-ppat/profile') }}"
                class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                Preview Profil & CV
            </a>

            <button
                type="submit"
                id="simpan-data-notaris"
                class="rounded-lg bg-blue-600 px-8 py-3 font-semibold text-white transition hover:bg-blue-700"
            >
                Simpan Data Notaris & PPAT
            </button>

        </div>

        <div
            id="pesan-simpan-notaris"
            class="mt-4 hidden rounded-lg p-4"
            role="status"
            aria-live="polite"
        ></div>

        @if (session('success'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('profile'))
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                {{ $errors->first('profile') }}
            </div>
        @endif

    </form>

</div>

{{-- DATA PROFIL DARI DATABASE --}}
<script id="notaris-profile-data" type="application/json">
{!! json_encode(
    $profile?->toArray() ?? [],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) !!}
</script>

@endsection
