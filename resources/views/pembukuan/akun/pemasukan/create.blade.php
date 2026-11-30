@extends('layouts.app')

@section('page-title', 'Tambah Akun Pemasukan')

@section('content')

@if ($errors->any())

    <div id="pemasukanFormNotifikasiError" hidden>

        {{ $errors->first() }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-pemasukan-header">

        <div class="pembukuan-pemasukan-header-info">

            <h1>Tambah Akun Pemasukan</h1>

            <p>
    Penambahan master akun pendapatan
    kantor Notaris & PPAT.
</p>

        </div>

        <a href="{{ route('pembukuan.akun.pemasukan') }}"
           class="pembukuan-pemasukan-btn-kembali">

            ← Kembali ke Akun Pemasukan

        </a>

    </div>


    {{-- =========================================
         FORM TAMBAH AKUN PEMASUKAN
    ========================================= --}}

    <form id="formTambahAkunPemasukan"
          method="POST"
          action="{{ route('pembukuan.akun.pemasukan.store') }}">

        @csrf

        <div class="pemasukan-form-panel">

            <h2>Identitas Akun Pemasukan</h2>

            <div class="pemasukan-form-grid">

                {{-- KODE AKUN --}}

                <div class="pemasukan-form-field">

                    <label for="pemasukanKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="pemasukanKode"
                           name="kode_akun"
                           value="{{ old('kode_akun') }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="4[0-9]+"
                           placeholder="Masukkan kode akun"
                           autocomplete="off"
                           required>

                    @error('kode_akun')

                        <span class="pemasukan-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- NAMA AKUN --}}

                <div class="pemasukan-form-field">

                    <label for="pemasukanNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="pemasukanNama"
                           name="nama_akun"
                           value="{{ old('nama_akun') }}"
                           maxlength="255"
                           placeholder="Masukkan nama akun"
                           required>

                    @error('nama_akun')

                        <span class="pemasukan-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- AKUN INDUK --}}

                <div class="pemasukan-form-field pemasukan-form-full">

                    <label for="pemasukanInduk">
                        Akun Induk *
                    </label>

                    <select id="pemasukanInduk"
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

                        <span class="pemasukan-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- SALDO NORMAL --}}

                <div class="pemasukan-form-field">

                    <label>Saldo Normal *</label>

                    <div class="pemasukan-form-radio">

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

                        <span class="pemasukan-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- JENIS AKUN --}}

                <div class="pemasukan-form-field">

                    <label>Jenis Akun *</label>

                    <div class="pemasukan-form-radio">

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

                        <span class="pemasukan-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="pemasukan-form-field pemasukan-form-full">

                    <label for="pemasukanKeterangan">
                        Keterangan
                    </label>

                    <textarea id="pemasukanKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Masukkan keterangan akun">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <span class="pemasukan-form-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>


            {{-- INFORMASI PENGGUNAAN AKUN --}}

            <div class="pemasukan-form-panduan">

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

            <div class="pemasukan-form-catatan">

    Penambahan master akun tidak otomatis
    mencatat pendapatan, mengubah saldo kas,
    atau menghasilkan jurnal pembukuan.

</div>


            {{-- TOMBOL FORMULIR --}}

            <div class="pemasukan-form-footer">

                <a href="{{ route('pembukuan.akun.pemasukan') }}"
                   class="pembukuan-pemasukan-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="pemasukanSimpan"
                        class="pembukuan-pemasukan-btn-tambah">

                    Simpan Akun Pemasukan

                </button>

            </div>

        </div>

    </form>

</div>

@endsection
