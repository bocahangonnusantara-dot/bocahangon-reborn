
@extends('layouts.app')

@section('content')

<div class="client-page">

    <div class="client-page">

    {{-- HEADER EDIT KLIEN PERORANGAN --}}
    <x-page-header
        title="Edit Klien Perorangan"
        description="Perbarui identitas, alamat, kontak, dan dokumen klien perorangan."
        :back-url="route('input-data.klien-perorangan.show', $client)"
        back-label="Kembali ke Detail Klien"
    />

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
          action="{{ route('input-data.klien-perorangan.update', $client) }}"
          enctype="multipart/form-data"
          class="client-table-card">

        @csrf
        @method('PUT')

        <h3>01. Identitas Klien</h3>

        <div class="form-grid mt-5">

            <div class="form-group">
                <label for="nama">Nama Lengkap *</label>
                <input id="nama" type="text" name="nama"
                       value="{{ old('nama', $client->nama) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="tempat_lahir">Tempat Lahir</label>
                <input id="tempat_lahir" type="text"
                       name="tempat_lahir"
                       value="{{ old('tempat_lahir', $client->tempat_lahir) }}">
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input id="tanggal_lahir" type="date"
                       name="tanggal_lahir"
                       value="{{ old('tanggal_lahir', $client->tanggal_lahir?->format('Y-m-d')) }}">
            </div>

            <div class="form-group">
                <label for="warga_negara">Warga Negara *</label>
                <input id="warga_negara" type="text"
                       name="warga_negara"
                       value="{{ old('warga_negara', $client->warga_negara) }}"
                       required>
            </div>

            <div class="form-group form-full">
                <label for="pekerjaan">Pekerjaan</label>
                <input id="pekerjaan" type="text"
                       name="pekerjaan"
                       value="{{ old('pekerjaan', $client->pekerjaan) }}">
            </div>

        </div>

        <h3 class="client-detail-section">02. Alamat Klien</h3>

        <div class="form-grid mt-5">

            <div class="form-group">
                <label for="province_id">Provinsi</label>
                <select id="province_id" name="province_id"
                        data-selected="{{ old('province_id', $client->province_id) }}">
                    <option value="">Pilih Provinsi</option>
                </select>
            </div>

            <div class="form-group">
                <label for="regency_id">Kabupaten / Kota</label>
                <select id="regency_id" name="regency_id"
                        data-selected="{{ old('regency_id', $client->regency_id) }}">
                    <option value="">Pilih Kabupaten / Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label for="district_id">Kecamatan</label>
                <select id="district_id" name="district_id"
                        data-selected="{{ old('district_id', $client->district_id) }}">
                    <option value="">Pilih Kecamatan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="village_id">Desa / Kelurahan</label>
                <select id="village_id" name="village_id"
                        data-selected="{{ old('village_id', $client->village_id) }}">
                    <option value="">Pilih Desa / Kelurahan</option>
                </select>
            </div>

            <div class="form-group form-full">
                <label for="jalan">Jalan / Alamat Lengkap</label>
                <textarea id="jalan" name="jalan" rows="3">{{ old('jalan', $client->jalan) }}</textarea>
            </div>

            <div class="form-group">
                <label for="rt">RT</label>
                <input id="rt" type="text" name="rt"
                       maxlength="3"
                       value="{{ old('rt', $client->rt) }}">
            </div>

            <div class="form-group">
                <label for="rw">RW</label>
                <input id="rw" type="text" name="rw"
                       maxlength="3"
                       value="{{ old('rw', $client->rw) }}">
            </div>

            <div class="form-group">
                <label for="kode_pos">Kode Pos</label>
                <input id="kode_pos" type="text" name="kode_pos"
                       maxlength="10"
                       value="{{ old('kode_pos', $client->kode_pos) }}">
            </div>

        </div>

        <h3 class="client-detail-section">
            03. Identitas Administrasi & Kontak
        </h3>

        <div class="form-grid mt-5">

            <div class="form-group">
                <label for="nik">Nomor KTP / NIK</label>
                <input id="nik" type="text" name="nik"
                       maxlength="16" inputmode="numeric"
                       value="{{ old('nik', $client->nik) }}">
            </div>

            <div class="form-group">
                <label for="npwp">Nomor NPWP</label>
                <input id="npwp" type="text" name="npwp"
                       maxlength="20"
                       value="{{ old('npwp', $client->npwp) }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email', $client->email) }}">
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input id="no_hp" type="tel" name="no_hp"
                       value="{{ old('no_hp', $client->no_hp) }}">
            </div>

        </div>

        <h3 class="client-detail-section">04. Dokumen Klien</h3>

        @if ($client->dokumen_path)
            <p class="mt-4 mb-3">
                Dokumen saat ini:
                <a href="{{ route('input-data.klien-perorangan.document', $client) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="client-document-link">
                    Lihat Dokumen
                </a>
            </p>
        @endif

        <div class="form-group mt-5">
            <label for="dokumen">Ganti / Upload Dokumen</label>
            <input id="dokumen" type="file" name="dokumen"
                   accept=".pdf,.jpg,.jpeg,.png">
            <small>
                PDF, JPG, PNG. Maksimal 5 MB.
                Kosongkan jika tidak ingin mengganti dokumen.
            </small>
        </div>

        <div class="flex justify-end gap-3 border-t mt-8 pt-6">

            <a href="{{ route('input-data.klien-perorangan.show', $client) }}"
               class="client-filter-reset">
                Batal
            </a>

            <button type="submit" class="client-add-button border-0 cursor-pointer">
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>

@endsection
