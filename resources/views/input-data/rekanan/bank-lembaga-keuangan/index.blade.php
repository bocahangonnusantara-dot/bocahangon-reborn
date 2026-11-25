
@extends('layouts.app')

@section('title', 'Rekanan Bank/Lembaga Keuangan')
@section('page-title', 'Rekanan Bank/Lembaga Keuangan')

@section('content')

<div id="rekanan-bank-page" class="client-page">

    {{-- =====================================
         01. HEADER
    ====================================== --}}
    <div class="client-header client-header-bh rekanan-index-header">
        <div>
            <a href="{{ route('input-data') }}"
               class="client-back">
                &larr; Kembali ke Input Data
            </a>

            <h2>Rekanan Bank/Lembaga Keuangan</h2>

            <p>
                Pengelolaan identitas, akta, SK, dan dokumen
                Rekanan Bank/Lembaga Keuangan.
            </p>
        </div>
    </div>


    {{-- =====================================
         02. TOMBOL TAMBAH REKANAN
    ====================================== --}}
    <div class="client-detail-actions rekanan-add-action">

        <a href="{{ route('rekanan-bank.create') }}"
           class="client-add-button">
            + Tambah Rekanan
        </a>

    </div>


    {{-- =====================================
         03. STATISTIK
    ====================================== --}}
    <div class="client-stat-grid">

        <div class="client-stat-card">
            <span>Total Rekanan Bank/Lembaga Keuangan</span>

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


    {{-- =====================================
         04. DAFTAR REKANAN
    ====================================== --}}
    <div class="client-table-card">

        {{-- JUDUL DAFTAR --}}
        <div class="client-table-heading">
            <div>
                <h3>Daftar Rekanan Bank/Lembaga Keuangan</h3>
                <p>Cari dan kelola data rekanan.</p>
            </div>
        </div>


        {{-- =================================
             05. PENCARIAN
        ================================== --}}
        <div class="rekanan-search-area">

            <div class="rekanan-search-box">

                <span class="rekanan-search-icon">
                    &#9906;
                </span>

                <input
                    type="search"
                    id="searchRekananBank"
                    placeholder="Cari nama, jenis badan hukum, atau wilayah..."
                    autocomplete="off"
                >

            </div>

            <small>
                Cari berdasarkan nama badan hukum,
                jenis badan hukum, atau kabupaten/kota.
            </small>

        </div>


        {{-- =================================
             06. TABEL REKANAN
        ================================== --}}
        <div class="client-table-wrapper">

            <table class="client-table"
                   id="tabelRekananBank">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Badan Hukum</th>
                        <th>Nama Badan Hukum</th>
                        <th>Alamat</th>
                        <th>Kabupaten/Kota</th>
                        <th>NPWP</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($rekanans as $rekanan)

                        <tr class="rekanan-bank-row">

                            <td>
                                {{ $rekanans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $rekanan->jenis ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $rekanan->nama ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $rekanan->jalan ?: '-' }}
                            </td>

                            <td>
                                {{ $rekanan->regency?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $rekanan->npwp ?: '-' }}
                            </td>

                            <td>
                                <div>
                                    {{ $rekanan->no_telp ?: '-' }}
                                </div>

                                @if ($rekanan->email)
                                    <small>
                                        {{ $rekanan->email }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                <div class="client-actions">

                                    {{-- DETAIL --}}
                                    <a href="{{ route(
                                        'input-data.rekanan-bank.show',
                                        $rekanan->id
                                    ) }}"
                                       class="client-action-detail">
                                        Detail
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route(
                                        'input-data.rekanan-bank.edit',
                                        $rekanan->id
                                    ) }}"
                                       class="client-action-edit">
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route(
                                            'input-data.rekanan-bank.destroy',
                                            $rekanan->id
                                        ) }}"
                                        method="POST"
                                        data-confirm-delete
                                        data-item-name="{{ $rekanan->nama }}"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="client-action-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="client-empty">

                                Belum ada data Rekanan
                                Bank/Lembaga Keuangan.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =================================
             07. PAGINATION
        ================================== --}}
        @if ($rekanans->hasPages())

            <div class="rekanan-pagination">
                {{ $rekanans->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
