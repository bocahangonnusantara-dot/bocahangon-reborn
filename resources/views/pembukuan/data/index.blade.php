@extends('layouts.app')

@section('page-title', 'Data Pembukuan')

@section('content')

<div class="pembukuan-akun-page">

    {{-- =========================================
         HEADER DATA PEMBUKUAN
    ========================================= --}}

    <div class="pembukuan-akun-header">

        <div class="pembukuan-akun-header-info">

            <h1>Data</h1>

            <p>
                Pengelolaan data hutang dan piutang
                kantor Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan') }}"
           class="pembukuan-akun-btn-kembali">

            ← Kembali ke Pembukuan

        </a>

    </div>


    {{-- =========================================
         DAFTAR MENU DATA
    ========================================= --}}

    @php

        $menuData = [

            [
    'nama' => 'Data Hutang',
    'icon' => '📤',
    'deskripsi' => 'Pengelolaan data kewajiban kantor kepada pihak lain.',
    'slug' => 'hutang',
    'route' => 'pembukuan.data.hutang',
],

            [
    'nama' => 'Data Piutang',
    'icon' => '📥',
    'deskripsi' => 'Pengelolaan data hak tagih kantor kepada pihak lain.',
    'slug' => 'piutang',
    'route' => 'pembukuan.data.piutang',
],
            ['nama'=>'Dana Titipan Klien','icon'=>'💰','deskripsi'=>'Penerimaan titipan berdasarkan alokasi Kwitansi.','slug'=>'dana-titipan','route'=>'pembukuan.data.dana-titipan'],

        ];

    @endphp


    <div class="pembukuan-akun-grid">

        @foreach ($menuData as $menu)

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

</div>

@endsection