@extends('layouts.app')

@section('page-title', 'Tambah Akun Pengeluaran')

@section('content')

@if ($errors->any())

    <div id="pengeluaranFormNotifikasiError" hidden>

        {{ $errors->first() }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-pengeluaran-header">

        <div class="pembukuan-pengeluaran-header-info">

            <h1>Tambah Akun Pengeluaran</h1>

            <p>
    Penambahan master akun pengeluaran
    kantor Notaris & PPAT.
</p>
        </div>

        <a href="{{ route('pembukuan.akun.pengeluaran') }}"
           class="pembukuan-pengeluaran-btn-kembali">

            ← Kembali ke Akun Pengeluaran

        </a>

    </div>


    {{-- =========================================
         FORM TAMBAH AKUN PENGELUARAN
    ========================================= --}}

    <form id="formTambahAkunpengeluaran"
          method="POST"
          action="{{ route('pembukuan.akun.pengeluaran.store') }}">

        @csrf

        <div class="pengeluaran-form-panel">

            <h2>Identitas Akun Pengeluaran</h2>

            <div class="pengeluaran-form-grid">

                {{-- KODE AKUN --}}

                <div class="pengeluaran-form-field">

                    <label for="pengeluaranKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="pengeluaranKode"
                           name="kode_akun"
                           value="{{ old('kode_akun') }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="5[0-9]+"
                           placeholder="Masukkan kode akun"
                           autocomplete="off"
                           required>

                    @error('kode_akun')

                        <span class="pengeluaran-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- NAMA AKUN --}}

                <div class="pengeluaran-form-field">

                    <label for="pengeluaranNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="pengeluaranNama"
                           name="nama_akun"
                           value="{{ old('nama_akun') }}"
                           maxlength="255"
                           placeholder="Masukkan nama akun"
                           required>

                    @error('nama_akun')

                        <span class="pengeluaran-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- AKUN INDUK --}}

                <div class="pengeluaran-form-field pengeluaran-form-full">

                    <label for="pengeluaranInduk">
                        Akun Induk *
                    </label>

                    <select id="pengeluaranInduk"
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

                        <span class="pengeluaran-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- SALDO NORMAL --}}

                <div class="pengeluaran-form-field">

                    <label>Saldo Normal *</label>

                    <div class="pengeluaran-form-radio">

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

                        <span class="pengeluaran-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- JENIS AKUN --}}

                <div class="pengeluaran-form-field">

                    <label>Jenis Akun *</label>

                    <div class="pengeluaran-form-radio">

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

                        <span class="pengeluaran-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="pengeluaran-form-field pengeluaran-form-full">

                    <label for="pengeluaranKeterangan">
                        Keterangan
                    </label>

                    <textarea id="pengeluaranKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Masukkan keterangan akun">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <span class="pengeluaran-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>


            {{-- INFORMASI PENGGUNAAN AKUN --}}

            <div class="pengeluaran-form-panduan">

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

            

<div class="pengeluaran-form-catatan">

    Penambahan master akun tidak otomatis
    mencatat transaksi pengeluaran,
    mengubah saldo kas, atau menghasilkan
    jurnal pembukuan.

</div>


            {{-- TOMBOL FORMULIR --}}

            <div class="pengeluaran-form-footer">

                <a href="{{ route('pembukuan.akun.pengeluaran') }}"
                   class="pembukuan-pengeluaran-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="pengeluaranSimpan"
                        class="pembukuan-pengeluaran-btn-tambah">

                    Simpan Akun Pengeluaran

                </button>

            </div>

        </div>

    </form>

</div>

@endsection
