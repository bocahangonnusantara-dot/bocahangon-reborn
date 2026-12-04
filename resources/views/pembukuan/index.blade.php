
@extends('layouts.app')

@section('page-title', 'Pembukuan')

@section('content')

@php
    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $nilaiStatistik = array_map(fn($k) => $ringkasan[$k], ['saldoAkhir','masuk','keluar','hasil','hutang','piutang']);
    $rupiah = static function ($nilai) {
        $parts = explode('.', ltrim((string)$nilai, '-'), 2);
        $angka = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $parts[0]);
        $sen = str_pad($parts[1] ?? '', 2, '0');
        return (str_starts_with((string)$nilai, '-') ? '-' : '').'Rp '.$angka.($sen !== '00' ? ','.$sen : '');
    };
    $maksGrafik = max(1, ...array_map(fn($r) => max((float)$r['masuk'], (float)$r['keluar']), array_values($grafik)));

    $statistik = [
        [
            'nama' => 'Saldo Kas & Bank',
            'icon' => '💰',
            'warna' => 'biru',
            'keterangan' => 'Saldo kas dan rekening bank',
        ],
        [
            'nama' => 'Total Pemasukan',
            'icon' => '📈',
            'warna' => 'hijau',
            'keterangan' => 'Arus kas masuk pada periode terpilih',
        ],
        [
            'nama' => 'Total Pengeluaran',
            'icon' => '📉',
            'warna' => 'merah',
            'keterangan' => 'Arus kas keluar pada periode terpilih',
        ],
        [
            'nama' => 'Laba / Rugi',
            'icon' => '📊',
            'warna' => 'biru',
            'keterangan' => 'Hasil usaha pada periode terpilih',
        ],
        [
            'nama' => 'Total Hutang',
            'icon' => '📤',
            'warna' => 'oranye',
            'keterangan' => 'Saldo hutang yang belum dilunasi',
        ],
        [
            'nama' => 'Total Piutang',
            'icon' => '📥',
            'warna' => 'ungu',
            'keterangan' => 'Saldo piutang yang belum diterima',
        ],
    ];

    $menuPembukuan = [
        [
    'nama' => 'Akun',
    'icon' => '🗂️',
    'deskripsi' => 'Pengelolaan aset dan akun pembukuan.',
    'route' => 'pembukuan.akun',
],
        [
    'nama' => 'Data',
    'icon' => '📁',
    'deskripsi' => 'Pengelolaan data hutang dan piutang.',
    'route' => 'pembukuan.data',
],
        [
    'nama' => 'Transaksi',
    'icon' => '💳',
    'deskripsi' => 'Pencatatan transaksi keuangan kantor.',
    'route' => 'pembukuan.transaksi',
],
        [
            'nama' => 'Laporan Jurnal',
            'icon' => '📊',
            'deskripsi' => 'Pengelolaan jurnal dan laporan keuangan.',
            'route' => 'pembukuan.laporan-jurnal',
        ],
        [
            'nama' => 'SPT Tahunan',
            'icon' => '📑',
            'deskripsi' => 'Pengelolaan pelaporan pajak tahunan.',
            'route' => 'pembukuan.spt-tahunan',
        ],
        [
            'nama' => 'Slip Gaji',
            'icon' => '💵',
            'deskripsi' => 'Pembuatan dan pengelolaan slip gaji.',
            'route' => 'pembukuan.slip-gaji',
        ],
    ];
@endphp

