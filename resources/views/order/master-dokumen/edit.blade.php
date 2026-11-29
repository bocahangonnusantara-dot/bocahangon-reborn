@extends('layouts.app')

@section('page-title', 'Edit Master Dokumen')

@section('content')

<div class="master-dokumen-form-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================= --}}

    <div class="mdf-header">

        <div>

            <h1>Edit Master Dokumen</h1>

            <p>
                Perbarui informasi referensi dokumen.
            </p>

        </div>

        <a href="{{ route('order.master-dokumen') }}"
           class="mdf-btn-header">

            Kembali

        </a>

    </div>


    {{-- =========================================
         02. FORM EDIT MASTER DOKUMEN
    ========================================= --}}

    <form id="masterDokumenForm"
          method="POST"
          action="{{ route('order.master-dokumen.update', $masterDokumen->id) }}"
          data-mode="edit">

        @csrf
        @method('PUT')

        <div class="mdf-card">

            <h2>Informasi Dokumen</h2>


            {{-- NOTIFIKASI VALIDASI --}}

            @if($errors->any())

                <div class="mdf-alert-error" role="alert">

                    Mohon periksa kembali data yang dimasukkan.

                </div>

            @endif


            {{-- NAMA DOKUMEN --}}

            <div class="mdf-field">

                <label for="mdfNamaDokumen">

                    Nama Dokumen
                    <span class="mdf-required">*</span>

                </label>

                <input type="text"
                       id="mdfNamaDokumen"
                       name="nama_dokumen"
                       value="{{ old('nama_dokumen', $masterDokumen->nama_dokumen) }}"
                       maxlength="255"
                       placeholder="Masukkan nama dokumen"
                       class="@error('nama_dokumen') mdf-invalid @enderror"
                       required
                       autocomplete="off">

                @error('nama_dokumen')

                    <span class="mdf-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>


           <div class="mdf-grid">

    {{-- SINGKATAN --}}

    <div class="mdf-field">

                <label for="mdfSingkatan">
                    Singkatan
                </label>

                <input type="text"
                       id="mdfSingkatan"
                       name="singkatan"
                       value="{{ old('singkatan', $masterDokumen->singkatan) }}"
                       maxlength="100"
                       placeholder="Contoh: SHM, AJB, KTP"
                       class="@error('singkatan') mdf-invalid @enderror"
                       autocomplete="off">

                <span class="mdf-help">
                    Opsional, boleh dikosongkan.
                </span>

                @error('singkatan')

                    <span class="mdf-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>


            {{-- SATUAN --}}

            <div class="mdf-field">

                <label for="mdfSatuan">

                    Satuan
                    <span class="mdf-required">*</span>

                </label>

                <select id="mdfSatuan"
                        name="satuan_default"
                        class="@error('satuan_default') mdf-invalid @enderror"
                        required>

                    <option value="">
                        -- Pilih Satuan --
                    </option>

                    @foreach($daftarSatuan as $nilai => $label)

                        <option value="{{ $nilai }}"
                            @selected(old('satuan_default', $masterDokumen->satuan_default) === $nilai)>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>

                @error('satuan_default')

                    <span class="mdf-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>
      

    </div>

</div>




            {{-- TOMBOL FORMULIR --}}

            <div class="mdf-footer">

    <button type="submit"
            id="mdfBtnSimpan"
            class="mdf-btn-primary">

        Simpan Perubahan

    </button>

</div>

        </div>

    </form>

</div>

@endsection