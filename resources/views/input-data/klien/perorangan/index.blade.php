
@extends('layouts.app')

@section('content')

<div class="mx-auto max-w-7xl space-y-6 pb-10 client-page">

    
{{-- HEADER KLIEN PERORANGAN --}}
<x-page-header
    title="Klien Perorangan"
    description="Pengelolaan identitas, dokumen, dan daftar klien perorangan."
    :back-url="route('input-data')"
    back-label="Kembali ke Input Data"
/>

{{-- TOMBOL TAMBAH KLIEN --}}
<div class="flex flex-wrap items-center justify-end gap-3">

    <a href="{{ route('input-data.klien-perorangan.create') }}"
       class="inline-flex items-center justify-center
              gap-2 rounded-xl bg-indigo-600 px-5 py-3
              text-sm font-semibold text-white
              shadow-sm transition hover:bg-indigo-700">

        <span class="text-xl leading-none">+</span>
        Tambah Klien

    </a>

</div>


    <div class="client-stat-grid">

        <div class="client-stat-card">
            <span>Total Klien Perorangan</span>
            <strong>{{ $totalClients }}</strong>
            <small>Seluruh klien yang terdaftar</small>
        </div>

        <div class="client-stat-card">
            <span>Klien Terbaru</span>
            <strong>{{ $newClients }}</strong>
            <small>Ditambahkan bulan ini</small>
        </div>

    </div>

    <div class="client-table-card">

        <div class="client-table-heading">
            <div>
                <h3>Daftar Klien Perorangan</h3>
                <p>Cari dan kelola data klien.</p>
            </div>
        </div>

        {{-- PENCARIAN DAN FILTER WILAYAH --}}
        <form method="GET"
              action="{{ route('input-data.klien-perorangan') }}"
              class="client-filter-form">

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, alamat, NIK, No. HP..."
            >

            <select name="regency_id">
                <option value="">
                    Semua Kabupaten/Kota
                </option>

                @foreach ($regencies as $regency)
                    <option
                        value="{{ $regency->id }}"
                        @selected(
                            (string) request('regency_id') ===
                            (string) $regency->id
                        )
                    >
                        {{ $regency->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Cari</button>

            <a href="{{ route('input-data.klien-perorangan') }}"
               class="client-filter-reset">
                Reset
            </a>
        </form>

        {{-- TABEL DAFTAR KLIEN --}}
        <div class="client-table-wrapper">

            <table class="client-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Kabupaten/Kota</th>
                        <th>NIK</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td>
                                {{ $clients->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $client->nama }}</td>

                            <td>{{ $client->jalan ?: '-' }}</td>

                            <td>
                                {{ $client->regency?->name ?? '-' }}
                            </td>

                            <td>{{ $client->nik ?: '-' }}</td>

                            <td>{{ $client->no_hp ?: '-' }}</td>

                            <td>
                                <div class="client-actions">

                                    <a href="{{ route('input-data.klien-perorangan.show', $client) }}">
                                        Detail
                                    </a>

                                    <a href="{{ route('input-data.klien-perorangan.edit', $client) }}">
                                        Edit
                                    </a>

                                    
<form
    method="POST"
    action="{{ route('input-data.klien-perorangan.destroy', $client) }}"
    data-confirm-delete
    data-item-name="{{ $client->nama }}"
>
    @csrf
    @method('DELETE')

    <button type="submit">
        Hapus
    </button>
</form>


                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="client-empty">
                                Tidak ada data klien yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="client-pagination">
            {{ $clients->links() }}
        </div>

    </div>
</div>

@endsection
