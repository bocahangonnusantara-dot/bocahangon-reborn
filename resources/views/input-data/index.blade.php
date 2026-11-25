
@extends('layouts.app')

@section('title', 'Input Data')
@section('page-title', 'Input Data')

@section('content')

<div class="input-data-page">

    {{-- HEADER --}}
    <div class="input-data-heading">
        <h2>Input Data</h2>
        <p>
            Pengelolaan data utama kantor Notaris & PPAT.
        </p>
    </div>

    {{-- GRID SUBMENU --}}
    <div class="input-data-grid">

        {{-- NOTARIS & PPAT --}}
        <div class="input-data-card">

            <div class="input-data-icon icon-notaris">
                ⚖️
            </div>

            <h3>Notaris & PPAT</h3>

            <p>
                Pengelolaan profil Notaris dan PPAT.
            </p>

            <div class="input-data-links">
                <a href="{{ route('input-data.notaris-ppat') }}">
                    Data Notaris & PPAT
                </a>
            </div>

        </div>

        {{-- KARYAWAN --}}
        <div class="input-data-card">

            <div class="input-data-icon icon-karyawan">
                👥
            </div>

            <h3>Karyawan</h3>

            <p>
                Pengelolaan data karyawan kantor.
            </p>

            <div class="input-data-links">
                <a href="{{ route('input-data.karyawan') }}">
                    Data Karyawan
                </a>
            </div>

        </div>

        {{-- KLIEN --}}
        <div class="input-data-card">

            <div class="input-data-icon icon-klien">
                📁
            </div>

            <h3>Klien</h3>

            <p>
                Pengelolaan data klien.
            </p>

            <div class="input-data-links">
                <a href="{{ route('input-data.klien-perorangan') }}">
                    Perorangan
                </a>

                <a href="{{ route('input-data.klien-badan-hukum') }}">
                    Badan Hukum
                </a>
            </div>

        </div>

        {{-- REKANAN --}}
        <div class="input-data-card">

            <div class="input-data-icon icon-rekanan">
                🤝
            </div>

            <h3>
                <a href="{{ route('input-data.rekanan-notaris-ppat') }}"
                   class="input-data-title-link">
                    Rekanan
                </a>
            </h3>

            <p>
                Pengelolaan data rekanan kantor.
            </p>

            <div class="input-data-links">
                <a href="{{ route('input-data.rekanan-notaris-ppat') }}">
                    Notaris & PPAT
                </a>

                <a href="{{ route('input-data.rekanan-bank') }}">
                    Bank/Lembaga Keuangan
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