<div class="pembukuan-page"
     id="pembukuanDashboard"
     data-bulan-aktif="{{ $bulanAktif }}"
     data-tahun-aktif="{{ $tahunAktif }}">

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-header">

    <div class="pembukuan-header-info">

        <h1>Pembukuan</h1>

        <p>
            Ringkasan dan pengelolaan keuangan
            kantor Notaris & PPAT.
        </p>

    </div>

    {{-- =========================================
         FILTER PERIODE
    ========================================= --}}

    <div class="pembukuan-filter">

    <span id="pembukuanPeriodeLabel"
          class="pembukuan-periode-label"
          aria-live="polite">

        {{ $bulan[$bulanAktif] }} {{ $tahunAktif }}

    </span>

        <div class="pembukuan-filter-controls">

            <div class="pembukuan-filter-field">

                <label for="pembukuanBulan">
                    Bulan
                </label>

                <select id="pembukuanBulan">

                    @foreach ($bulan as $nomor => $nama)

                        <option value="{{ $nomor }}"
                            @selected($nomor === $bulanAktif)>

                            {{ $nama }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="pembukuan-filter-field">

                <label for="pembukuanTahun">
                    Tahun
                </label>

                <select id="pembukuanTahun">

                    @for ($tahun = now()->year;
                          $tahun >= now()->year - 10;
                          $tahun--)

                        <option value="{{ $tahun }}"
                            @selected($tahun === $tahunAktif)>

                            {{ $tahun }}

                        </option>

                    @endfor

                </select>

            </div>

            <button type="button"
                    class="pembukuan-btn-reset"
                    id="pembukuanResetPeriode">

                Reset

            </button>

        </div>

    </div>

</div>
    {{-- =========================================
         STATISTIK KEUANGAN
    ========================================= --}}

    <div class="pembukuan-statistik-grid">

        @foreach ($statistik as $index => $item)

            <div class="pembukuan-statistik-card">

                <div class="pembukuan-statistik-top">

                    <span class="pembukuan-statistik-label">
                        {{ $item['nama'] }}
                    </span>

                    <div class="pembukuan-statistik-icon
                                pembukuan-icon-{{ $item['warna'] }}">

                        {{ $item['icon'] }}

                    </div>

                </div>

                <div class="pembukuan-statistik-nilai" title="{{ $item['keterangan'] }}" @if($index === 3 && bccomp($nilaiStatistik[$index], '0', 2) < 0) style="color:#b91c1c" @endif>
                    {{ $rupiah($nilaiStatistik[$index]) }}
                </div>

                <div class="pembukuan-statistik-keterangan">
                    {{ $item['keterangan'] }}
                </div>

            </div>

        @endforeach

    </div>


    {{-- =========================================
         GRAFIK KEUANGAN
    ========================================= --}}
<div class="pembukuan-ringkasan-grid">
    <div class="pembukuan-panel">

        <div class="pembukuan-panel-header">

            <div>

                <h2>Grafik Pemasukan dan Pengeluaran</h2>

                <p>
                    Ringkasan arus kas kantor
                    selama tahun terpilih.
                </p>

            </div>

            <div class="pembukuan-grafik-legenda">

                <span>
                    <i class="pembukuan-legenda-pemasukan"></i>
                    Pemasukan
                </span>

                <span>
                    <i class="pembukuan-legenda-pengeluaran"></i>
                    Pengeluaran
                </span>

            </div>

        </div>

        <div class="pembukuan-grafik">

            <div class="pembukuan-grafik-area">

                @if(collect($grafik)->contains(fn($r) => bccomp($r['masuk'],'0',2) > 0 || bccomp($r['keluar'],'0',2) > 0))
                    <div class="pembukuan-grafik-batang" aria-label="Arus kas bulanan">
                        @foreach($grafik as $nomor => $r)
                            <div class="pembukuan-grafik-pasangan" title="{{ $bulan[$nomor] }}: Masuk {{ $rupiah($r['masuk']) }}, Keluar {{ $rupiah($r['keluar']) }}">
                                <span class="pembukuan-legenda-pemasukan" style="height:{{ 100*(float)$r['masuk']/$maksGrafik }}%"></span>
                                <span class="pembukuan-legenda-pengeluaran" style="height:{{ 100*(float)$r['keluar']/$maksGrafik }}%"></span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="pembukuan-grafik-kosong"><div class="pembukuan-empty-icon">📊</div><strong>Belum ada arus kas pada tahun terpilih</strong></div>
                @endif

            </div>

            <div class="pembukuan-grafik-bulan">

                @foreach ($bulan as $nama)

                    <span>
                        {{ substr($nama, 0, 3) }}
                    </span>

                @endforeach

            </div>

        </div>

    </div>


    {{-- =========================================
         TRANSAKSI TERAKHIR
    ========================================= --}}

    <div class="pembukuan-panel">

        <div class="pembukuan-panel-header">

            <div>

                <h2>Transaksi Terakhir</h2>

                <p>
                    Ringkasan transaksi keuangan
                    pada periode terpilih.
                </p>

            </div>

        </div>

        <div class="pembukuan-table-wrapper">

            <table class="pembukuan-table">

                <thead>

    <tr>
        <th>Tanggal</th>

        <th>Uraian Transaksi</th>

        <th class="pembukuan-text-right">
            Nominal
        </th>
    </tr>

</thead>

                <tbody>
                    @forelse($transaksi as $trx)
                        <tr>
                            <td>{{ $trx->tanggal_transaksi->format('d-m-Y') }}</td>
                            <td>{{ $trx->uraian }}<br><small>{{ $trx->nomor_transaksi }}@if($trx->status === 'dibatalkan') · Dibatalkan @endif @if($trx->transaksi_asal_id) · Pembalik @endif</small></td>
                            <td class="pembukuan-text-right" title="Total debit jurnal (bukan arus kas)">{{ $rupiah($trx->total_nominal) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="pembukuan-table-empty"><div class="pembukuan-empty-icon">📋</div><strong>Belum ada transaksi pada periode terpilih</strong></div></td></tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</div>
    {{-- =========================================
         NAVIGASI MENU PEMBUKUAN
    ========================================= --}}

    <div class="pembukuan-menu-section">

        <div class="pembukuan-menu-header">

            <h2>Menu Pembukuan</h2>

            <p>
                Pengelolaan administrasi keuangan kantor.
            </p>

        </div>

        <div class="pembukuan-menu-grid">

          
@foreach ($menuPembukuan as $menu)

    @if (isset($menu['route']))

        <a href="{{ route($menu['route']) }}"
           class="pembukuan-menu-card pembukuan-menu-card-aktif">

    @else

        <div class="pembukuan-menu-card">

    @endif

        <div class="pembukuan-menu-icon">

            {{ $menu['icon'] }}

        </div>

        <div class="pembukuan-menu-info">

            <h3>{{ $menu['nama'] }}</h3>

            <p>{{ $menu['deskripsi'] }}</p>

        </div>

    @if (isset($menu['route']))

        </a>

    @else

        </div>

    @endif

@endforeach


        </div>

    </div>

</div>

@endsection
