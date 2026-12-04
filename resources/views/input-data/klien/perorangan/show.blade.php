
@extends('layouts.app')

@section('title', 'Detail Klien Perorangan')

@section('content')

<div class="mx-auto max-w-7xl space-y-6 pb-10">

    {{-- HEADER HALAMAN --}}
    <x-page-header
        title="Detail Klien Perorangan"
        description="Informasi lengkap identitas, alamat, kontak, dan dokumen klien perorangan."
        :back-url="route('input-data.klien-perorangan')"
        back-label="Kembali ke Klien Perorangan"
    />

    {{-- TOMBOL AKSI --}}
    <div class="flex flex-wrap items-center justify-end gap-3">

        <a href="{{ route('input-data.klien-perorangan.print', $client) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center justify-center gap-2
                  rounded-xl bg-slate-800 px-5 py-3
                  text-sm font-semibold text-white shadow-sm
                  transition hover:bg-slate-900">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18" height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M6 9V2h12v7"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>

            Preview & Cetak
        </a>

        <a href="{{ route('input-data.klien-perorangan.edit', $client) }}"
           class="inline-flex items-center justify-center
                  rounded-xl bg-indigo-600 px-5 py-3
                  text-sm font-semibold text-white shadow-sm
                  transition hover:bg-indigo-700">

            Edit Klien
        </a>

    </div>

    {{-- PROFIL KLIEN --}}
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <div class="flex flex-wrap items-center gap-5">

            <div class="flex h-20 w-20 shrink-0
                        items-center justify-center
                        rounded-2xl bg-indigo-100
                        text-3xl font-bold text-indigo-700">

                {{ mb_strtoupper(mb_substr($client->nama ?? '', 0, 1)) }}

            </div>

            <div class="min-w-0 flex-1">

                <h2 class="break-words text-2xl font-bold text-slate-900">
                    {{ $client->nama }}
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Klien Perorangan
                </p>

                <div class="mt-3">
                    <span class="inline-flex rounded-full
                                 bg-indigo-50 px-3 py-1
                                 text-xs font-semibold text-indigo-700">
                        Data Klien Terdaftar
                    </span>
                </div>

            </div>

        </div>

    </div>

    {{-- 01. IDENTITAS KLIEN --}}
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <h3 class="mb-5 border-b border-slate-100 pb-4
                   text-lg font-bold text-slate-900">
            01. Identitas Klien
        </h3>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            @foreach ([
                'Nama Lengkap' => $client->nama,
                'Tempat Lahir' => $client->tempat_lahir,
                'Tanggal Lahir' => $client->tanggal_lahir
                    ? $client->tanggal_lahir->format('d-m-Y')
                    : null,
                'Warga Negara' => $client->warga_negara,
                'Pekerjaan' => $client->pekerjaan,
            ] as $label => $value)

                <div class="min-w-0">

                    <p class="text-xs font-medium text-slate-500">
                        {{ $label }}
                    </p>

                    <p class="mt-1 break-words font-semibold text-slate-800">
                        {{ $value ?: '-' }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

    {{-- 02. ALAMAT KLIEN --}}
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <h3 class="mb-5 border-b border-slate-100 pb-4
                   text-lg font-bold text-slate-900">
            02. Alamat Klien
        </h3>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            @foreach ([
                'Provinsi' => $client->province?->name,
                'Kabupaten/Kota' => $client->regency?->name,
                'Kecamatan' => $client->district?->name,
                'Desa/Kelurahan' => $client->village?->name,
                'Jalan / Alamat Lengkap' => $client->jalan,
                'RT / RW' => ($client->rt ?: '-') . ' / ' . ($client->rw ?: '-'),
                'Kode Pos' => $client->kode_pos,
            ] as $label => $value)

                <div class="min-w-0">

                    <p class="text-xs font-medium text-slate-500">
                        {{ $label }}
                    </p>

                    <p class="mt-1 break-words font-semibold text-slate-800">
                        {{ $value ?: '-' }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

    {{-- 03. IDENTITAS ADMINISTRASI & KONTAK --}}
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <h3 class="mb-5 border-b border-slate-100 pb-4
                   text-lg font-bold text-slate-900">
            03. Identitas Administrasi & Kontak
        </h3>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            @foreach ([
                'NIK / KTP' => $client->nik,
                'NPWP' => $client->npwp,
                'Email' => $client->email,
                'Nomor HP' => $client->no_hp,
            ] as $label => $value)

                <div class="min-w-0">

                    <p class="text-xs font-medium text-slate-500">
                        {{ $label }}
                    </p>

                    <p class="mt-1 break-words font-semibold text-slate-800">
                        {{ $value ?: '-' }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

    {{-- 04. DOKUMEN KLIEN --}}
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <h3 class="mb-5 border-b border-slate-100 pb-4
                   text-lg font-bold text-slate-900">
            04. Dokumen Klien
        </h3>

        <div class="rounded-xl border border-slate-200 p-5">

            <p class="font-semibold text-slate-800">
                Dokumen Identitas Klien
            </p>

            @if ($client->dokumen_path)

                <p class="mt-2 text-sm text-emerald-700">
                    Dokumen telah diunggah.
                </p>

                <a href="{{ route('input-data.klien-perorangan.document', $client) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="mt-4 inline-flex items-center gap-2
                          rounded-lg bg-indigo-50 px-4 py-2
                          text-sm font-semibold text-indigo-700
                          transition hover:bg-indigo-100">

                    Lihat Dokumen Klien

                </a>

            @else

                <p class="mt-2 text-sm text-slate-500">
                    Belum ada dokumen yang diunggah.
                </p>

            @endif

        </div>

    </div>

    {{-- FOOTER --}}
    <div class="flex items-center justify-start border-t
                border-slate-200 pt-6">

        <a href="{{ route('input-data.klien-perorangan') }}"
           class="inline-flex items-center justify-center
                  rounded-xl border border-slate-300
                  bg-white px-5 py-3 text-sm
                  font-semibold text-slate-700
                  transition hover:bg-slate-50">

            &larr; Kembali ke Daftar Klien

        </a>

    </div>

</div>

@endsection
