
@extends('layouts.app')

@section('title', 'Rekanan Notaris & PPAT')
@section('page-title', 'Rekanan Notaris & PPAT')

@section('content')

<div class="client-page">


{{-- HEADER REKANAN NOTARIS & PPAT --}}
<div class="client-header client-header-bh rekanan-index-header">

    <div class="rekanan-header-content">

        <a href="{{ route('input-data') }}"
           class="client-back">
            &larr; Kembali ke Input Data
        </a>

        <h2>Rekanan Notaris & PPAT</h2>

        <p>
            Pengelolaan identitas, wilayah kerja,
            SK pengangkatan, dan informasi rekanan.
        </p>

    </div>

</div>

{{-- TOMBOL TAMBAH REKANAN DI LUAR HEADER --}}
<div class="rekanan-add-action">

    <a href="{{ route('input-data.rekanan-notaris-ppat.create') }}"
       class="client-add-button">
        + Tambah Rekanan
    </a>

</div>


{{-- NOTIFIKASI BERHASIL --}}
@if(session('success'))
    <div class="rounded-lg border border-green-200 bg-green-50 p-4 mb-5 text-green-700">
        {{ session('success') }}
    </div>
@endif


    {{-- STATISTIK --}}
    <div class="client-stat-grid">

        <div class="client-stat-card">
            <span>Total Rekanan Notaris & PPAT</span>

            <strong>{{ $totalRekanan }}</strong>

            <small>
                Seluruh rekanan yang terdaftar
            </small>
        </div>

        <div class="client-stat-card">
            <span>Rekanan Terbaru</span>

            <strong>{{ $rekananTerbaru }}</strong>

            <small>
                Ditambahkan bulan ini
            </small>
        </div>

    </div>

    {{-- TABEL DAFTAR REKANAN --}}
    <div class="client-table-card">

        
<div class="client-table-heading">
    <div>
        <h3>Daftar Rekanan Notaris & PPAT</h3>
        <p>Cari dan kelola data rekanan.</p>
    </div>
</div>


<div class="rekanan-search-wrapper">

    <div class="rekanan-search">

        <svg class="rekanan-search-icon"
             xmlns="http://www.w3.org/2000/svg"
             width="20"
             height="20"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
        </svg>

        <input
            type="search"
            id="searchRekanan"
            placeholder="Cari nama atau wilayah kerja..."
            autocomplete="off"
            aria-label="Cari rekanan"
        >

    </div>

    <span class="rekanan-search-info">
        Cari berdasarkan nama atau wilayah kerja
    </span>

</div>

  

            
<table class="client-table" id="tabelRekanan">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Rekanan</th>
            <th>Wilayah Kerja</th>
            <th>Alamat Lengkap</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($rekanans as $rekanan)
            @php
                $wilayahKerja = array_filter([
                    $rekanan->wilayahRegency?->name,
                    $rekanan->wilayahProvince?->name,
                ]);

                $rtRw = [];

                if ($rekanan->rt) {
                    $rtRw[] = 'RT ' . $rekanan->rt;
                }

                if ($rekanan->rw) {
                    $rtRw[] = 'RW ' . $rekanan->rw;
                }

                $alamat = array_filter([
                    $rekanan->jalan,
                    implode('/', $rtRw),
                    $rekanan->village?->name,
                    $rekanan->district?->name,
                    $rekanan->regency?->name,
                    $rekanan->province?->name,
                    $rekanan->kode_pos
                        ? 'Kode Pos ' . $rekanan->kode_pos
                        : null,
                ]);
            @endphp

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    <strong>{{ $rekanan->nama }}</strong>
                </td>

                <td>
                    {{ implode(', ', $wilayahKerja) ?: '-' }}
                </td>

                <td>
                    {{ implode(', ', $alamat) ?: '-' }}
                </td>

                <td>
                    {{ $rekanan->no_telp ?: '-' }}

                    @if($rekanan->email)
                        <div>
                            <small>{{ $rekanan->email }}</small>
                        </div>
                    @endif
                </td>

                <td>
                    <div class="client-actions">

                        <a href="{{ route('input-data.rekanan-notaris-ppat.show', $rekanan->id) }}"
                           class="client-action-detail">
                            Detail
                        </a>

                        <a href="{{ route('input-data.rekanan-notaris-ppat.edit', $rekanan->id) }}"
                           class="client-action-edit">
                            Edit
                        </a>

                        <form action="{{ route('input-data.rekanan-notaris-ppat.destroy', $rekanan->id) }}"
      method="POST"
      data-confirm-delete
      data-item-name="{{ $rekanan->nama }}">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="client-action-delete">
        Hapus
    </button>
</form>

                    </div>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="6" class="client-empty">
                    Belum ada data rekanan Notaris & PPAT.
                </td>
            </tr>
        @endforelse
    </tbody>
        </table>

    </div> {{-- client-table-card --}}

</div> {{-- client-page --}}

@endsection
