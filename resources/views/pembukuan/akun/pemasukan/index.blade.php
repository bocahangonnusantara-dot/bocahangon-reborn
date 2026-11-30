@extends('layouts.app')

@section('page-title', 'Akun Pemasukan')

@section('content')

<div class="pembukuan-pemasukan-page">
    @if (session('success'))

    <div class="pembukuan-pemasukan-notifikasi-sukses"
         role="status">

        {{ session('success') }}

    </div>

@endif

    {{-- =========================================
         HEADER AKUN PEMASUKAN
    ========================================= --}}

    <div class="pembukuan-pemasukan-header">

        <div class="pembukuan-pemasukan-header-info">

            <h1>Akun Pemasukan</h1>

            <p>
               <p>
    Pengelolaan akun pendapatan
    kantor Notaris & PPAT.
</p>
            </p>

        </div>

        <div class="pembukuan-pemasukan-header-aksi">

            <a href="{{ route('pembukuan.akun') }}"
               class="pembukuan-pemasukan-btn-kembali">

                ← Kembali ke Akun

            </a>

            <a href="{{ route('pembukuan.akun.pemasukan.create') }}"
   class="pembukuan-pemasukan-btn-tambah">

    + Tambah Akun Pemasukan

</a>
        </div>

    </div>


    {{-- =========================================
         STATISTIK AKUN PEMASUKAN
    ========================================= --}}

    @php

        $statistikPemasukan = [

            [
                'judul' => 'Total Akun Pemasukan',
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

    <div class="pembukuan-pemasukan-statistik">

        @foreach ($statistikPemasukan as $itemStatistik)

            <div class="pembukuan-pemasukan-stat-card">

                <div class="pembukuan-pemasukan-stat-header">

                    <span>
                        {{ $itemStatistik['judul'] }}
                    </span>

                    <div class="pembukuan-pemasukan-stat-icon">

                        {{ $itemStatistik['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-pemasukan-stat-nilai">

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
         DAFTAR AKUN PEMASUKAN
    ========================================= --}}

    <div class="pembukuan-pemasukan-panel">

        <div class="pembukuan-pemasukan-panel-header">

            <h2>Daftar Akun Pemasukan</h2>

           <p>
    Master akun pendapatan berdasarkan kelompok
    layanan Akta Notaris, Akta PPAT, dan Instansi.
    Saldo akun akan bersumber dari transaksi
    dan jurnal pembukuan.
</p>

        </div>


        {{-- FILTER AKUN PEMASUKAN --}}

        <form method="GET"
              action="{{ route('pembukuan.akun.pemasukan') }}"
              class="pembukuan-pemasukan-filter">

            <input type="search"
                   id="pemasukanPencarian"
                   name="search"
                   value="{{ $pencarian }}"
                   maxlength="150"
                   aria-label="Pencarian akun pemasukan"
                   placeholder="Cari kode atau nama akun...">

            <select id="pemasukanStatus"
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

            <select id="pemasukanPosting"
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

            <div class="pembukuan-pemasukan-filter-aksi">

                <button type="submit"
                        class="pembukuan-pemasukan-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.akun.pemasukan') }}"
                   class="pembukuan-pemasukan-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}

        <div class="pembukuan-pemasukan-informasi-data">

            @if ($daftarAkun->count() > 0)

                Menampilkan {{ $daftarAkun->firstItem() }}
                – {{ $daftarAkun->lastItem() }}
                dari {{ $daftarAkun->total() }} akun.

            @else

                0 akun ditemukan.

            @endif

        </div>


        {{-- TABEL AKUN PEMASUKAN --}}

        <div class="pembukuan-pemasukan-table-wrapper">

            <table class="pembukuan-pemasukan-table">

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
                            'pembukuan-pemasukan-row-induk'
                                => !$akun->parent_id
                        ])>

                            <td>

                                {{ $daftarAkun->firstItem()
                                    + $loop->index }}

                            </td>

                            <td class="pembukuan-pemasukan-kode">

                                {{ $akun->kode_akun }}

                            </td>

                            <td>

                                <div class="pembukuan-pemasukan-nama">

                                    @if ($akun->parent_id)

                                        <span class="pembukuan-pemasukan-subakun">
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

                            <td class="pembukuan-pemasukan-center">

                                {{ ucfirst($akun->saldo_normal) }}

                            </td>

                            <td class="pembukuan-pemasukan-center">

                                <span class="pembukuan-pemasukan-jenis
                                    {{ $akun->is_posting
                                        ? 'jenis-posting'
                                        : 'jenis-nonposting' }}">

                                    {{ $akun->is_posting
                                        ? 'Posting'
                                        : 'Nonposting' }}

                                </span>

                            </td>

                            <td class="pembukuan-pemasukan-center">

                                <span class="pembukuan-pemasukan-status
                                    {{ $akun->is_active
                                        ? 'status-aktif'
                                        : 'status-nonaktif' }}">

                                    {{ $akun->is_active
                                        ? 'Aktif'
                                        : 'Nonaktif' }}

                                </span>

                            </td>

                            <td>

                                
<div class="pembukuan-pemasukan-aksi">

    @if ($akun->parent_id !== null)

    <a href="{{ route('pembukuan.akun.pemasukan.edit', $akun->id) }}"
       class="pembukuan-pemasukan-btn-edit">

        Edit

    </a>

@else

    <button type="button"
            class="pembukuan-pemasukan-btn-edit"
            disabled>

        Edit

    </button>

@endif

    {{-- IDENTIFIKASI AKUN BAKU PEMASUKAN --}}

@php

    $akunBaku = in_array(
        (string) $akun->kode_akun,
        ['4000', '4100', '4200', '4300'],
        true
    );

    $statusTerkunci = $akun->is_active &&
        (
            $akunBaku ||
            $akun->parent_id === null
        );

@endphp


{{-- TOMBOL PERUBAHAN STATUS --}}

@if ($statusTerkunci)

    <button type="button"
            class="pembukuan-pemasukan-btn-status"
            title="Akun baku pemasukan tidak dapat dinonaktifkan"
            disabled>

        Nonaktifkan

    </button>

@else

    <button type="button"
            class="pembukuan-pemasukan-btn-status
                   {{ $akun->is_active
                       ? 'pemasukan-btn-nonaktifkan'
                       : 'pemasukan-btn-aktifkan' }}"

            data-id="{{ $akun->id }}"

            data-kode="{{ $akun->kode_akun }}"

            data-nama="{{ $akun->nama_akun }}"

            data-status="{{ $akun->is_active ? '1' : '0' }}"

            data-url="{{ route(
                'pembukuan.akun.pemasukan.status',
                $akun->id
            ) }}"

            data-versi="{{ hash(
                'sha256',
                json_encode(
                    [
                        $akun->getAttributes(),
                        $akun->riwayat()->max('id'),
                    ],
                    JSON_THROW_ON_ERROR
                )
            ) }}">

        {{ $akun->is_active
            ? 'Nonaktifkan'
            : 'Aktifkan' }}

    </button>

@endif

</div>


                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="pembukuan-pemasukan-empty">

                                    <div class="pembukuan-pemasukan-empty-icon">
                                        🏦
                                    </div>

                                    <h3>
                                        Data akun pemasukan tidak ditemukan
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

            <div class="pembukuan-pemasukan-pagination">

                {{ $daftarAkun->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
