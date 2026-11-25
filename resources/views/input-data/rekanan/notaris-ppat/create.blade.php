
@extends('layouts.app')

@section('title', 'Tambah Rekanan Notaris & PPAT')
@section('page-title', 'Rekanan Notaris & PPAT')

@section('content')

<div class="client-page">

{{-- HEADER TAMBAH REKANAN NOTARIS & PPAT --}}
<div class="rekanan-create-header">

    <a href="{{ route('input-data.rekanan-notaris-ppat') }}"
       class="rekanan-create-back">
        ← Kembali ke Daftar Rekanan
    </a>

    <h1>Tambah Rekanan Notaris & PPAT</h1>

    <p>
        Lengkapi identitas, wilayah kerja,
        SK pengangkatan, dan informasi rekanan.
    </p>

</div>

    <div class="client-table-card">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Data belum dapat disimpan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('input-data.rekanan-notaris-ppat.store') }}"
              method="POST">

            @csrf

            {{-- 01. IDENTITAS --}}
            <h3 class="client-detail-section">
                01. Identitas Rekanan
            </h3>

            <div class="form-group">
                <label for="nama">Nama Rekanan *</label>
                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ old('nama') }}"
                       required>
            </div>

            {{-- 02. WILAYAH KERJA --}}
            <h3 class="client-detail-section">
                02. Wilayah Kerja
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label for="wilayah_province_id">Provinsi</label>
                    <select id="wilayah_province_id"
                            name="wilayah_province_id"
                            data-selected="{{ old('wilayah_province_id') }}">
                        <option value="">Pilih Provinsi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="wilayah_regency_id">
                        Kabupaten/Kota
                    </label>
                    <select id="wilayah_regency_id"
                            name="wilayah_regency_id"
                            data-selected="{{ old('wilayah_regency_id') }}">
                        <option value="">Pilih Kabupaten/Kota</option>
                    </select>
                </div>
            </div>

            {{-- 03. SK NOTARIS --}}
            <h3 class="client-detail-section">
                03. SK Pengangkatan Notaris
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label for="sk_notaris_nomor">Nomor SK Notaris</label>
                    <input type="text"
                           id="sk_notaris_nomor"
                           name="sk_notaris_nomor"
                           value="{{ old('sk_notaris_nomor') }}">
                </div>

                <div class="form-group">
                    <label for="sk_notaris_tanggal">
                        Tanggal SK Notaris
                    </label>
                    <input type="date"
                           id="sk_notaris_tanggal"
                           name="sk_notaris_tanggal"
                           value="{{ old('sk_notaris_tanggal') }}">
                </div>
            </div>

            {{-- 04. SK PPAT --}}
            <h3 class="client-detail-section">
                04. SK Pengangkatan PPAT
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label for="sk_ppat_nomor">Nomor SK PPAT</label>
                    <input type="text"
                           id="sk_ppat_nomor"
                           name="sk_ppat_nomor"
                           value="{{ old('sk_ppat_nomor') }}">
                </div>

                <div class="form-group">
                    <label for="sk_ppat_tanggal">
                        Tanggal SK PPAT
                    </label>
                    <input type="date"
                           id="sk_ppat_tanggal"
                           name="sk_ppat_tanggal"
                           value="{{ old('sk_ppat_tanggal') }}">
                </div>
            </div>

            
{{-- 05. ALAMAT --}}
<h3 class="client-detail-section">
    05. Alamat Rekanan
</h3>

<div class="form-grid" data-wilayah-group>

    <div class="form-group">
        <label for="province_id">Provinsi</label>
        <select id="province_id"
                name="province_id"
                data-wilayah="province"
                data-selected="{{ old('province_id') }}">
            <option value="">Pilih Provinsi</option>
        </select>
    </div>

    <div class="form-group">
        <label for="regency_id">Kabupaten/Kota</label>
        <select id="regency_id"
                name="regency_id"
                data-wilayah="regency"
                data-selected="{{ old('regency_id') }}">
            <option value="">Pilih Kabupaten/Kota</option>
        </select>
    </div>

    <div class="form-group">
        <label for="district_id">Kecamatan</label>
        <select id="district_id"
                name="district_id"
                data-wilayah="district"
                data-selected="{{ old('district_id') }}">
            <option value="">Pilih Kecamatan</option>
        </select>
    </div>

    <div class="form-group">
        <label for="village_id">Desa/Kelurahan</label>
        <select id="village_id"
                name="village_id"
                data-wilayah="village"
                data-selected="{{ old('village_id') }}">
            <option value="">Pilih Desa/Kelurahan</option>
        </select>
    </div>

    <div class="form-group">
        <label for="jalan">Jalan / Alamat Lengkap</label>
        <textarea id="jalan"
                  name="jalan"
                  rows="3">{{ old('jalan') }}</textarea>
    </div>

    <div class="form-group">
        <label for="rt">RT</label>
        <input type="text"
               id="rt"
               name="rt"
               maxlength="3"
               value="{{ old('rt') }}">
    </div>

    <div class="form-group">
        <label for="rw">RW</label>
        <input type="text"
               id="rw"
               name="rw"
               maxlength="3"
               value="{{ old('rw') }}">
    </div>

    <div class="form-group">
        <label for="kode_pos">Kode Pos</label>
        <input type="text"
               id="kode_pos"
               name="kode_pos"
               maxlength="10"
               value="{{ old('kode_pos') }}">
    </div>

</div>


            {{-- 06. KONTAK --}}
            <h3 class="client-detail-section">
                06. Informasi Kontak
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label for="no_telp">Nomor Telepon / HP</label>
                    <input type="text"
                           id="no_telp"
                           name="no_telp"
                           value="{{ old('no_telp') }}">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('input-data.rekanan-notaris-ppat') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="client-add-button">
                    Simpan Rekanan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
