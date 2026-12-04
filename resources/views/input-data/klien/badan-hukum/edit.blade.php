
@extends('layouts.app')

@section('title', 'Edit Klien Badan Hukum')
@section('page-title', 'Input Data')

@section('content')

<div id="klien-badan-hukum-page" class="client-page">

    {{-- HEADER --}}
    <div class="client-header client-header-bh">
        <div>
            <a href="{{ route('input-data.klien-badan-hukum') }}"
               class="client-back">
                ← Kembali ke Klien Badan Hukum
            </a>

            <h2>Edit Klien Badan Hukum</h2>

            <p>
                Perbarui identitas, dokumen,
                dan Contact Person Badan Hukum.
            </p>
        </div>
    </div>


    <div class="client-table-card bh-form-card">
    @if ($errors->any())
        <div role="alert" class="alert alert-danger">
            <strong>Perubahan belum tersimpan.</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form
    id="formBadanHukum"
    action="{{ route('input-data.klien-badan-hukum.update', ['client' => $klienBadanHukum->id]) }}"
    method="POST"
    enctype="multipart/form-data"
    autocomplete="off"
>
    @csrf
    @method('PUT')

            <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">01</span> Identitas Badan Hukum</h3>

            <div class="form-grid">

    {{-- Jenis Badan Hukum --}}
    <div class="form-group">
        <label for="jenis">
            Jenis Badan Hukum *
        </label>

        <select
            id="jenis"
            name="jenis"
            required
        >
            <option value="">
                Pilih Jenis Badan Hukum
            </option>

            @foreach ([
                'PT',
                'CV',
                'Firma',
                'Koperasi',
                'Yayasan',
                'Perkumpulan'
            ] as $jenis)

                <option
                    value="{{ $jenis }}"
                    @selected(old('jenis', $klienBadanHukum->jenis) === $jenis)
                >
                    {{ $jenis }}
                </option>

            @endforeach
        </select>
    </div>

    {{-- Nama Badan Hukum --}}
    <div class="form-group">
        <label for="nama">
            Nama Badan Hukum *
        </label>

        <input
            type="text"
            id="nama"
            name="nama"
            value="{{ old('nama', $klienBadanHukum->nama) }}"
            placeholder="Masukkan nama badan hukum"
            required
        >
    </div>

</div>

<!-- 02. AKTA PENDIRIAN -->

<h3 class="client-detail-section bh-section-title"><span class="bh-section-number">02</span> Akta Pendirian</h3>

<div class="form-grid">

    <div class="form-group">
        <label>Nomor Akta Pendirian</label>
        <input type="text"
               name="akta_pendirian_nomor"
               value="{{ old('akta_pendirian_nomor', ($aktaPendirian ?? null)?->nomor) }}"
               placeholder="Masukkan nomor akta">
    </div>

    <div class="form-group">
        <label>Tanggal Akta Pendirian</label>
        <input type="date"
               name="akta_pendirian_tanggal"
               value="{{ old('akta_pendirian_tanggal', ($aktaPendirian ?? null)?->tanggal) }}">
    </div>

    <div class="form-group">
        <label>Nama Notaris</label>
        <input type="text"
               name="akta_pendirian_notaris"
               value="{{ old('akta_pendirian_notaris', ($aktaPendirian ?? null)?->nama_notaris) }}"
               placeholder="Masukkan nama Notaris">
    </div>

    
<div class="form-group">
    <label>Provinsi Wilayah Kerja Notaris</label>

    <select id="akta_pendirian_province"
            name="akta_pendirian_province_id">

        <option value="">Pilih Provinsi</option>

        @foreach ($provinces as $province)
            <option value="{{ $province->id }}" @selected(old('akta_pendirian_province_id', explode(' / ', $aktaPendirian?->wilayah_kerja ?? '')[0] ?? '') == $province->id)>
                {{ $province->name }}
            </option>
        @endforeach

    </select>
</div> 

<div class="form-group">
    <label>Kabupaten/Kota Wilayah Kerja Notaris</label>

    <select id="akta_pendirian_regency"
            name="akta_pendirian_regency_id"
            data-selected="{{ old('akta_pendirian_regency_id', explode(' / ', $aktaPendirian?->wilayah_kerja ?? '')[1] ?? '') }}"
            disabled>

        <option value="">Pilih Kabupaten/Kota</option>

    </select>
</div>


    <div class="form-group form-full">
        <label>Upload Akta Pendirian</label>
        <input type="file"
               name="akta_pendirian_file"
               accept=".pdf,.jpg,.jpeg,.png">
        <small>PDF, JPG, PNG. Maksimal 5 MB.</small>
    </div>

