@extends('layouts.app')

@section('page-title', 'Transaksi Pembukuan')

@section('content')

<div class="pembukuan-akun-page">

    <div class="pembukuan-akun-header">

        <div class="pembukuan-akun-header-info">

            <h1>Transaksi</h1>

            <p>
                Pengelolaan transaksi keuangan
                kantor Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan') }}"
           class="pembukuan-akun-btn-kembali">

            &larr; Kembali ke Pembukuan

        </a>

    </div>

    @php

        $menuTransaksi = [
            [
                'nama' => 'Pemasukan',
                'icon' => '&#128229;',
                'deskripsi' => 'Pencatatan pemasukan keuangan kantor.',
                'slug' => 'pemasukan',
            ],
            [
                'nama' => 'Pengeluaran',
                'icon' => '&#128228;',
                'deskripsi' => 'Pencatatan pengeluaran keuangan kantor.',
                'slug' => 'pengeluaran',
            ],
            [
                'nama' => 'Tambah Modal',
                'icon' => '&#128176;',
                'deskripsi' => 'Pencatatan penambahan modal pemilik.',
                'slug' => 'tambah-modal',
            ],
            [
                'nama' => 'Tarik Modal',
                'icon' => '&#128184;',
                'deskripsi' => 'Pencatatan penarikan modal pemilik.',
                'slug' => 'tarik-modal',
            ],
            [
                'nama' => 'Penyesuaian',
                'icon' => '&#9878;',
                'deskripsi' => 'Pencatatan jurnal penyesuaian pembukuan.',
                'slug' => 'penyesuaian',
            ],
            [
                'nama' => 'Set Modal Awal',
                'icon' => '&#127974;',
                'deskripsi' => 'Penetapan saldo awal pembukuan kantor.',
                'slug' => 'modal-awal',
            ],
        ];

    @endphp

    <div class="pembukuan-akun-grid">

        @foreach ($menuTransaksi as $menu)

            @php
                $namaRoute = 'pembukuan.transaksi.' . $menu['slug'];
            @endphp

            @if (\Illuminate\Support\Facades\Route::has($namaRoute))

                <a href="{{ route($namaRoute) }}"
                   class="pembukuan-akun-card pembukuan-akun-card-aktif">

                    <div class="pembukuan-akun-icon">
                        {!! $menu['icon'] !!}
                    </div>

                    <h3>{{ $menu['nama'] }}</h3>

                    <p>{{ $menu['deskripsi'] }}</p>

                </a>

            @else

                <div class="pembukuan-akun-card">

                    <div class="pembukuan-akun-icon">
                        {!! $menu['icon'] !!}
                    </div>

                    <h3>{{ $menu['nama'] }}</h3>

                    <p>{{ $menu['deskripsi'] }}</p>

                </div>

            @endif

        @endforeach

    </div>

</div>

@endsection