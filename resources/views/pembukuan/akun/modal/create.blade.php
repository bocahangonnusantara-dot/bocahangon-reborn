@extends('layouts.app')

@section('page-title', 'Tambah Akun Modal')

@section('content')

<div class="pembukuan-modal-form-page">

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-modal-header">

        <div class="pembukuan-modal-header-info">

            <h1>Tambah Akun Modal</h1>

            <p>
                Penambahan master akun ekuitas pemilik
                kantor Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan.akun.modal') }}"
           class="pembukuan-modal-btn-kembali">

            ← Kembali ke Akun Modal

        </a>

    </div>


    {{-- =========================================
         FORM TAMBAH AKUN MODAL
    ========================================= --}}

    <form id="formTambahAkunModal"
          method="POST"
          action="{{ route('pembukuan.akun.modal.store') }}">

        @csrf

        <div class="modal-form-panel">

            <h2>Identitas Akun Modal</h2>

            <div class="modal-form-grid">

                {{-- KODE AKUN --}}

                <div class="modal-form-field">

                    <label for="modalKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="modalKode"
                           name="kode_akun"
                           value="{{ old('kode_akun') }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="3[0-9]+"
                           placeholder="Masukkan kode akun"
                           autocomplete="off"
                           required>

                    @error('kode_akun')

                        <span class="modal-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- NAMA AKUN --}}

                <div class="modal-form-field">

                    <label for="modalNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="modalNama"
                           name="nama_akun"
                           value="{{ old('nama_akun') }}"
                           maxlength="255"
                           placeholder="Masukkan nama akun"
                           required>

                    @error('nama_akun')

                        <span class="modal-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- AKUN INDUK --}}

                <div class="modal-form-field modal-form-full">

                    <label for="modalInduk">
                        Akun Induk *
                    </label>

                    <select id="modalInduk"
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

                        <span class="modal-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- SALDO NORMAL --}}

                <div class="modal-form-field">

                    <label>Saldo Normal *</label>

                    <div class="modal-form-radio">

                        <label>

                            <input type="radio"
                                   name="saldo_normal"
                                   value="debit"
                                   @checked(
                                       old('saldo_normal') === 'debit'
                                   )
                                   required>

                            Debit

                        </label>

                        <label>

                            <input type="radio"
                                   name="saldo_normal"
                                   value="kredit"
                                   @checked(
                                       old(
                                           'saldo_normal',
                                           'kredit'
                                       ) === 'kredit'
                                   )
                                   required>

                            Kredit

                        </label>

                    </div>

                    @error('saldo_normal')

                        <span class="modal-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- JENIS AKUN --}}

                <div class="modal-form-field">

                    <label>Jenis Akun *</label>

                    <div class="modal-form-radio">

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

                        <span class="modal-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="modal-form-field modal-form-full">

                    <label for="modalKeterangan">
                        Keterangan
                    </label>

                    <textarea id="modalKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Masukkan keterangan akun">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <span class="modal-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>


            {{-- INFORMASI PENGGUNAAN AKUN --}}

            <div class="modal-form-panduan">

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

            <div class="modal-form-catatan">

                Penambahan master akun tidak otomatis
                mencatat setoran modal, mengubah saldo kas,
                atau menghasilkan jurnal pembukuan.

            </div>


            {{-- TOMBOL FORMULIR --}}

            <div class="modal-form-footer">

                <a href="{{ route('pembukuan.akun.modal') }}"
                   class="pembukuan-modal-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="modalSimpan"
                        class="pembukuan-modal-btn-tambah">

                    Simpan Akun Modal

                </button>

            </div>

        </div>

    </form>

</div>

@endsection