</div>

<!-- 03. SK PENDIRIAN -->

<h3 class="client-detail-section bh-section-title"><span class="bh-section-number">03</span> SK Pendirian</h3>

<div class="form-grid">

    <div class="form-group">
        <label>Nomor SK Pendirian</label>
        <input type="text"
               name="sk_pendirian_nomor"
               value="{{ old('sk_pendirian_nomor', ($skPendirian ?? null)?->nomor) }}"
               placeholder="Masukkan nomor SK">
    </div>

    <div class="form-group">
        <label>Tanggal SK Pendirian</label>
        <input type="date"
               name="sk_pendirian_tanggal"
               value="{{ old('sk_pendirian_tanggal', ($skPendirian ?? null)?->tanggal) }}">
    </div>

    <div class="form-group form-full">
        <label>Upload SK Pendirian</label>
        <input type="file"
               name="sk_pendirian_file"
               accept=".pdf,.jpg,.jpeg,.png">
        <small>PDF, JPG, PNG. Maksimal 5 MB.</small>
    </div>

</div>


<!-- 04. RIWAYAT AKTA PERUBAHAN -->

<h3 class="client-detail-section bh-section-title"><span class="bh-section-number">04</span> Riwayat Akta Perubahan</h3>

<p>
    Tambahkan setiap Akta Perubahan beserta
    SK Perubahan dan SP Pemberitahuan yang terkait.
</p>

@php
    $aktaRows = $klienBadanHukum->aktaPerubahans->map(fn ($akta) => [
        'id' => (string) $akta->id,
        'nomor_akta' => $akta->nomor_akta,
        'tanggal_akta' => substr((string) $akta->tanggal_akta, 0, 10),
        'nama_notaris' => $akta->nama_notaris,
        'province_id' => $akta->province_id,
        'regency_id' => $akta->regency_id,
        'sk_nomor' => $akta->sk_nomor,
        'sk_tanggal' => substr((string) $akta->sk_tanggal, 0, 10),
        'sp_nomor' => $akta->sp_nomor,
        'sp_tanggal' => substr((string) $akta->sp_tanggal, 0, 10),
    ])->all();
    $aktaLinks = $klienBadanHukum->aktaPerubahans->mapWithKeys(function ($akta) use ($klienBadanHukum) {
        $links = [];
        foreach (['akta_file_path' => 'Akta Perubahan', 'sk_file_path' => 'SK Perubahan', 'sp_file_path' => 'SP Perubahan'] as $field => $label) {
            if ($akta->{$field}) {
                $links[] = ['label' => $label, 'url' => route('input-data.klien-badan-hukum.document', [$klienBadanHukum->id, 'perubahan', $akta->id, $field])];
            }
        }
        return [(string) $akta->id => $links];
    })->all();
    $deletedAkta = old('deleted_akta_ids', []);
    $deletedAkta = is_array($deletedAkta) ? $deletedAkta : [];
    if (old('akta_form_present') === '1') {
        $aktaRows = old('akta_perubahan', []);
    }
@endphp
<input type="hidden" name="akta_form_present" value="1">
<div id="deletedAktaInputs">
    @foreach ($deletedAkta as $deletedId)
        @if (is_scalar($deletedId))
            <input type="hidden" name="deleted_akta_ids[]" value="{{ $deletedId }}">
        @endif
    @endforeach
</div>
<div id="aktaPerubahanContainer" data-existing="{{ json_encode(is_array($aktaRows) ? array_values($aktaRows) : [], JSON_INVALID_UTF8_SUBSTITUTE) }}" data-links="{{ json_encode((object) $aktaLinks, JSON_INVALID_UTF8_SUBSTITUTE) }}"></div>

<button
    type="button"
    id="btnTambahAktaPerubahan"
    class="client-add-button"
>
    + Tambah Akta Perubahan
</button>

