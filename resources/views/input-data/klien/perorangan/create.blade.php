
@extends('layouts.app')

@section('content')
<div class="client-page" data-klien-perorangan>

    <div class="client-header client-header-bh">
        <div>
            <a href="{{ route('input-data.klien-perorangan') }}"
               class="client-back">
                &larr; Kembali ke Daftar Klien
            </a>

            <h2>Tambah Klien Perorangan</h2>
            <p>Formulir identitas dan dokumen klien.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 mb-5 text-red-700">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('input-data.klien-perorangan.store') }}"
          enctype="multipart/form-data"
          class="client-table-card">

        @csrf

        <h3 class="text-lg font-bold text-slate-800 mb-5">
            01. Identitas Klien
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label for="nama">Nama Lengkap *</label>
                <input id="nama" type="text" name="nama"
                       value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label for="tempat_lahir">Tempat Lahir</label>
                <input id="tempat_lahir" type="text"
                       name="tempat_lahir"
                       value="{{ old('tempat_lahir') }}">
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input id="tanggal_lahir" type="date"
                       name="tanggal_lahir"
                       value="{{ old('tanggal_lahir') }}">
            </div>

            <div class="form-group">
                <label for="warga_negara">Warga Negara</label>
                <input id="warga_negara" type="text"
                       name="warga_negara"
                       value="{{ old('warga_negara', 'Indonesia') }}">
            </div>

            <div class="form-group form-full">
                <label for="pekerjaan">Pekerjaan</label>
                <input id="pekerjaan" type="text"
                       name="pekerjaan"
                       value="{{ old('pekerjaan') }}">
            </div>

        </div>

        <h3 class="text-lg font-bold text-slate-800 mt-8 mb-5 border-t pt-6">
            02. Alamat Klien
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label for="province_id">Provinsi</label>
                <select id="province_id" name="province_id"
                        data-selected="{{ old('province_id') }}">
                    <option value="">Pilih Provinsi</option>
                </select>
            </div>

            <div class="form-group">
                <label for="regency_id">Kabupaten / Kota</label>
                <select id="regency_id" name="regency_id"
                        data-selected="{{ old('regency_id') }}">
                    <option value="">Pilih Kabupaten / Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label for="district_id">Kecamatan</label>
                <select id="district_id" name="district_id"
                        data-selected="{{ old('district_id') }}">
                    <option value="">Pilih Kecamatan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="village_id">Desa / Kelurahan</label>
                <select id="village_id" name="village_id"
                        data-selected="{{ old('village_id') }}">
                    <option value="">Pilih Desa / Kelurahan</option>
                </select>
            </div>

            <div class="form-group form-full">
                <label for="jalan">Jalan / Alamat Lengkap</label>
                <textarea id="jalan" name="jalan" rows="3">{{ old('jalan') }}</textarea>
            </div>

            <div class="form-group">
                <label for="rt">RT</label>
                <input id="rt" type="text" name="rt"
                       maxlength="3" value="{{ old('rt') }}">
            </div>

            <div class="form-group">
                <label for="rw">RW</label>
                <input id="rw" type="text" name="rw"
                       maxlength="3" value="{{ old('rw') }}">
            </div>

            <div class="form-group">
                <label for="kode_pos">Kode Pos</label>
                <input id="kode_pos" type="text"
                       name="kode_pos" maxlength="10"
                       value="{{ old('kode_pos') }}">
            </div>

        </div>

        <h3 class="text-lg font-bold text-slate-800 mt-8 mb-5 border-t pt-6">
            03. Identitas Administrasi & Kontak
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label for="nik">Nomor KTP / NIK</label>
                <input id="nik" type="text" name="nik"
                       maxlength="16" inputmode="numeric"
                       value="{{ old('nik') }}">
            </div>

            <div class="form-group">
                <label for="npwp">Nomor NPWP</label>
                <input id="npwp" type="text" name="npwp"
                       maxlength="20"
                       value="{{ old('npwp') }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input id="no_hp" type="tel" name="no_hp"
                       value="{{ old('no_hp') }}">
            </div>

        </div>

        <h3 class="text-lg font-bold text-slate-800 mt-8 mb-5 border-t pt-6">
            04. Dokumen Klien
        </h3>

        <div class="form-group">
            <label for="dokumen">Upload Dokumen</label>
            <input id="dokumen" type="file"
                   name="dokumen"
                   accept=".pdf,.jpg,.jpeg,.png">

            <small>Format PDF, JPG, atau PNG. Maksimal 5 MB.</small>
        </div>

        <div class="flex justify-end gap-3 border-t mt-8 pt-6">

            <a href="{{ route('input-data.klien-perorangan') }}"
               class="rounded-lg border border-slate-300 px-6 py-3 text-slate-700">
                Batal
            </a>

            <button type="submit"
                    class="rounded-lg bg-blue-600 px-8 py-3 font-semibold text-white hover:bg-blue-700">
                Simpan Klien
            </button>

        </div>

    </form>
</div>
@endsection
