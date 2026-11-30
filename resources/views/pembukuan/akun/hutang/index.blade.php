@extends('layouts.app')

@section('page-title', 'Akun Hutang')

@section('content')

<div class="pembukuan-hutang-page">
    @if (session('success'))

    <div class="pembukuan-hutang-notifikasi-sukses"
         role="status">

        {{ session('success') }}

    </div>

@endif

    {{-- =========================================
         HEADER AKUN HUTANG
    ========================================= --}}

    <div class="pembukuan-hutang-header">

        <div class="pembukuan-hutang-header-info">

            <h1>Akun Hutang</h1>

            <p>
    Pengelolaan akun kewajiban kantor Notaris & PPAT.
</p>
            

        </div>

        <div class="pembukuan-hutang-header-aksi">

            <a href="{{ route('pembukuan.akun') }}"
               class="pembukuan-hutang-btn-kembali">

                ← Kembali ke Akun

            </a>

            <a href="{{ route('pembukuan.akun.hutang.create') }}"
   class="pembukuan-hutang-btn-tambah">

    + Tambah Akun Hutang

</a>
        </div>

    </div>


    {{-- =========================================
         STATISTIK AKUN HUTANG
    ========================================= --}}

    @php

        $statistikHutang = [

            [
                'judul' => 'Total Akun Hutang',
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

    <div class="pembukuan-hutang-statistik">

        @foreach ($statistikHutang as $itemStatistik)

            <div class="pembukuan-hutang-stat-card">

                <div class="pembukuan-hutang-stat-header">

                    <span>
                        {{ $itemStatistik['judul'] }}
                    </span>

                    <div class="pembukuan-hutang-stat-icon">

                        {{ $itemStatistik['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-hutang-stat-nilai">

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
         DAFTAR AKUN HUTANG
    ========================================= --}}

    <div class="pembukuan-hutang-panel">

        <div class="pembukuan-hutang-panel-header">

            <h2>Daftar Akun Hutang</h2>

           <p>
    Master akun kewajiban kantor Notaris dan PPAT,
meliputi hutang usaha, pinjaman, kewajiban pajak,
dana titipan klien, pendapatan diterima di muka,
dan kewajiban lainnya. Saldo akun akan bersumber
dari transaksi dan jurnal pembukuan.
</p>

        </div>


        {{-- FILTER AKUN HUTANG --}}

        <form method="GET"
              action="{{ route('pembukuan.akun.hutang') }}"
              class="pembukuan-hutang-filter">

            <input type="search"
                   id="hutangPencarian"
                   name="search"
                   value="{{ $pencarian }}"
                   maxlength="150"
                   aria-label="Pencarian akun hutang"
                   placeholder="Cari kode atau nama akun...">

            <select id="hutangStatus"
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

            <select id="hutangPosting"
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

            <div class="pembukuan-hutang-filter-aksi">

                <button type="submit"
                        class="pembukuan-hutang-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.akun.hutang') }}"
                   class="pembukuan-hutang-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}

        <div class="pembukuan-hutang-informasi-data">

            @if ($daftarAkun->count() > 0)

                Menampilkan {{ $daftarAkun->firstItem() }}
                – {{ $daftarAkun->lastItem() }}
                dari {{ $daftarAkun->total() }} akun.

            @else

                0 akun ditemukan.

            @endif

        </div>


        {{-- TABEL AKUN HUTANG --}}

        <div class="pembukuan-hutang-table-wrapper">

            <table class="pembukuan-hutang-table">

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
                            'pembukuan-hutang-row-induk'
                                => !$akun->parent_id
                        ])>

                            <td>

                                {{ $daftarAkun->firstItem()
                                    + $loop->index }}

                            </td>

                            <td class="pembukuan-hutang-kode">

                                {{ $akun->kode_akun }}

                            </td>

                            <td>

                                <div class="pembukuan-hutang-nama">

                                    @if ($akun->parent_id)

                                        <span class="pembukuan-hutang-subakun">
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

                            <td class="pembukuan-hutang-center">

                                {{ ucfirst($akun->saldo_normal) }}

                            </td>

                            <td class="pembukuan-hutang-center">

                                <span class="pembukuan-hutang-jenis
                                    {{ $akun->is_posting
                                        ? 'jenis-posting'
                                        : 'jenis-nonposting' }}">

                                    {{ $akun->is_posting
                                        ? 'Posting'
                                        : 'Nonposting' }}

                                </span>

                            </td>

                            <td class="pembukuan-hutang-center">

                                <span class="pembukuan-hutang-status
                                    {{ $akun->is_active
                                        ? 'status-aktif'
                                        : 'status-nonaktif' }}">

                                    {{ $akun->is_active
                                        ? 'Aktif'
                                        : 'Nonaktif' }}

                                </span>

                            </td>

                            <td>

                                


<div class="pembukuan-hutang-aksi">

    
    @if ($akun->parent_id !== null)

        <a href="{{ route('pembukuan.akun.hutang.edit', $akun->id) }}"
           class="pembukuan-hutang-btn-edit">

            Edit

        </a>

    @else

        <button type="button"
                class="pembukuan-hutang-btn-edit"
                title="Akun induk tidak dapat diedit"
                disabled>

            Edit

        </button>

    @endif



    @if ($akun->parent_id === null)

    <button type="button"
            class="pembukuan-hutang-btn-status"
            title="Status akun induk tidak dapat diubah"
            disabled>

        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

    </button>

@else

    <button type="button"
            class="pembukuan-hutang-btn-status {{ $akun->is_active ? 'hutang-btn-nonaktifkan' : 'hutang-btn-aktifkan' }}"
            data-id="{{ $akun->id }}"
            data-kode="{{ $akun->kode_akun }}"
            data-nama="{{ $akun->nama_akun }}"
            data-status="{{ $akun->is_active ? '1' : '0' }}"
            data-url="{{ route('pembukuan.akun.hutang.status', $akun->id) }}"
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

                                <div class="pembukuan-hutang-empty">

                                    <div class="pembukuan-hutang-empty-icon">
                                        🏦
                                    </div>

                                    <h3>
                                        Data akun hutang tidak ditemukan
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

            <div class="pembukuan-hutang-pagination">

                {{ $daftarAkun->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
