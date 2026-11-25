
@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')

@php
    $daftarKaryawan = $karyawan ?? collect();
    $total = $totalKaryawan ?? 0;
    $aktif = $karyawanAktif ?? 0;
    $tidakAktif = $karyawanTidakAktif ?? 0;
@endphp

<div class="mx-auto max-w-7xl space-y-7 pb-10">

    
{{-- HEADER --}}
<x-page-header
    title="Manajemen Karyawan"
    description="Kelola identitas, kepegawaian, dan dokumen karyawan kantor Notaris & PPAT."
    :back-url="url('/input-data')"
    back-label="Kembali ke Input Data"
/>

{{-- TOMBOL TAMBAH KARYAWAN --}}
<div class="flex justify-end">
    <a href="{{ route('input-data.karyawan.create') }}"
       class="inline-flex items-center justify-center gap-2
              rounded-xl bg-indigo-600 px-5 py-3
              text-sm font-semibold text-white
              shadow-sm transition hover:bg-indigo-700">
        <span class="text-xl leading-none">+</span>
        Tambah Karyawan
    </a>
</div>


    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        {{-- TOTAL --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Karyawan
                    </p>
                    <h2 class="mt-3 text-4xl font-bold text-slate-900">
                        {{ number_format($total, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Seluruh data karyawan
                    </p>
                </div>
                <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
            <div class="mt-5 h-1.5 rounded-full bg-indigo-100">
                <div class="h-1.5 w-full rounded-full bg-indigo-500"></div>
            </div>
        </div>

        {{-- AKTIF --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Aktif
                    </p>
                    <h2 class="mt-3 text-4xl font-bold text-emerald-600">
                        {{ number_format($aktif, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Sedang bekerja
                    </p>
                </div>
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 12l2 2 4-4M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-5 h-1.5 rounded-full bg-emerald-100">
                <div class="h-1.5 rounded-full bg-emerald-500"
                     style="width: {{ $total > 0 ? ($aktif / $total) * 100 : 0 }}%"></div>
            </div>
        </div>

        {{-- TIDAK AKTIF --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Tidak Aktif
                    </p>
                    <h2 class="mt-3 text-4xl font-bold text-rose-600">
                        {{ number_format($tidakAktif, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Tidak lagi aktif bekerja
                    </p>
                </div>
                <div class="rounded-xl bg-rose-50 p-3 text-rose-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M18 6 6 18M6 6l12 12M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-5 h-1.5 rounded-full bg-rose-100">
                <div class="h-1.5 rounded-full bg-rose-500"
                     style="width: {{ $total > 0 ? ($tidakAktif / $total) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- DAFTAR KARYAWAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5 md:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Daftar Karyawan
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi seluruh karyawan yang terdaftar.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-3 h-5 w-5 text-slate-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input
                            type="search"
                            id="cari-karyawan"
                            placeholder="Cari nama, NIK, jabatan..."
                            class="w-full rounded-xl border border-slate-200
                                   py-2.5 pl-10 pr-4 text-sm outline-none
                                   focus:border-indigo-500 focus:ring-2
                                   focus:ring-indigo-100 sm:w-72">
                    </div>

                    <select id="filter-status-karyawan"
                            class="rounded-xl border border-slate-200 bg-white
                                   px-4 py-2.5 text-sm text-slate-700
                                   focus:border-indigo-500 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="tidak aktif">Tidak Aktif</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">Karyawan</th>
                        <th class="px-5 py-4 font-semibold">Alamat</th>
                        <th class="px-5 py-4 font-semibold">Kabupaten/Kota</th>
                        <th class="px-5 py-4 font-semibold">Jabatan</th>
                        <th class="px-5 py-4 font-semibold">Masuk</th>
                        <th class="px-5 py-4 font-semibold">Keluar</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Keterangan</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabel-karyawan" class="divide-y divide-slate-100">

                    @forelse ($daftarKaryawan as $index => $item)
                        @php
                            $status = $item->status ?? 'Aktif';
                            $isAktif = strtolower($status) === 'aktif';
                            $nama = $item->nama ?? '-';
                            $inisial = mb_strtoupper(mb_substr($nama, 0, 1));
                        @endphp

                        <tr class="baris-karyawan transition hover:bg-indigo-50/40"
                            data-status="{{ strtolower($status) }}"
                            data-search="{{ strtolower($nama . ' ' . ($item->nik ?? '') . ' ' . ($item->jabatan ?? '')) }}">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $karyawan->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center
                                                justify-center rounded-full bg-indigo-100
                                                font-bold text-indigo-700">
                                        {{ $inisial }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $nama }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ $item->nik ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="max-w-[180px] truncate px-5 py-4 text-slate-600">
                                {{ $item->jalan ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->regency?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->jabatan ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_masuk ? \Illuminate\Support\Carbon::parse($item->tanggal_masuk)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_keluar ? \Illuminate\Support\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1
                                             text-xs font-semibold
                                             {{ $isAktif
                                                ? 'bg-emerald-50 text-emerald-700'
                                                : 'bg-rose-50 text-rose-700' }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="max-w-[180px] truncate px-5 py-4 text-slate-600">
                                {{ $item->keterangan ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
    <div class="flex items-center justify-center gap-2">

        {{-- DETAIL --}}
        <a href="{{ route('input-data.karyawan.show', $item->id) }}"
           title="Detail Karyawan"
           class="rounded-lg bg-blue-50 px-3 py-2
                  text-xs font-semibold text-blue-700
                  transition hover:bg-blue-100">
            Detail
        </a>

        {{-- EDIT --}}
        <a href="{{ route('input-data.karyawan.edit', $item->id) }}"
           title="Edit Karyawan"
           class="rounded-lg bg-amber-50 px-3 py-2
                  text-xs font-semibold text-amber-700
                  transition hover:bg-amber-100">
            Edit
        </a>
        {{-- HAPUS --}}
<form action="{{ route('input-data.karyawan.destroy', $item->id) }}"
      method="POST"
      data-confirm-delete
      data-item-name="{{ $item->nama }}">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="rounded-lg bg-red-50 px-3 py-2
                   text-xs font-semibold text-red-700
                   transition hover:bg-red-100">
        Hapus
    </button>
</form>

    </div>
</td>
                    @empty
                        <tr id="data-kosong">
                            <td colspan="10" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center
                                            justify-center rounded-2xl bg-indigo-50">
                                    <svg class="h-8 w-8 text-indigo-500"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.5">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                                    </svg>
                                </div>
                                <h3 class="mt-4 font-semibold text-slate-800">
                                    Belum ada data karyawan
                                </h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Mulai tambahkan karyawan pertama kantor Anda.
                                </p>
                                <a href="{{ route('input-data.karyawan.create') }}"
                                   class="mt-5 inline-flex rounded-lg bg-indigo-600
                                          px-5 py-2.5 text-sm font-semibold text-white
                                          hover:bg-indigo-700">
                                    + Tambah Karyawan
                                </a>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="hasil-kosong" class="hidden">
                        <td colspan="10" class="px-6 py-10 text-center text-slate-500">
                            Tidak ada karyawan yang sesuai dengan pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3
                    border-t border-slate-100 px-6 py-4">
            <p id="jumlah-ditampilkan" class="text-xs text-slate-500">
                Menampilkan {{ $daftarKaryawan->count() }} karyawan
            </p>
            <p class="text-xs text-slate-400">
                eNotarius — Manajemen Karyawan
            </p>
        </div>
    </div>
</div>
@if ($karyawan->hasPages())
    <div class="border-t border-slate-100 px-6 py-4">
        {{ $karyawan->links() }}
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pencarian = document.getElementById('cari-karyawan');
    const filterStatus = document.getElementById('filter-status-karyawan');
    const baris = document.querySelectorAll('.baris-karyawan');
    const hasilKosong = document.getElementById('hasil-kosong');
    const jumlah = document.getElementById('jumlah-ditampilkan');

    function filterKaryawan() {
        const kata = pencarian.value.trim().toLowerCase();
        const status = filterStatus.value;
        let terlihat = 0;

        baris.forEach(function (tr) {
            const cocokPencarian = tr.dataset.search.includes(kata);
            const cocokStatus = !status || tr.dataset.status === status;
            const tampil = cocokPencarian && cocokStatus;

            tr.classList.toggle('hidden', !tampil);

            if (tampil) terlihat++;
        });

        hasilKosong.classList.toggle(
            'hidden',
            terlihat > 0 || baris.length === 0
        );

        jumlah.textContent = 'Menampilkan ' + terlihat + ' karyawan';
    }

    pencarian.addEventListener('input', filterKaryawan);
    filterStatus.addEventListener('change', filterKaryawan);
});
</script>

@endsection
