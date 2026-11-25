
@extends('layouts.app')

@section('title', 'Detail Rekanan Notaris & PPAT')
@section('page-title', 'Rekanan Notaris & PPAT')

@section('content')

<div class="client-page">

    {{-- HEADER --}}
    <div class="client-header">
        <div>
            <a href="{{ route('input-data.rekanan-notaris-ppat') }}"
               class="client-back">
                ← Kembali ke Daftar Rekanan
            </a>

            <h2>Detail Rekanan Notaris & PPAT</h2>

            <p>
                Informasi identitas, wilayah kerja,
                SK pengangkatan, alamat, dan kontak rekanan.
            </p>
        </div>

        <a href="{{ route('input-data.rekanan-notaris-ppat.edit', $rekanan->id) }}"
           class="client-add-button">
            Edit Rekanan
        </a>
    </div>

    <div class="client-table-card">

        {{-- 01. IDENTITAS --}}
        <h3 class="client-detail-section">
            01. Identitas Rekanan
        </h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Nama Rekanan</label>
                <p>{{ $rekanan->nama ?: '-' }}</p>
            </div>
        </div>

        {{-- 02. WILAYAH KERJA --}}
        <h3 class="client-detail-section">
            02. Wilayah Kerja
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Provinsi</label>
                <p id="detail-wilayah-province"
                   data-id="{{ $rekanan->wilayah_province_id }}">
                    {{ $rekanan->wilayah_province_id ?: '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Kabupaten/Kota</label>
                <p id="detail-wilayah-regency"
                   data-id="{{ $rekanan->wilayah_regency_id }}">
                    {{ $rekanan->wilayah_regency_id ?: '-' }}
                </p>
            </div>

        </div>

        {{-- 03. SK NOTARIS --}}
        <h3 class="client-detail-section">
            03. SK Pengangkatan Notaris
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor SK Notaris</label>
                <p>{{ $rekanan->sk_notaris_nomor ?: '-' }}</p>
            </div>

            <div class="form-group">
                <label>Tanggal SK Notaris</label>
                <p>
                    {{ $rekanan->sk_notaris_tanggal
                        ? $rekanan->sk_notaris_tanggal->format('d-m-Y')
                        : '-' }}
                </p>
            </div>

        </div>

        {{-- 04. SK PPAT --}}
        <h3 class="client-detail-section">
            04. SK Pengangkatan PPAT
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor SK PPAT</label>
                <p>{{ $rekanan->sk_ppat_nomor ?: '-' }}</p>
            </div>

            <div class="form-group">
                <label>Tanggal SK PPAT</label>
                <p>
                    {{ $rekanan->sk_ppat_tanggal
                        ? $rekanan->sk_ppat_tanggal->format('d-m-Y')
                        : '-' }}
                </p>
            </div>

        </div>

        {{-- 05. ALAMAT --}}
        <h3 class="client-detail-section">
            05. Alamat Rekanan
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Provinsi</label>
                <p id="detail-province"
                   data-id="{{ $rekanan->province_id }}">
                    {{ $rekanan->province_id ?: '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Kabupaten/Kota</label>
                <p id="detail-regency"
                   data-id="{{ $rekanan->regency_id }}">
                    {{ $rekanan->regency_id ?: '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Kecamatan</label>
                <p id="detail-district"
                   data-id="{{ $rekanan->district_id }}">
                    {{ $rekanan->district_id ?: '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Desa/Kelurahan</label>
                <p id="detail-village"
                   data-id="{{ $rekanan->village_id }}">
                    {{ $rekanan->village_id ?: '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Jalan / Alamat Lengkap</label>
                <p>{{ $rekanan->jalan ?: '-' }}</p>
            </div>

            <div class="form-group">
                <label>RT / RW</label>
                <p>
                    {{ $rekanan->rt ?: '-' }}
                    /
                    {{ $rekanan->rw ?: '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Kode Pos</label>
                <p>{{ $rekanan->kode_pos ?: '-' }}</p>
            </div>

        </div>

        {{-- 06. KONTAK --}}
        <h3 class="client-detail-section">
            06. Informasi Kontak
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor Telepon / HP</label>
                <p>{{ $rekanan->no_telp ?: '-' }}</p>
            </div>

            <div class="form-group">
                <label>Email</label>
                <p>{{ $rekanan->email ?: '-' }}</p>
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="form-actions">

            <a href="{{ route('input-data.rekanan-notaris-ppat') }}"
               class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('input-data.rekanan-notaris-ppat.edit', $rekanan->id) }}"
               class="client-add-button">
                Edit Rekanan
            </a>

        </div>

    </div>
</div>

@endsection
