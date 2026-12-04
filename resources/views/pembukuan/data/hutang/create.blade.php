@extends('layouts.app')

@section('page-title', 'Tambah Data Hutang')

@section('content')

<div class="data-hutang-form-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-hutang-form-header">

        <div>

            <div class="data-hutang-form-breadcrumb">

                Pembukuan / Data / Hutang / Tambah

            </div>

            <h1>Tambah Data Hutang</h1>

            <p>
                Pencatatan kewajiban kantor secara manual.
            </p>

        </div>

        <a href="{{ route('pembukuan.data.hutang') }}"
           class="data-hutang-form-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. INFORMASI PENCATATAN
    ========================================== --}}

    <div class="data-hutang-form-informasi">

        <strong>Pencatatan Manual</strong>

        <p>
            Nomor hutang diterbitkan secara otomatis
            ketika data berhasil disimpan.
        </p>

    </div>


    {{-- =========================================
         03. VALIDASI BACKEND
    ========================================== --}}

    @if ($errors->any())

        <div class="data-hutang-form-error"
             id="dataHutangFormNotifikasiError"
             role="alert">

            <strong>Data Belum Valid</strong>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================
         04. FORMULIR DATA HUTANG
    ========================================== --}}

    <form id="formTambahDataHutang"
          action="{{ route('pembukuan.data.hutang.store') }}"
          method="POST">

        @csrf