<template id="templateAktaPerubahan">

    <div class="akta-perubahan-item client-table-card">
        <div class="existing-file-links"></div>

        <div class="akta-perubahan-header">
            <h4 class="akta-perubahan-title">
                Akta Perubahan
            </h4>

            <button
                type="button"
                class="btn-hapus-akta"
            >
                Hapus
            </button>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor Akta Perubahan</label>
                <input type="text"
                       data-field="nomor_akta">
            </div>

            <div class="form-group">
                <label>Tanggal Akta Perubahan</label>
                <input type="date"
                       data-field="tanggal_akta">
            </div>

            <div class="form-group">
                <label>Nama Notaris</label>
                <input type="text"
                       data-field="nama_notaris">
            </div>

            <div class="form-group">
                <label>Provinsi Wilayah Kerja Notaris</label>

                <select class="akta-province"
                        data-field="province_id">
                    <option value="">
                        Pilih Provinsi
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Kabupaten/Kota Wilayah Kerja</label>

                <select class="akta-regency"
                        data-field="regency_id"
                        disabled>
                    <option value="">
                        Pilih Kabupaten/Kota
                    </option>
                </select>
            </div>

            <div class="form-group form-full">
                <label>Upload Akta Perubahan</label>
                <input type="file"
                       data-field="akta_file"
                       accept=".pdf,.jpg,.jpeg,.png">
                <small>PDF, JPG, PNG. Maksimal 5 MB.</small>
            </div>

        </div>

        <h4 class="client-detail-section">
            A. SK Perubahan
        </h4>

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor SK Perubahan</label>
                <input type="text"
                       data-field="sk_nomor">
            </div>

            <div class="form-group">
                <label>Tanggal SK Perubahan</label>
                <input type="date"
                       data-field="sk_tanggal">
            </div>

            <div class="form-group form-full">
                <label>Upload SK Perubahan</label>
                <input type="file"
                       data-field="sk_file"
                       accept=".pdf,.jpg,.jpeg,.png">
            </div>

        </div>

        <h4 class="client-detail-section">
            B. SP Pemberitahuan
        </h4>

        <div class="form-grid">

            <div class="form-group">
                <label>Nomor SP Pemberitahuan</label>
                <input type="text"
                       data-field="sp_nomor">
            </div>

            <div class="form-group">
                <label>Tanggal SP Pemberitahuan</label>
                <input type="date"
                       data-field="sp_tanggal">
            </div>

            <div class="form-group form-full">
                <label>Upload SP Pemberitahuan</label>
                <input type="file"
                       data-field="sp_file"
                       accept=".pdf,.jpg,.jpeg,.png">
            </div>

        </div>

    </div>

</template>

<!-- 05. IDENTITAS TAMBAHAN BADAN HUKUM -->

<h3 class="client-detail-section bh-section-title"><span class="bh-section-number">05</span> Identitas Tambahan Badan Hukum</h3>

<div class="form-grid">

    <div class="form-group">
        <label for="npwp">Nomor NPWP</label>
        <input
            type="text"
            id="npwp"
            name="npwp"
            value="{{ old('npwp', $klienBadanHukum->npwp) }}"
            placeholder="Masukkan NPWP Badan Hukum"
            maxlength="16"
            inputmode="numeric"
        >
    </div>

    <div class="form-group">
        <label for="nib">Nomor Induk Berusaha (NIB)</label>
        <input
            type="text"
            id="nib"
            name="nib"
            value="{{ old('nib', $klienBadanHukum->nib) }}"
            placeholder="Masukkan NIB"
            maxlength="13"
            inputmode="numeric"
        >
    </div>

</div>

<h3 class="client-detail-section bh-subsection-title">Alamat Badan Hukum</h3>

<div class="form-grid">

    <div class="form-group">
        <label for="bh_province">Provinsi</label>
        <select id="bh_province" data-selected="{{ old('province_id', $klienBadanHukum->province_id) }}" name="province_id">
            <option value="">Pilih Provinsi</option>

            @foreach ($provinces as $province)
                <option
                    value="{{ $province->id }}"
                    @selected(old('province_id', $klienBadanHukum->province_id) == $province->id)
                >
                    {{ $province->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="bh_regency">Kabupaten/Kota</label>
        <select id="bh_regency" data-selected="{{ old('regency_id', $klienBadanHukum->regency_id) }}" name="regency_id" disabled>
            <option value="">Pilih Kabupaten/Kota</option>
        </select>
    </div>

    <div class="form-group">
        <label for="bh_district">Kecamatan</label>
        <select id="bh_district" data-selected="{{ old('district_id', $klienBadanHukum->district_id) }}" name="district_id" disabled>
            <option value="">Pilih Kecamatan</option>
        </select>
    </div>

    <div class="form-group">
        <label for="bh_village">Desa/Kelurahan</label>
        <select id="bh_village" data-selected="{{ old('village_id', $klienBadanHukum->village_id) }}" name="village_id" disabled>
            <option value="">Pilih Desa/Kelurahan</option>
        </select>
    </div>

    <div class="form-group form-full">
        <label for="jalan">Jalan / Alamat Lengkap</label>
        <input
            type="text"
            id="jalan"
            name="jalan"
            value="{{ old('jalan', $klienBadanHukum->jalan) }}"
            placeholder="Nama jalan, nomor bangunan, gedung, dan sebagainya"
        >
    </div>

    <div class="form-group">
        <label for="rt">RT</label>
        <input
            type="text"
            id="rt"
            name="rt"
            value="{{ old('rt', $klienBadanHukum->rt) }}"
            maxlength="3"
            placeholder="Contoh: 001"
        >
    </div>

    <div class="form-group">
        <label for="rw">RW</label>
        <input
            type="text"
            id="rw"
            name="rw"
            value="{{ old('rw', $klienBadanHukum->rw) }}"
            maxlength="3"
            placeholder="Contoh: 002"
        >
    </div>

    <div class="form-group">
        <label for="kode_pos">Kode Pos</label>
        <input
            type="text"
            id="kode_pos"
            name="kode_pos"
            value="{{ old('kode_pos', $klienBadanHukum->kode_pos) }}"
            maxlength="5"
            inputmode="numeric"
            placeholder="Masukkan kode pos"
        >
    </div>

</div>


<!-- 06. INFORMASI KONTAK BADAN HUKUM -->

<h3 class="client-detail-section bh-section-title"><span class="bh-section-number">06</span> Informasi Kontak Badan Hukum</h3>

<div class="form-grid">

    <div class="form-group">
        <label>Nomor Telepon Kantor</label>
        <input
            type="text"
            name="no_telp"
            value="{{ old('no_telp', $klienBadanHukum->no_telp) }}"
            placeholder="Masukkan nomor telepon kantor"
        >
    </div>

    <div class="form-group">
        <label>Email Badan Hukum</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $klienBadanHukum->email) }}"
            placeholder="Masukkan email badan hukum"
        >
    </div>

