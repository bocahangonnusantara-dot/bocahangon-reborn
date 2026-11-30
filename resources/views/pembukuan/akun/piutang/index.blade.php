@extends('layouts.app')

@section('page-title', 'Akun Piutang')

@section('content')

<div class="pembukuan-piutang-page">
    @if (session('success'))

    <div class="pembukuan-piutang-notifikasi-sukses"
         role="status">

        {{ session('success') }}

    </div>

@endif

    {{-- =========================================
         HEADER AKUN PIUTANG
    ========================================= --}}

    <div class="pembukuan-piutang-header">

        <div class="pembukuan-piutang-header-info">

            <h1>Akun Piutang</h1>

           <p>
    Pengelolaan akun piutang kantor Notaris & PPAT.
</p>

        </div>

        <div class="pembukuan-piutang-header-aksi">

            <a href="{{ route('pembukuan.akun') }}"
               class="pembukuan-piutang-btn-kembali">

                ← Kembali ke Akun

            </a>

            <a href="{{ route('pembukuan.akun.piutang.create') }}"
   class="pembukuan-piutang-btn-tambah">

    + Tambah Akun Piutang

</a>
        </div>

    </div>


    {{-- =========================================
         STATISTIK AKUN PIUTANG
    ========================================= --}}

    @php

        $statistikPiutang = [

            [
                'judul' => 'Total Akun Piutang',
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

    <div class="pembukuan-piutang-statistik">

        @foreach ($statistikPiutang as $itemStatistik)

            <div class="pembukuan-piutang-stat-card">

                <div class="pembukuan-piutang-stat-header">

                    <span>
                        {{ $itemStatistik['judul'] }}
                    </span>

                    <div class="pembukuan-piutang-stat-icon">

                        {{ $itemStatistik['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-piutang-stat-nilai">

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
         DAFTAR AKUN PIUTANG
    ========================================= --}}

    <div class="pembukuan-piutang-panel">

        <div class="pembukuan-piutang-panel-header">

            <h2>Daftar Akun Piutang</h2>

           <p>
    Master akun hak tagih kantor Notaris dan PPAT,
    meliputi piutang honorarium, layanan instansi,
    talangan klien, piutang karyawan, rekanan,
    pemilik, dan piutang lainnya, termasuk cadangan
    kerugian piutang. Saldo akun akan bersumber
    dari transaksi dan jurnal pembukuan.
</p>

        </div>


        {{-- FILTER AKUN PIUTANG --}}

        <form method="GET"
              action="{{ route('pembukuan.akun.piutang') }}"
              class="pembukuan-piutang-filter">

            <input type="search"
                   id="piutangPencarian"
                   name="search"
                   value="{{ $pencarian }}"
                   maxlength="150"
                   aria-label="Pencarian akun piutang"
                   placeholder="Cari kode atau nama akun...">

            <select id="piutangStatus"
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

            <select id="piutangPosting"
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

            <div class="pembukuan-piutang-filter-aksi">

                <button type="submit"
                        class="pembukuan-piutang-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.akun.piutang') }}"
                   class="pembukuan-piutang-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}

        <div class="pembukuan-piutang-informasi-data">

            @if ($daftarAkun->count() > 0)

                Menampilkan {{ $daftarAkun->firstItem() }}
                – {{ $daftarAkun->lastItem() }}
                dari {{ $daftarAkun->total() }} akun.

            @else

                0 akun ditemukan.

            @endif

        </div>


        {{-- TABEL AKUN PIUTANG --}}

        <div class="pembukuan-piutang-table-wrapper">

            <table class="pembukuan-piutang-table">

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
    'pembukuan-piutang-row-induk'
        => $akun->kode_akun === '1800'
])>

                            <td>

                                {{ $daftarAkun->firstItem()
                                    + $loop->index }}

                            </td>

                            <td class="pembukuan-piutang-kode">

                                {{ $akun->kode_akun }}

                            </td>

                            <td>

                                <div class="pembukuan-piutang-nama">

                                    @if ($akun->kode_akun !== '1800')

                                        <span class="pembukuan-piutang-subakun">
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

                            <td class="pembukuan-piutang-center">

                                {{ ucfirst($akun->saldo_normal) }}

                            </td>

                            <td class="pembukuan-piutang-center">

                                <span class="pembukuan-piutang-jenis
                                    {{ $akun->is_posting
                                        ? 'jenis-posting'
                                        : 'jenis-nonposting' }}">

                                    {{ $akun->is_posting
                                        ? 'Posting'
                                        : 'Nonposting' }}

                                </span>

                            </td>

                            <td class="pembukuan-piutang-center">

                                <span class="pembukuan-piutang-status
                                    {{ $akun->is_active
                                        ? 'status-aktif'
                                        : 'status-nonaktif' }}">

                                    {{ $akun->is_active
                                        ? 'Aktif'
                                        : 'Nonaktif' }}

                                </span>

                            </td>

                            <td>

                                



<div class="pembukuan-piutang-aksi">

    @if ($akun->kode_akun !== '1800' && $akun->parent_id !== null)

    <a href="{{ route('pembukuan.akun.piutang.edit', $akun->id) }}"
       class="pembukuan-piutang-btn-edit">

        Edit

    </a>

@else

    <button type="button"
            class="pembukuan-piutang-btn-edit"
            title="Akun induk tidak dapat diedit"
            disabled>

        Edit

    </button>

@endif
    </button>


    @if ($akun->kode_akun === '1800' || $akun->parent_id === null)

    <button type="button"
            class="pembukuan-piutang-btn-status"
            title="Status akun induk tidak dapat diubah"
            disabled>

        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

    </button>

@else

    <button type="button"
            class="pembukuan-piutang-btn-status {{ $akun->is_active
                ? 'piutang-btn-nonaktifkan'
                : 'piutang-btn-aktifkan' }}"
            data-id="{{ $akun->id }}"
            data-kode="{{ $akun->kode_akun }}"
            data-nama="{{ $akun->nama_akun }}"
            data-status="{{ $akun->is_active ? '1' : '0' }}"
            data-url="{{ route('pembukuan.akun.piutang.status', $akun->id) }}"
            data-versi="{{ hash('sha256', json_encode([
                $akun->getAttributes(),
                $akun->riwayat()->max('id')
            ], JSON_THROW_ON_ERROR)) }}">

        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

    </button>

@endif

</div>




                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="pembukuan-piutang-empty">

                                    <div class="pembukuan-piutang-empty-icon">
                                        🏦
                                    </div>

                                    <h3>
                                        Data akun piutang tidak ditemukan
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

            <div class="pembukuan-piutang-pagination">

                {{ $daftarAkun->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
