
@extends('layouts.app')

@section('page-title', 'Order')

@section('content')

<div class="layanan-page order-page">

    <div class="layanan-header">

        <h1>Order</h1>

        <p>
            Kelola order pekerjaan, estimasi biaya,
            dan dokumen transaksi klien pada eNotarius.
        </p>

    </div>

    @php
        $menuOrder = [
            
            [
                'nama' => 'Estimasi Biaya',
                'icon' => '🧮',
                'deskripsi' => 'Perhitungan estimasi biaya layanan.',
                'slug' => 'estimasi-biaya'
            ],
            [
                'nama' => 'Buat Order',
                'icon' => '📋',
                'deskripsi' => 'Buat dan kelola order pekerjaan baru.',
                'slug' => 'buat-order'
            ],
            [
                'nama' => 'Invoice',
                'icon' => '🧾',
                'deskripsi' => 'Pembuatan dan pengelolaan invoice.',
                'slug' => 'invoice'
            ],
            [
                'nama' => 'Kwitansi',
                'icon' => '💳',
                'deskripsi' => 'Bukti penerimaan pembayaran klien.',
                'slug' => 'kwitansi'
            ],
            [
    'nama' => 'Master Dokumen',
    'icon' => '📂',
    'deskripsi' => 'Pengelolaan referensi dokumen.',
    'slug' => 'master-dokumen'
],
            [
                'nama' => 'Tanda Terima',
                'icon' => '📥',
                'deskripsi' => 'Pencatatan penerimaan dokumen.',
                'slug' => 'tanda-terima'
            ],
            [
                'nama' => 'Serah Terima',
                'icon' => '🤝',
                'deskripsi' => 'Pencatatan penyerahan dokumen.',
                'slug' => 'serah-terima'
            ]
        ];
    @endphp

    <div class="layanan-grid order-grid">

        @foreach($menuOrder as $menu)

            <a href="{{ url('/order/' . $menu['slug']) }}"
               class="layanan-card order-card">

                <div class="layanan-icon">
                    {{ $menu['icon'] }}
                </div>

                <h3>{{ $menu['nama'] }}</h3>

                <p>{{ $menu['deskripsi'] }}</p>

            </a>

        @endforeach

    </div>

</div>

@endsection