<input type="hidden"
       name="request_id"
       value="{{ old('request_id', (string) \Illuminate\Support\Str::uuid()) }}">
        <div class="data-hutang-form-grid">


            {{-- =====================================
                 05. IDENTITAS HUTANG
            ====================================== --}}

            <section class="data-hutang-form-panel">

                <div class="data-hutang-form-panel-header">

                    <span>01</span>

                    <h2>Identitas Hutang</h2>

                </div>


                {{-- NOMOR HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangNomor">
                        Nomor Hutang
                    </label>

                    <input type="text"
                           id="dataHutangNomor"
                           value="Otomatis saat disimpan"
                           readonly>

                </div>


                {{-- TANGGAL HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangTanggal">

                        Tanggal Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <input type="text"
       id="dataHutangTanggal"
       name="tanggal_hutang"
       value="{{ old('tanggal_hutang', now()->toDateString()) }}"
       placeholder="dd-mm-yyyy"
       autocomplete="off"
       required>

                    @error('tanggal_hutang')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- AKUN HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangAkun">

                        Akun Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <select id="dataHutangAkun"
                            name="akun_id"
                            required>

                        <option value="">
                            -- Pilih Akun Hutang --
                        </option>

                        @foreach ($daftarAkun as $akun)

                            <option value="{{ $akun->id }}"
                                    @selected((string) old('akun_id') === (string) $akun->id)>

                                {{ $akun->kode_akun }}
                                -
                                {{ $akun->nama_akun }}

                            </option>

                        @endforeach

                    </select>

                    @error('akun_id')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="data-hutang-form-field">
 <label for="akun_lawan_id">Akun Lawan (Debit) *</label>
 <select id="akun_lawan_id" name="akun_lawan_id" required>
 <option value="">-- Pilih Akun --</option>
 @foreach (\App\Models\PembukuanAkun::query()->where('is_active', true)->where('is_posting', true)->whereIn('kelompok_akun', ['aset','beban'])->orderBy('kode_akun')->get() as $akunJurnal)
 <option value="{{ $akunJurnal->id }}" @selected((string) old('akun_lawan_id') === (string) $akunJurnal->id)>{{ $akunJurnal->kode_akun }} - {{ $akunJurnal->nama_akun }}</option>
 @endforeach
 </select>
 @error('akun_lawan_id')<small class="data-hutang-form-field-error">{{ $message }}</small>@enderror
 </div>
 {{-- NAMA KREDITUR --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangKreditur">

                        Nama Kreditur / Pihak Terkait
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <input type="text"
                           id="dataHutangKreditur"
                           name="nama_kreditur"
                           value="{{ old('nama_kreditur') }}"
                           maxlength="255"
                           placeholder="Nama orang, perusahaan atau instansi"
                           required>

                    @error('nama_kreditur')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KONTAK KREDITUR --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangKontak">
                        Kontak
                    </label>

                    <input type="text"
                           id="dataHutangKontak"
                           name="kontak_kreditur"
                           value="{{ old('kontak_kreditur') }}"
                           maxlength="100"
                           placeholder="Nomor telepon atau kontak lainnya">

                    @error('kontak_kreditur')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- ALAMAT KREDITUR --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangAlamat">
                        Alamat
                    </label>

                    <textarea id="dataHutangAlamat"
                              name="alamat_kreditur"
                              rows="3"
                              maxlength="5000"
                              placeholder="Alamat kreditur atau pihak terkait">{{ old('alamat_kreditur') }}</textarea>

                    @error('alamat_kreditur')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>


            {{-- =====================================
                 06. RINCIAN KEWAJIBAN
            ====================================== --}}

            <section class="data-hutang-form-panel">

                <div class="data-hutang-form-panel-header">

                    <span>02</span>

                    <h2>Rincian Kewajiban</h2>

                </div>


                {{-- URAIAN HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangUraian">

                        Uraian Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <textarea id="dataHutangUraian"
                              name="uraian"
                              rows="3"
                              maxlength="5000"
                              placeholder="Jelaskan kewajiban yang dicatat"
                              required>{{ old('uraian') }}</textarea>

                    @error('uraian')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMOR REFERENSI --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangReferensi">
                        Nomor Referensi
                    </label>

                    <input type="text"
                           id="dataHutangReferensi"
                           name="nomor_referensi"
                           value="{{ old('nomor_referensi') }}"
                           maxlength="150"
                           placeholder="Nomor invoice, perjanjian atau dokumen">

                    @error('nomor_referensi')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- TANGGAL JATUH TEMPO --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangJatuhTempo">
                        Tanggal Jatuh Tempo
                    </label>

                    <input type="text"
       id="dataHutangJatuhTempo"
       name="tanggal_jatuh_tempo"
       value="{{ old('tanggal_jatuh_tempo') }}"
       placeholder="dd-mm-yyyy"
       autocomplete="off">

                    <small>
                        Kosongkan apabila tidak memiliki jatuh tempo.
                    </small>

                    @error('tanggal_jatuh_tempo')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMINAL HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangNominalTampilan">

                        Nominal Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <div class="data-hutang-form-rupiah">

                        <span>Rp</span>

                        <input type="text"
                               id="dataHutangNominalTampilan"
                               inputmode="decimal"
                               autocomplete="off"
                               maxlength="24"
                               placeholder="0"
                               required>

                    </div>

                    <input type="hidden"
                           id="dataHutangNominal"
                           name="nominal_hutang"
                           value="{{ old('nominal_hutang') }}">

                    <small>
                        Gunakan koma untuk angka desimal, jika diperlukan.
                    </small>

                    @error('nominal_hutang')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangKeterangan">
                        Keterangan
                    </label>

                    <textarea id="dataHutangKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Keterangan tambahan apabila diperlukan">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>

        </div>


        {{-- =====================================
             07. RINGKASAN KEWAJIBAN
        ====================================== --}}

        <div class="data-hutang-form-ringkasan">

            <div>

                <span>Total Kewajiban Awal</span>

                <strong id="dataHutangRingkasan"
                        aria-live="polite">

                    Rp 0

                </strong>

            </div>

            <div class="data-hutang-form-ringkasan-status">

                <span>Status Awal</span>

                <strong>Belum Dibayar</strong>

            </div>

        </div>


        {{-- =====================================
             08. CATATAN PENCATATAN
        ====================================== --}}

        <div class="data-hutang-form-catatan">

            <strong>Catatan:</strong>

            Pencatatan ini menghasilkan jurnal pembukuan secara otomatis.

            Pastikan kewajiban yang dicatat belum terdaftar
            sebelumnya.

        </div>


        {{-- =====================================
             09. TOMBOL AKSI
        ====================================== --}}

        <div class="data-hutang-form-actions">

            <a href="{{ route('pembukuan.data.hutang') }}"
               class="data-hutang-form-btn-batal">

                Batal

            </a>

            <button type="submit"
                    id="dataHutangBtnSimpan"
                    class="data-hutang-form-btn-simpan"
                    disabled>

                Simpan Data Hutang

            </button>

        </div>

    </form>

</div>

@endsection