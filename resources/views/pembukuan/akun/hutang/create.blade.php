@extends('layouts.app')

@section('page-title', 'Tambah Akun Hutang')

@section('content')

@if ($errors->any())

    <div id="hutangFormNotifikasiError" hidden>

        {{ $errors->first() }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-hutang-header">

        <div class="pembukuan-hutang-header-info">

            <h1>Tambah Akun Hutang</h1>

            <p>
    Penambahan master akun hutang
    kantor Notaris & PPAT.
</p>
        </div>

        <a href="{{ route('pembukuan.akun.hutang') }}"
           class="pembukuan-hutang-btn-kembali">

            ← Kembali ke Akun Hutang

        </a>

    </div>


    {{-- =========================================
         FORM TAMBAH AKUN HUTANG
    ========================================= --}}

    <form id="formTambahAkunHutang"
          method="POST"
          action="{{ route('pembukuan.akun.hutang.store') }}">

        @csrf

        <div class="hutang-form-panel">

            <h2>Identitas Akun Hutang</h2>

            <div class="hutang-form-grid">

                {{-- KODE AKUN --}}

                <div class="hutang-form-field">

                    <label for="hutangKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="hutangKode"
                           name="kode_akun"
                           value="{{ old('kode_akun') }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="2[0-9]+"
                           placeholder="Masukkan kode akun"
                           autocomplete="off"
                           required>

                    @error('kode_akun')

                        <span class="hutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- NAMA AKUN --}}

                <div class="hutang-form-field">

                    <label for="hutangNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="hutangNama"
                           name="nama_akun"
                           value="{{ old('nama_akun') }}"
                           maxlength="255"
                           placeholder="Masukkan nama akun"
                           required>

                    @error('nama_akun')

                        <span class="hutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- AKUN INDUK --}}

                <div class="hutang-form-field hutang-form-full">

                    <label for="hutangInduk">
                        Akun Induk *
                    </label>

                    <select id="hutangInduk"
                            name="parent_id"
                            required>

                        <option value="">
                            Pilih Akun Induk
                        </option>

                        @foreach ($daftarInduk as $induk)

                            <option value="{{ $induk->id }}"
                                @selected(
                                    (string) old(
                                        'parent_id',
                                        $daftarInduk->count() === 1
                                            ? $daftarInduk->first()->id
                                            : ''
                                    ) === (string) $induk->id
                                )>

                                {{ $induk->kode_akun }}
                                -
                                {{ $induk->nama_akun }}

                            </option>

                        @endforeach

                    </select>

                    @error('parent_id')

                        <span class="hutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- SALDO NORMAL --}}

                <div class="hutang-form-field">

                    <label>Saldo Normal *</label>

                    <div class="hutang-form-radio">

                        <label>

    <input type="radio"
           name="saldo_normal"
           value="debit"
           @checked(
               old('saldo_normal', 'kredit') === 'debit'
           )
           required>

    Debit

</label>

<label>

    <input type="radio"
           name="saldo_normal"
           value="kredit"
           @checked(
               old('saldo_normal', 'kredit') === 'kredit'
           )
           required>

    Kredit

</label>

                    </div>

                    @error('saldo_normal')

                        <span class="hutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- JENIS AKUN --}}

                <div class="hutang-form-field">

                    <label>Jenis Akun *</label>

                    <div class="hutang-form-radio">

                        <label>

                            <input type="radio"
                                   name="is_posting"
                                   value="1"
                                   @checked(
                                       (string) old(
                                           'is_posting',
                                           '1'
                                       ) === '1'
                                   )
                                   required>

                            Posting

                        </label>

                        <label>

                            <input type="radio"
                                   name="is_posting"
                                   value="0"
                                   @checked(
                                       (string) old(
                                           'is_posting',
                                           '1'
                                       ) === '0'
                                   )
                                   required>

                            Nonposting

                        </label>

                    </div>

                    @error('is_posting')

                        <span class="hutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="hutang-form-field hutang-form-full">

                    <label for="hutangKeterangan">
                        Keterangan
                    </label>

                    <textarea id="hutangKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Masukkan keterangan akun">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <span class="hutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>


            {{-- INFORMASI PENGGUNAAN AKUN --}}

            <div class="hutang-form-panduan">

                <p>
                    <strong>Posting:</strong>
                    akun yang dapat digunakan dalam
                    pencatatan transaksi dan jurnal.
                </p>

                <p>
                    <strong>Nonposting:</strong>
                    akun pengelompokan yang tidak digunakan
                    secara langsung dalam transaksi.
                </p>

            </div>


            {{-- CATATAN --}}

            

<div class="hutang-form-catatan">

    Penambahan master akun tidak otomatis
    mencatat transaksi hutang,
    mengubah saldo kas, atau menghasilkan
    jurnal pembukuan.

</div>


            {{-- TOMBOL FORMULIR --}}

            <div class="hutang-form-footer">

                <a href="{{ route('pembukuan.akun.hutang') }}"
                   class="pembukuan-hutang-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="hutangSimpan"
                        class="pembukuan-hutang-btn-tambah">

                    Simpan Akun Hutang

                </button>

            </div>

        </div>

    </form>

</div>

@endsection
