@extends('layouts.app')

@section('page-title', 'Akun Pengeluaran')

@section('content')

<div class="pembukuan-pengeluaran-page">
    @if (session('success'))

    <div class="pembukuan-pengeluaran-notifikasi-sukses"
         role="status">

        {{ session('success') }}

    </div>

@endif

    {{-- =========================================
         HEADER AKUN PENGELUARAN
    ========================================= --}}

    <div class="pembukuan-pengeluaran-header">

        <div class="pembukuan-pengeluaran-header-info">

            <h1>Akun Pengeluaran</h1>

            <p>
    Pengelolaan akun pengeluaran
    kantor Notaris & PPAT.
</p>
            

        </div>

        <div class="pembukuan-pengeluaran-header-aksi">

            <a href="{{ route('pembukuan.akun') }}"
               class="pembukuan-pengeluaran-btn-kembali">

                ← Kembali ke Akun

            </a>

            <a href="{{ route('pembukuan.akun.pengeluaran.create') }}"
   class="pembukuan-pengeluaran-btn-tambah">

    + Tambah Akun Pengeluaran

</a>
        </div>

    </div>


    {{-- =========================================
         STATISTIK AKUN PENGELUARAN
    ========================================= --}}

    @php

        $statistikPemasukan = [

            [
                'judul' => 'Total Akun Pengeluaran',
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

    <div class="pembukuan-pengeluaran-statistik">

        @foreach ($statistikPemasukan as $itemStatistik)

            <div class="pembukuan-pengeluaran-stat-card">

                <div class="pembukuan-pengeluaran-stat-header">

                    <span>
                        {{ $itemStatistik['judul'] }}
                    </span>

                    <div class="pembukuan-pengeluaran-stat-icon">

                        {{ $itemStatistik['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-pengeluaran-stat-nilai">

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
         DAFTAR AKUN PENGELUARAN
    ========================================= --}}

    <div class="pembukuan-pengeluaran-panel">

        <div class="pembukuan-pengeluaran-panel-header">

            <h2>Daftar Akun Pengeluaran</h2>

           <p>
    Master akun beban berdasarkan kelompok
    pengeluaran operasional dan beban lainnya
    yang menjadi tanggungan kantor Notaris & PPAT.
    Saldo akun akan bersumber dari transaksi
    dan jurnal pembukuan.
</p>

        </div>


        {{-- FILTER AKUN PENGELUARAN --}}

        <form method="GET"
              action="{{ route('pembukuan.akun.pengeluaran') }}"
              class="pembukuan-pengeluaran-filter">

            <input type="search"
                   id="pengeluaranPencarian"
                   name="search"
                   value="{{ $pencarian }}"
                   maxlength="150"
                   aria-label="Pencarian akun pengeluaran"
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

            <div class="pembukuan-pengeluaran-filter-aksi">

                <button type="submit"
                        class="pembukuan-pengeluaran-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.akun.pengeluaran') }}"
                   class="pembukuan-pengeluaran-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}

        <div class="pembukuan-pengeluaran-informasi-data">

            @if ($daftarAkun->count() > 0)

                Menampilkan {{ $daftarAkun->firstItem() }}
                – {{ $daftarAkun->lastItem() }}
                dari {{ $daftarAkun->total() }} akun.

            @else

                0 akun ditemukan.

            @endif

        </div>


        {{-- TABEL AKUN PENGELUARAN --}}

        <div class="pembukuan-pengeluaran-table-wrapper">

            <table class="pembukuan-pengeluaran-table">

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
                            'pembukuan-pengeluaran-row-induk'
                                => !$akun->parent_id
                        ])>

                            <td>

                                {{ $daftarAkun->firstItem()
                                    + $loop->index }}

                            </td>

                            <td class="pembukuan-pengeluaran-kode">

                                {{ $akun->kode_akun }}

                            </td>

                            <td>

                                <div class="pembukuan-pengeluaran-nama">

                                    @if ($akun->parent_id)

                                        <span class="pembukuan-pengeluaran-subakun">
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

                            <td class="pembukuan-pengeluaran-center">

                                {{ ucfirst($akun->saldo_normal) }}

                            </td>

                            <td class="pembukuan-pengeluaran-center">

                                <span class="pembukuan-pengeluaran-jenis
                                    {{ $akun->is_posting
                                        ? 'jenis-posting'
                                        : 'jenis-nonposting' }}">

                                    {{ $akun->is_posting
                                        ? 'Posting'
                                        : 'Nonposting' }}

                                </span>

                            </td>

                            <td class="pembukuan-pengeluaran-center">

                                <span class="pembukuan-pengeluaran-status
                                    {{ $akun->is_active
                                        ? 'status-aktif'
                                        : 'status-nonaktif' }}">

                                    {{ $akun->is_active
                                        ? 'Aktif'
                                        : 'Nonaktif' }}

                                </span>

                            </td>

                            <td>

                                

<div class="pembukuan-pengeluaran-aksi">

    @if ($akun->parent_id !== null)

        <a href="{{ route('pembukuan.akun.pengeluaran.edit', $akun->id) }}"
           class="pembukuan-pengeluaran-btn-edit">

            Edit

        </a>

    @else

        <button type="button"
                class="pembukuan-pengeluaran-btn-edit"
                disabled>

            Edit

        </button>

    @endif


    
@if ($akun->parent_id === null)

    <button type="button"
            class="pembukuan-pengeluaran-btn-status"
            title="Status akun induk tidak dapat diubah"
            disabled>

        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

    </button>

@else

    <button type="button"
            class="pembukuan-pengeluaran-btn-status {{ $akun->is_active ? 'pengeluaran-btn-nonaktifkan' : 'pengeluaran-btn-aktifkan' }}"
            data-id="{{ $akun->id }}"
            data-kode="{{ $akun->kode_akun }}"
            data-nama="{{ $akun->nama_akun }}"
            data-status="{{ $akun->is_active ? '1' : '0' }}"
            data-url="{{ route('pembukuan.akun.pengeluaran.status', $akun->id) }}"
            data-versi="{{ hash('sha256', json_encode([$akun->getAttributes(), $akun->riwayat()->max('id')], JSON_THROW_ON_ERROR)) }}">

        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

    </button>

@endif



</div>


                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="pembukuan-pengeluaran-empty">

                                    <div class="pembukuan-pengeluaran-empty-icon">
                                        🏦
                                    </div>

                                    <h3>
                                        Data akun pengeluaran tidak ditemukan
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

            <div class="pembukuan-pengeluaran-pagination">

                {{ $daftarAkun->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
