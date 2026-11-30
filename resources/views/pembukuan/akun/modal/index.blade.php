@extends('layouts.app')

@section('page-title', 'Akun Modal')

@section('content')

<div class="pembukuan-modal-page">
    @if (session('success'))

    <div class="pembukuan-modal-notifikasi-sukses"
         role="status">

        {{ session('success') }}

    </div>

@endif

    {{-- =========================================
         HEADER AKUN MODAL
    ========================================= --}}

    <div class="pembukuan-modal-header">

        <div class="pembukuan-modal-header-info">

            <h1>Akun Modal</h1>

            <p>
                Pengelolaan akun modal pemilik
                kantor Notaris & PPAT.
            </p>

        </div>

        <div class="pembukuan-modal-header-aksi">

            <a href="{{ route('pembukuan.akun') }}"
               class="pembukuan-modal-btn-kembali">

                ← Kembali ke Akun

            </a>

            <a href="{{ route('pembukuan.akun.modal.create') }}"
   class="pembukuan-modal-btn-tambah">

    + Tambah Akun Modal

</a>

        </div>

    </div>


    {{-- =========================================
         STATISTIK AKUN MODAL
    ========================================= --}}

    @php

        $statistikModal = [

            [
                'judul' => 'Total Akun Modal',
                'icon' => '🏦',
                'nilai' => $statistik['total_akun'],
            ],

            [
                'judul' => 'Akun Aktif',
                'icon' => '✅',
                'nilai' => $statistik['akun_aktif'],
            ],

            [
                'judul' => 'Akun Posting Aktif',
                'icon' => '📒',
                'nilai' => $statistik['akun_posting'],
            ],

            [
                'judul' => 'Akun Nonaktif',
                'icon' => '📁',
                'nilai' => $statistik['akun_nonaktif'],
            ],

        ];

    @endphp

    <div class="pembukuan-modal-statistik">

        @foreach ($statistikModal as $itemStatistik)

            <div class="pembukuan-modal-stat-card">

                <div class="pembukuan-modal-stat-header">

                    <span>
                        {{ $itemStatistik['judul'] }}
                    </span>

                    <div class="pembukuan-modal-stat-icon">

                        {{ $itemStatistik['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-modal-stat-nilai">

                    {{ number_format(
                        $itemStatistik['nilai'],
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

            </div>

        @endforeach

    </div>


    {{-- =========================================
         DAFTAR AKUN MODAL
    ========================================= --}}

    <div class="pembukuan-modal-panel">

        <div class="pembukuan-modal-panel-header">

            <h2>Daftar Akun Modal</h2>

            <p>
                Master akun ekuitas pemilik kantor.
                Saldo akun akan bersumber dari transaksi
                dan jurnal pembukuan.
            </p>

        </div>


        {{-- FILTER AKUN MODAL --}}

        <form method="GET"
              action="{{ route('pembukuan.akun.modal') }}"
              class="pembukuan-modal-filter">

            <input type="search"
                   id="modalPencarian"
                   name="search"
                   value="{{ $pencarian }}"
                   maxlength="150"
                   aria-label="Pencarian akun modal"
                   placeholder="Cari kode atau nama akun...">

            <select id="modalStatus"
                    name="status"
                    aria-label="Status akun">

                <option value="">
                    Semua Status
                </option>

                <option value="aktif"
                        @selected($status === 'aktif')>

                    Aktif

                </option>

                <option value="nonaktif"
                        @selected($status === 'nonaktif')>

                    Nonaktif

                </option>

            </select>

            <select id="modalPosting"
                    name="posting"
                    aria-label="Jenis akun">

                <option value="">
                    Semua Jenis Akun
                </option>

                <option value="posting"
                        @selected($posting === 'posting')>

                    Posting

                </option>

                <option value="nonposting"
                        @selected($posting === 'nonposting')>

                    Nonposting

                </option>

            </select>

            <div class="pembukuan-modal-filter-aksi">

                <button type="submit"
                        class="pembukuan-modal-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.akun.modal') }}"
                   class="pembukuan-modal-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}

        <div class="pembukuan-modal-informasi-data">

            @if ($daftarAkun->count() > 0)

                Menampilkan {{ $daftarAkun->firstItem() }}
                – {{ $daftarAkun->lastItem() }}
                dari {{ $daftarAkun->total() }} akun.

            @else

                0 akun ditemukan.

            @endif

        </div>


        {{-- TABEL AKUN MODAL --}}

        <div class="pembukuan-modal-table-wrapper">

            <table class="pembukuan-modal-table">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th>Kode Akun</th>

                        <th>Nama Akun</th>

                        <th>Akun Induk</th>

                        <th>Saldo Normal</th>

                        <th>Jenis Akun</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($daftarAkun as $akun)

                        <tr @class([
                            'pembukuan-modal-row-induk'
                                => !$akun->parent_id
                        ])>

                            <td>

                                {{ $daftarAkun->firstItem()
                                    + $loop->index }}

                            </td>

                            <td class="pembukuan-modal-kode">

                                {{ $akun->kode_akun }}

                            </td>

                            <td>

                                <div class="pembukuan-modal-nama">

                                    @if ($akun->parent_id)

                                        <span class="pembukuan-modal-subakun">
                                            ↳
                                        </span>

                                    @endif

                                    {{ $akun->nama_akun }}

                                </div>

                            </td>

                            <td>

                                @if ($akun->induk)

                                    {{ $akun->induk->kode_akun }}
                                    -
                                    {{ $akun->induk->nama_akun }}

                                @else

                                    —

                                @endif

                            </td>

                            <td class="pembukuan-modal-center">

                                {{ ucfirst($akun->saldo_normal) }}

                            </td>

                            <td class="pembukuan-modal-center">

                                <span class="pembukuan-modal-jenis
                                    {{ $akun->is_posting
                                        ? 'jenis-posting'
                                        : 'jenis-nonposting' }}">

                                    {{ $akun->is_posting
                                        ? 'Posting'
                                        : 'Nonposting' }}

                                </span>

                            </td>

                            <td class="pembukuan-modal-center">

                                <span class="pembukuan-modal-status
                                    {{ $akun->is_active
                                        ? 'status-aktif'
                                        : 'status-nonaktif' }}">

                                    {{ $akun->is_active
                                        ? 'Aktif'
                                        : 'Nonaktif' }}

                                </span>

                            </td>

                            <td>

                                <div class="pembukuan-modal-aksi">

                                    @if ($akun->parent_id !== null)

    <a href="{{ route('pembukuan.akun.modal.edit', $akun->id) }}"
       class="pembukuan-modal-btn-edit">

        Edit

    </a>

@else

    <button type="button"
            class="pembukuan-modal-btn-edit"
            title="Akun induk utama tidak dapat diubah"
            disabled>

        Edit

    </button>

@endif

                                    
{{-- TOMBOL PERUBAHAN STATUS AKUN --}}

<button type="button"

        class="pembukuan-modal-btn-status
               {{ $akun->is_active
                   ? 'modal-btn-nonaktifkan'
                   : 'modal-btn-aktifkan' }}"

        data-id="{{ $akun->id }}"

        data-kode="{{ $akun->kode_akun }}"

        data-nama="{{ $akun->nama_akun }}"

        data-status="{{ $akun->is_active ? '1' : '0' }}"

        data-versi="{{ $akun->versi_data }}"

        data-url="{{ route('pembukuan.akun.modal.status', $akun->id) }}"

        @if ($akun->parent_id === null)

            title="Status akun induk utama tidak dapat diubah"

            disabled

        @else

            title="{{ $akun->is_active
                ? 'Nonaktifkan akun modal'
                : 'Aktifkan kembali akun modal' }}"

        @endif>

    {{ $akun->is_active
        ? 'Nonaktifkan'
        : 'Aktifkan' }}

</button>


                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="pembukuan-modal-empty">

                                    <div class="pembukuan-modal-empty-icon">
                                        🏦
                                    </div>

                                    <h3>
                                        Data akun modal tidak ditemukan
                                    </h3>

                                    <p>
                                        Belum ada akun yang sesuai
                                        dengan pencarian atau filter.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}

        @if ($daftarAkun->hasPages())

            <div class="pembukuan-modal-pagination">

                {{ $daftarAkun->links() }}

            </div>

        @endif

    </div>

</div>

@endsection