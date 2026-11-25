
@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')

<div class="mx-auto max-w-7xl space-y-6 pb-10">

    {{-- HEADER DETAIL KARYAWAN --}}
    <x-page-header
        title="Detail Karyawan"
        description="Informasi lengkap profil dan kepegawaian karyawan kantor Notaris & PPAT."
        :back-url="route('input-data.karyawan')"
        back-label="Kembali ke Manajemen Karyawan"
    />

    {{-- TOMBOL AKSI --}}
    <div class="flex flex-wrap items-center justify-end gap-3">

        {{-- PREVIEW & CETAK --}}
        <a href="{{ route('input-data.karyawan.print', $employee) }}"
           target="_blank"
           rel="noopener"
           class="inline-flex items-center justify-center
                  gap-2 rounded-xl bg-slate-800 px-5 py-3
                  text-sm font-semibold text-white
                  shadow-sm transition hover:bg-slate-900">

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

        {{-- EDIT KARYAWAN --}}
        <a href="{{ route('input-data.karyawan.edit', $employee) }}"
           class="inline-flex items-center justify-center
                  gap-2 rounded-xl bg-indigo-600 px-5 py-3
                  text-sm font-semibold text-white
                  shadow-sm transition hover:bg-indigo-700">

            Edit Karyawan
        </a>

    </div>

    {{-- Bagian notifikasi dan seluruh data karyawan
         dilanjutkan di bawah ini --}}


{{-- NOTIFIKASI BERHASIL --}}
@if (session('success'))
    <div class="rounded-xl border border-emerald-200
                bg-emerald-50 px-5 py-4
                text-sm font-medium text-emerald-700">
        {{ session('success') }}
    </div>
@endif


    {{-- PROFIL --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="flex flex-wrap items-center gap-5">

            <div class="flex h-20 w-20 items-center justify-center
                        rounded-2xl bg-indigo-100 text-3xl
                        font-bold text-indigo-700">
                {{ mb_strtoupper(mb_substr($employee->nama, 0, 1)) }}
            </div>

            <div class="flex-1">
                <h2 class="text-2xl font-bold text-slate-900">
                    {{ $employee->nama }}
                </h2>

                <p class="mt-1 text-slate-500">
                    {{ $employee->jabatan ?? 'Jabatan belum diisi' }}
                </p>

                <div class="mt-3">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        {{ $employee->status === 'Aktif'
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'bg-rose-50 text-rose-700' }}">
                        {{ $employee->status }}
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- IDENTITAS --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Identitas Pribadi
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            @foreach ([
                'Nama Lengkap' => $employee->nama,
                'Tempat Lahir' => $employee->tempat_lahir,
                'Tanggal Lahir' => $employee->tanggal_lahir?->format('d-m-Y'),
                'Kewarganegaraan' => $employee->kewarganegaraan,
                'Pekerjaan' => $employee->pekerjaan,
                'NIK' => $employee->nik,
                'NPWP' => $employee->npwp,
            ] as $label => $value)

                <div>
                    <p class="text-xs font-medium text-slate-500">
                        {{ $label }}
                    </p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $value ?: '-' }}
                    </p>
                </div>

            @endforeach

        </div>
    </div>

    {{-- ALAMAT --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Alamat Tempat Tinggal
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            @foreach ([
                'Provinsi' => $employee->province?->name,
                'Kabupaten/Kota' => $employee->regency?->name,
                'Kecamatan' => $employee->district?->name,
                'Desa/Kelurahan' => $employee->village?->name,
                'Jalan' => $employee->jalan,
                'RT' => $employee->rt,
                'RW' => $employee->rw,
                'Kode Pos' => $employee->kode_pos,
            ] as $label => $value)

                <div>
                    <p class="text-xs text-slate-500">{{ $label }}</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $value ?: '-' }}
                    </p>
                </div>

            @endforeach

        </div>
    </div>

    {{-- KONTAK --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Informasi Kontak
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <p class="text-xs text-slate-500">Nomor HP</p>
                <p class="mt-1 font-semibold">
                    {{ $employee->no_hp ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Email</p>
                <p class="mt-1 font-semibold">
                    {{ $employee->email ?: '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- KEPEGAWAIAN --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Informasi Kepegawaian
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            @foreach ([
                'Jabatan' => $employee->jabatan,
                'Tanggal Masuk' => $employee->tanggal_masuk?->format('d-m-Y'),
                'Tanggal Keluar' => $employee->tanggal_keluar?->format('d-m-Y'),
                'Status' => $employee->status,
                'Keterangan' => $employee->keterangan,
            ] as $label => $value)

                <div>
                    <p class="text-xs text-slate-500">{{ $label }}</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $value ?: '-' }}
                    </p>
                </div>

            @endforeach

        </div>
    </div>

    {{-- DOKUMEN --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="mb-5 text-lg font-bold text-slate-900">
            Dokumen Karyawan
        </h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            @foreach ([
                'Foto Karyawan' => $employee->foto,
                'Curriculum Vitae (CV)' => $employee->file_cv,
                'Dokumen KTP' => $employee->file_ktp,
                'Dokumen NPWP' => $employee->file_npwp,
            ] as $label => $path)

                <div class="rounded-xl border border-slate-200 p-4">
                    <p class="font-semibold text-slate-800">
                        {{ $label }}
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ $path ? 'Dokumen tersimpan' : 'Belum diunggah' }}
                    </p>
                </div>

            @endforeach

        </div>

        <p class="mt-4 text-xs text-slate-500">
            Akses melihat dan mengunduh dokumen akan diaktifkan
            melalui endpoint yang dilindungi autentikasi dan otorisasi.
        </p>
    </div>

</div>

@endsection
