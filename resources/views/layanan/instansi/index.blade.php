
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page instansi-page">

    <div class="layanan-header">

        <a href="{{ url('/layanan') }}">
            ← Kembali ke Master Layanan
        </a>

        <h1>Instansi</h1>

        <p>
            Daftar instansi terkait layanan
            Notaris dan PPAT.
        </p>

    </div>

    @php
        $instansi = [
            [
                'nama' => 'BPN',
                'icon' => '🏛️',
                'deskripsi' => 'Layanan pertanahan.',
                'slug' => 'bpn'
            ],
            [
                'nama' => 'BAPENDA',
                'icon' => '📋',
                'deskripsi' => 'Layanan BPHTB dan PBB.',
                'slug' => 'bapenda'
            ],
            [
                'nama' => 'Kantor Pajak Pratama (KPP)',
                'icon' => '📑',
                'deskripsi' => 'Layanan PPh dan NPWP.',
                'slug' => 'kpp'
            ],
            [
                'nama' => 'KEMENKUM RI',
                'icon' => '⚖️',
                'deskripsi' => 'Layanan administrasi hukum.',
                'slug' => 'kemenkum'
            ],
            [
                'nama' => 'Perijinan',
                'icon' => '📄',
                'deskripsi' => 'Layanan perizinan.',
                'slug' => 'perijinan'
            ],
            [
                'nama' => 'Desa/Kelurahan',
                'icon' => '🏘️',
                'deskripsi' => 'Layanan administrasi desa.',
                'slug' => 'desa-kelurahan'
            ],
            [
                'nama' => 'Kecamatan',
                'icon' => '🏢',
                'deskripsi' => 'Layanan administrasi kecamatan.',
                'slug' => 'kecamatan'
            ]
        ];
    @endphp

    <div class="layanan-grid instansi-grid">

        @foreach($instansi as $item)

            <a href="{{ url('/layanan/instansi/' . $item['slug']) }}"
               class="layanan-card instansi-card">

                <div class="layanan-icon">
                    {{ $item['icon'] }}
                </div>

                <h3>{{ $item['nama'] }}</h3>

                <p>{{ $item['deskripsi'] }}</p>

            </a>

        @endforeach

    </div>

</div>

@endsection
