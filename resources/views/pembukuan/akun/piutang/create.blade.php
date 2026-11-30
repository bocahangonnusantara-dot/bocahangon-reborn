@extends('layouts.app')

@section('page-title', 'Tambah Akun Piutang')

@section('content')

@if ($errors->any())

    <div id="hutangFormNotifikasiError" hidden>

        {{ $errors->first() }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-piutang-header">

        <div class="pembukuan-piutang-header-info">

            <h1>Tambah Akun Piutang</h1>

            <p>
    Penambahan master akun piutang
    kantor Notaris & PPAT.
</p>
        </div>

        <a href="{{ route('pembukuan.akun.piutang') }}"
           class="pembukuan-piutang-btn-kembali">

            ← Kembali ke Akun Piutang

        </a>

    </div>


    {{-- =========================================
         FORM TAMBAH AKUN PIUTANG
    ========================================= --}}

    <form id="formTambahAkunHutang"
          method="POST"
          action="{{ route('pembukuan.akun.piutang.store') }}">

        @csrf

        <div class="piutang-form-panel">

            <h2>Identitas Akun Piutang</h2>

            <div class="piutang-form-grid">

                {{-- KODE AKUN --}}

                <div class="piutang-form-field">

                    <label for="hutangKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="hutangKode"
                           name="kode_akun"
                           value="{{ old('kode_akun') }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="18[0-9]+"
                           placeholder="Masukkan kode akun"
                           autocomplete="off"
                           required>

                    @error('kode_akun')

                        <span class="piutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- NAMA AKUN --}}

                <div class="piutang-form-field">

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

                        <span class="piutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- AKUN INDUK --}}

                <div class="piutang-form-field piutang-form-full">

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

                        <span class="piutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- SALDO NORMAL --}}

                <div class="piutang-form-field">

                    <label>Saldo Normal *</label>

                    <div class="piutang-form-radio">

                        <label>

    <input type="radio"
           name="saldo_normal"
           value="debit"
           @checked(
               old('saldo_normal', 'debit') === 'debit'
           )
           required>

    Debit

</label>

<label>

    <input type="radio"
           name="saldo_normal"
           value="kredit"
           @checked(
               old('saldo_normal', 'debit') === 'kredit'
           )
           required>

    Kredit

</label>

                    </div>

                    @error('saldo_normal')

                        <span class="piutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- JENIS AKUN --}}

                <div class="piutang-form-field">

                    <label>Jenis Akun *</label>

                    <div class="piutang-form-radio">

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

                        <span class="piutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="piutang-form-field piutang-form-full">

                    <label for="hutangKeterangan">
                        Keterangan
                    </label>

                    <textarea id="hutangKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Masukkan keterangan akun">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <span class="piutang-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>


            {{-- INFORMASI PENGGUNAAN AKUN --}}

            <div class="piutang-form-panduan">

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

            

<div class="piutang-form-catatan">

    Penambahan master akun tidak otomatis
    mencatat transaksi piutang,
    mengubah saldo kas, atau menghasilkan
    jurnal pembukuan.

</div>


            {{-- TOMBOL FORMULIR --}}

            <div class="piutang-form-footer">

                <a href="{{ route('pembukuan.akun.piutang') }}"
                   class="pembukuan-piutang-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="hutangSimpan"
                        class="pembukuan-piutang-btn-tambah">

                    Simpan Akun Piutang

                </button>

            </div>

        </div>

    </form>

</div>

@endsection
