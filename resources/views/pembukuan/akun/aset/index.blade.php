@extends('layouts.app')

@section('page-title', 'Aset')

@section('content')

<div class="pembukuan-aset-page">

    {{-- =========================================
         HEADER ASET
    ========================================= --}}

    <div class="pembukuan-aset-header">

        <div class="pembukuan-aset-header-info">

            <h1>Aset</h1>

            <p>
                Pengelolaan aset usaha dan harta pribadi
                Notaris & PPAT.
            </p>

        </div>

        <div class="pembukuan-aset-header-aksi">

            <a href="{{ route('pembukuan.akun') }}"
               class="pembukuan-aset-btn-kembali">

                ← Kembali ke Akun

            </a>

            <a href="{{ route('pembukuan.akun.aset.create') }}"
               class="pembukuan-aset-btn-tambah">

                + Tambah Aset

            </a>

        </div>

    </div>


    {{-- =========================================
         STATISTIK ASET
    ========================================= --}}

    @php

        $statistikAset = [
            [
                'judul' => 'Total Aset Nonkas',
                'icon' => '💰',
                'nilai' => $statistik['total_aset'],
            ],
            [
                'judul' => 'Saldo Kas & Bank',
                'icon' => '🏦',
                'nilai' => $statistik['saldo_kas_bank'],
            ],
            [
                'judul' => 'Aset Usaha Nonkas',
                'icon' => '🏢',
                'nilai' => $statistik['total_aset_usaha'],
            ],
            [
                'judul' => 'Harta Pribadi Nonkas',
                'icon' => '🏠',
                'nilai' => $statistik['total_harta_pribadi'],
            ],
        ];

        // FORMAT RUPIAH TANPA KONVERSI FLOAT

        $formatRupiah = static function ($nilai) {

            if ($nilai === null) {
                return '—';
            }

            $bagian = explode('.', (string) $nilai, 2);

            $angka = preg_replace(
                '/\B(?=(\d{3})+(?!\d))/',
                '.',
                $bagian[0]
            );

            $desimal = str_pad(
                $bagian[1] ?? '',
                2,
                '0'
            );

            return $angka .
                ($desimal !== '00' ? ',' . $desimal : '');

        };

    @endphp

    <div class="pembukuan-aset-statistik">

        @foreach ($statistikAset as $itemStatistik)

            <div class="pembukuan-aset-stat-card">

                <div class="pembukuan-aset-stat-header">

                    <span>{{ $itemStatistik['judul'] }}</span>

                    <div class="pembukuan-aset-stat-icon">

                        {{ $itemStatistik['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-aset-stat-nilai">

                    Rp {{ $formatRupiah($itemStatistik['nilai']) }}

                </div>

            </div>

        @endforeach

    </div>


    {{-- =========================================
         DAFTAR ASET
    ========================================= --}}

    <div class="pembukuan-aset-panel">

        <div class="pembukuan-aset-panel-header">

            <h2>Daftar Aset</h2>

            <p>
                Daftar aset usaha dan harta pribadi.
                Nilai aset nonkas berdasarkan nilai perolehan
                yang tercatat.
            </p>

        </div>


        {{-- FILTER ASET --}}

        <form method="GET"
              action="{{ route('pembukuan.akun.aset') }}"
              class="pembukuan-aset-filter">

            <input type="search"
                   id="asetPencarian"
                   name="search"
                   value="{{ $pencarian }}"
                   maxlength="150"
                   aria-label="Pencarian aset"
                   placeholder="Cari kode atau nama aset...">

            <select id="asetKelompok"
                    name="kelompok"
                    aria-label="Kelompok aset">

                <option value="">Semua Kelompok</option>

                @foreach ($daftarKelompok as $kode => $label)

                    <option value="{{ $kode }}"
                            @selected($kelompok === $kode)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>

            <select id="asetPeruntukan"
                    name="peruntukan"
                    aria-label="Peruntukan aset">

                <option value="">Semua Peruntukan</option>

                @foreach ($daftarPeruntukan as $kode => $label)

                    <option value="{{ $kode }}"
                            @selected($peruntukan === $kode)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>
<select id="asetStatus"
        name="status"
        aria-label="Status aset">

    @foreach ($daftarStatus as $kode => $label)

        <option value="{{ $kode }}"
                @selected($status === $kode)>

            {{ $label }}

        </option>

    @endforeach

</select>
            <div class="pembukuan-aset-filter-aksi">

                <button type="submit"
                        class="pembukuan-aset-btn-cari">

                    Cari

                </button>

                <a href="{{ route('pembukuan.akun.aset') }}"
                   class="pembukuan-aset-btn-reset">

                    Reset

                </a>

            </div>

        </form>


        {{-- INFORMASI JUMLAH DATA --}}

        <div class="pembukuan-aset-informasi-data">

            @if ($daftarAset->count() > 0)

                Menampilkan {{ $daftarAset->firstItem() }}
                – {{ $daftarAset->lastItem() }}
                dari {{ $daftarAset->total() }} aset.

            @else

                0 aset ditemukan.

            @endif

        </div>


        {{-- TABEL ASET --}}

        <div class="pembukuan-aset-table-wrapper">

            <table class="pembukuan-aset-table">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th>Kode Aset</th>

                        <th>Nama Aset</th>

                        <th>Kelompok</th>

                        <th>Peruntukan</th>

<th>Status</th>

<th>Nilai Aset (Rp)</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($daftarAset as $aset)

                        <tr>

                            <td>
                                {{ $daftarAset->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $aset->kode_aset }}
                            </td>

                            <td>
                                {{ $aset->nama_aset }}
                            </td>

                            <td>
                                {{ $daftarKelompok[$aset->kelompok_aset]
                                    ?? $aset->kelompok_aset }}
                            </td>

                            <td>

                                <span class="pembukuan-aset-peruntukan
                                    {{ $aset->peruntukan === 'usaha'
                                        ? 'pembukuan-aset-usaha'
                                        : 'pembukuan-aset-pribadi' }}">

                                    {{ $daftarPeruntukan[$aset->peruntukan]
                                        ?? $aset->peruntukan }}

                                </span>

                            </td>
                            <td class="pembukuan-aset-kolom-status">

    <span class="pembukuan-aset-status
        {{ $aset->status === 'aktif'
            ? 'status-aktif'
            : 'status-dilepas' }}">

        {{ $daftarStatus[$aset->status]
            ?? $aset->status }}

    </span>

</td>

                            <td class="pembukuan-aset-nominal">

                                @if (in_array($aset->kelompok_aset, [
                                    'kas',
                                    'bank',
                                    'setara_kas',
                                ], true))

                                    —

                                @else

                                    {{ $formatRupiah($aset->nilai_perolehan) }}

                                @endif

                            </td>

                            <td>

    <div class="pembukuan-aset-aksi">

        {{-- DETAIL ASET --}}

        <a href="{{ route(
            'pembukuan.akun.aset.show',
            $aset->id
        ) }}"
           class="pembukuan-aset-btn-detail">

            Detail

        </a>


        {{-- EDIT ASET --}}