</div>

<h3 class="client-detail-section bh-section-title"><span class="bh-section-number">07</span> Contact Person Badan Hukum</h3>

<p>
    Tambahkan satu atau lebih Contact Person
    yang dapat dihubungi.
</p>

@php
    $contactRows = $klienBadanHukum->contactPersons->map(fn ($contact) => [
        'id' => (string) $contact->id,
        'nama' => $contact->nama,
        'jabatan' => $contact->pekerjaan,
        'no_telp' => $contact->no_hp,
        'email' => $contact->email,
    ])->values()->all();
    $deletedContacts = old('deleted_contact_ids', []);
    $deletedContacts = is_array($deletedContacts) ? $deletedContacts : [];
    if (old('contact_form_present') === '1') {
        $contactRows = old('contact_persons', []);
    }
@endphp
<input type="hidden" name="contact_form_present" value="1">
<div id="deletedContactInputs">
    @foreach ($deletedContacts as $deletedId)
        @if (is_scalar($deletedId) && ctype_digit((string) $deletedId))
            <input type="hidden" name="deleted_contact_ids[]" value="{{ $deletedId }}">
        @endif
    @endforeach
</div>
<div id="contactPersonContainer" data-existing="{{ json_encode(is_array($contactRows) ? array_values($contactRows) : [], JSON_INVALID_UTF8_SUBSTITUTE) }}"></div>

<button
    type="button"
    id="btnTambahContactPerson"
    class="client-add-button"
>
    + Tambah Contact Person
</button>

<!-- TEMPLATE CONTACT PERSON -->

<template id="templateContactPerson">

    <div class="contact-person-item">

        <div class="contact-person-header">

            <h4 class="contact-person-title">
                Contact Person
            </h4>

            <button
                type="button"
                class="btn-hapus-contact"
            >
                Hapus
            </button>

        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Contact Person</label>
                <input
                    type="text"
                    data-field="nama"
                    placeholder="Nama lengkap"
                >
            </div>

            <div class="form-group">
                <label>Jabatan</label>
                <input
                    type="text"
                    data-field="jabatan"
                    placeholder="Contoh: Direktur"
                >
            </div>

            <div class="form-group">
                <label>Nomor Telepon / WhatsApp</label>
                <input
                    type="text"
                    data-field="no_telp"
                    maxlength="20"
                    placeholder="Nomor yang dapat dihubungi"
                >
            </div>

            <div class="form-group">
                <label>Email Contact Person</label>
                <input
                    type="email"
                    data-field="email"
                    placeholder="Alamat email"
                >
            </div>

        </div>

    </div>

</template>
<div class="client-form-actions bh-form-footer">
    <a href="{{ route('input-data.klien-badan-hukum') }}" class="bh-btn-cancel">Batal</a>
    <button type="submit" class="bh-btn-save">Simpan Perubahan</button>
</div>
        </form>

    </div>

</div>

{{-- Existing related documents, akta changes and contact persons require
     controller-backed data mapping and update handling. Do not delete them
     simply because no new file was uploaded. --}}

@endsection
