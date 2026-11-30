
@extends('layouts.app')

@section('page-title', 'Akun Pembukuan')

@section('content')

<div class="pembukuan-akun-page">

    {{-- =========================================
         HEADER AKUN
    ========================================= --}}

    <div class="pembukuan-akun-header">

        <div class="pembukuan-akun-header-info">

            <h1>Akun</h1>

            <p>
                Pengelolaan aset dan akun pembukuan
                kantor Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan') }}"
           class="pembukuan-akun-btn-kembali">

            ← Kembali ke Pembukuan

        </a>

    </div>

    {{-- =========================================
         DAFTAR MENU AKUN
    ========================================= --}}

    @php

        $menuAkun = [
            [
    'nama' => 'Aset',
    'icon' => '💰',
    'deskripsi' => 'Pengelolaan aset usaha dan harta pribadi.',
    'slug' => 'aset',
    'route' => 'pembukuan.akun.aset',
],
            [
    'nama' => 'Akun Modal',
    'icon' => '🏦',
    'deskripsi' => 'Pengelolaan akun modal pemilik.',
    'slug' => 'modal',
    'route' => 'pembukuan.akun.modal',
],
            [
                'nama' => 'Akun Pemasukan',
                'icon' => '📈',
                'deskripsi' => 'Pengelolaan akun pendapatan kantor.',
                'slug' => 'pemasukan',
            ],
            [
                'nama' => 'Akun Pengeluaran',
                'icon' => '📉',
                'deskripsi' => 'Pengelolaan akun biaya dan beban kantor.',
                'slug' => 'pengeluaran',
            ],
            [
                'nama' => 'Akun Hutang',
                'icon' => '📤',
                'deskripsi' => 'Pengelolaan akun kewajiban kantor.',
                'slug' => 'hutang',
            ],
            [
                'nama' => 'Akun Piutang',
                'icon' => '📥',
                'deskripsi' => 'Pengelolaan akun tagihan kantor.',
                'slug' => 'piutang',
            ],
        ];

    @endphp

    <div class="pembukuan-akun-grid">

    @foreach ($menuAkun as $menu)

        @if (isset($menu['route']))

            <a href="{{ route($menu['route']) }}"
               class="pembukuan-akun-card pembukuan-akun-card-aktif">

                <div class="pembukuan-akun-icon">

                    {{ $menu['icon'] }}

                </div>

                <h3>{{ $menu['nama'] }}</h3>

                <p>{{ $menu['deskripsi'] }}</p>

            </a>

        @else

            <div class="pembukuan-akun-card">

                <div class="pembukuan-akun-icon">

                    {{ $menu['icon'] }}

                </div>

                <h3>{{ $menu['nama'] }}</h3>

                <p>{{ $menu['deskripsi'] }}</p>

            </div>

        @endif

    @endforeach

</div>

@endsection