@if ($aset->status === 'aktif')

    <a href="{{ route(
        'pembukuan.akun.aset.edit',
        $aset->id
    ) }}"
       class="pembukuan-aset-btn-edit">

        Edit

    </a>

@else

    <button type="button"
            class="pembukuan-aset-btn-edit"
            disabled>

        Edit

    </button>

@endif


        {{-- HAPUS ASET --}}

<button type="button"
        class="pembukuan-aset-btn-hapus"
        data-id="{{ $aset->id }}"
        data-kode="{{ $aset->kode_aset }}"
        data-nama="{{ $aset->nama_aset }}"
        data-nilai="{{ in_array($aset->kelompok_aset, [
            'kas',
            'bank',
            'setara_kas',
        ], true) ? '—' : $formatRupiah($aset->nilai_perolehan) }}"
        data-versi-data="{{ $aset->versi_data }}"
        data-url="{{ route(
            'pembukuan.akun.aset.destroy',
            $aset->id
        ) }}"
       @disabled(
    $aset->status !== 'aktif' ||
    empty($aset->versi_data)
)>

    Hapus

</button>

        {{-- PELEPASAN ASET --}}

<button type="button"
        class="pembukuan-aset-btn-pelepasan"
        data-id="{{ $aset->id }}"
        data-kode="{{ $aset->kode_aset }}"
        data-nama="{{ $aset->nama_aset }}"
        data-kelompok="{{ $daftarKelompok[$aset->kelompok_aset] ?? $aset->kelompok_aset }}"
        data-peruntukan="{{ $daftarPeruntukan[$aset->peruntukan] ?? $aset->peruntukan }}"
        data-nilai="{{ $formatRupiah($aset->nilai_perolehan) }}"
        data-tanggal-perolehan="{{ $aset->tanggal_perolehan?->format('Y-m-d') }}"
        data-tahun-perolehan="{{ $aset->tahun_perolehan }}"
        data-versi-data="{{ $aset->versi_data }}"
        data-url="{{ route(
            'pembukuan.akun.aset.pelepasan',
            $aset->id
                ) }}"
        @disabled(
            $aset->status !== 'aktif' ||
            empty($aset->versi_data) ||
            in_array(
                $aset->kelompok_aset,
                ['kas', 'bank', 'setara_kas'],
                true
            )
        )>

    Pelepasan

</button>

    </div>

</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="pembukuan-aset-empty">

                                    <div class="pembukuan-aset-empty-icon">
                                        💰
                                    </div>

                                    <h3>Data aset tidak ditemukan</h3>

                                    <p>
                                       Belum ada aset yang sesuai
dengan pencarian atau filter.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

<tfoot>
    <tr class="pembukuan-aset-total-row">

        <td colspan="6"
    class="pembukuan-aset-total-label">

            @if ($status === 'aktif')

    TOTAL NILAI ASET NONKAS AKTIF

@elseif ($status === 'dilepas')

    TOTAL NILAI PEROLEHAN ASET DILEPAS

@else

    TOTAL NILAI PEROLEHAN ASET NONKAS

@endif

        </td>

        <td class="pembukuan-aset-total-nilai">

            {{ $formatRupiah($totalNilaiAset) }}

        </td>

        <td></td>

    </tr>
</tfoot>

</table>

        </div>


        {{-- PAGINATION --}}

        @if ($daftarAset->hasPages())

            <div class="pembukuan-aset-pagination">

                {{ $daftarAset->links() }}

            </div>

        @endif

    </div>

</div>

@endsection