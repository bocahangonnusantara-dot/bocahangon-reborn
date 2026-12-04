@extends('layouts.app')

@section('page-title', 'Tambah Data Piutang')

@section('content')

<div class="data-piutang-form-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-piutang-form-header">

        <div>

            <div class="data-piutang-form-breadcrumb">

                Pembukuan / Data / Piutang / Tambah

            </div>

            <h1>Tambah Data Piutang</h1>

            <p>
                Pencatatan hak tagih kantor secara manual.
            </p>

        </div>

        <a href="{{ route('pembukuan.data.piutang') }}"
           class="data-piutang-form-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. INFORMASI PENCATATAN
    ========================================== --}}

    <div class="data-piutang-form-informasi">

        <strong>Pencatatan Manual</strong>

        <p>
            Nomor piutang diterbitkan secara otomatis
            ketika data berhasil disimpan.
        </p>

    </div>


    {{-- =========================================
         03. VALIDASI BACKEND
    ========================================== --}}

    @if ($errors->any())

        <div class="data-piutang-form-error"
             id="dataPiutangFormNotifikasiError"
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
         04. FORMULIR DATA PIUTANG
    ========================================== --}}

    <form id="formTambahDataPiutang"
          action="{{ route('pembukuan.data.piutang.store') }}"
          method="POST">

        @csrf

<input type="hidden"
       name="request_id"
       value="{{ old('request_id', (string) \Illuminate\Support\Str::uuid()) }}">
        <div class="data-piutang-form-grid">


            {{-- =====================================
                 05. IDENTITAS PIUTANG
            ====================================== --}}

            <section class="data-piutang-form-panel">

                <div class="data-piutang-form-panel-header">

                    <span>01</span>

                    <h2>Identitas Piutang</h2>

                </div>


                {{-- NOMOR PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangNomor">
                        Nomor Piutang
                    </label>

                    <input type="text"
                           id="dataPiutangNomor"
                           value="Otomatis saat disimpan"
                           readonly>

                </div>


                {{-- TANGGAL PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangTanggal">

                        Tanggal Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <input type="text"
       id="dataPiutangTanggal"
       name="tanggal_piutang"
       value="{{ old('tanggal_piutang', now()->toDateString()) }}"
       placeholder="dd-mm-yyyy"
       autocomplete="off"
       required>

                    @error('tanggal_piutang')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- AKUN PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangAkun">

                        Akun Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <select id="dataPiutangAkun"
                            name="akun_id"
                            required>

                        <option value="">
                            -- Pilih Akun Piutang --
                        </option>

                        @foreach ($daftarAkun as $akun)

                            <option data-kode="{{ $akun->kode_akun }}" value="{{ $akun->id }}"
                                    @selected((string) old('akun_id') === (string) $akun->id)>

                                {{ $akun->kode_akun }}
                                -
                                {{ $akun->nama_akun }}

                            </option>

                        @endforeach

                    </select>

                    @error('akun_id')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="data-piutang-form-field">
                    <label for="akun_lawan_id">Akun Lawan (Kredit) <span class="data-piutang-form-required">*</span></label>
                    <select id="akun_lawan_id" name="akun_lawan_id" required>
                        <option value="">-- Pilih Akun Lawan (Kredit) --</option>
                        @foreach (\App\Models\PembukuanAkun::query()->where('is_active',true)->where('is_posting',true)->where(function ($q) { $q->where('kelompok_akun','pendapatan')->orWhereIn('kode_akun',['1110','1120']); })->orderBy('kode_akun')->get() as $akunJurnal)
                            <option data-kode="{{ $akunJurnal->kode_akun }}" value="{{ $akunJurnal->id }}" @selected((string) old('akun_lawan_id') === (string) $akunJurnal->id)>{{ $akunJurnal->kode_akun }} - {{ $akunJurnal->nama_akun }}</option>
                        @endforeach
                    </select>
                    @error('akun_lawan_id')<small class="data-piutang-form-field-error">{{ $message }}</small>@enderror
                </div>

                <div class="data-piutang-form-field" id="kasbonEmployeeField" hidden style="display:none">
                    <label for="kasbonEmployee">Karyawan (Kasbon)</label>
                    <select id="kasbonEmployee" name="employee_id" disabled>
                        <option value="">-- Pilih Karyawan Aktif --</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" data-nama="{{ $employee->nama }}" @selected((string) old('employee_id') === (string) $employee->id)>{{ $employee->nama }} — {{ $employee->jabatan ?: 'ID '.$employee->id }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<small class="data-piutang-form-field-error">{{ $message }}</small>@enderror
                </div>

                {{-- NAMA DEBITUR --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangDebitur">

                        Nama Debitur / Pihak Terkait
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <input type="text"
                           id="dataPiutangDebitur"
                           name="nama_debitur"
                           value="{{ old('nama_debitur') }}"
                           maxlength="255"
                           placeholder="Nama orang, perusahaan atau instansi"
                           required>

                    @error('nama_debitur')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KONTAK DEBITUR --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangKontak">
                        Kontak
                    </label>

                    <input type="text"
                           id="dataPiutangKontak"
                           name="kontak_debitur"
                           value="{{ old('kontak_debitur') }}"
                           maxlength="100"
                           placeholder="Nomor telepon atau kontak lainnya">

                    @error('kontak_debitur')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- ALAMAT DEBITUR --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangAlamat">
                        Alamat
                    </label>

                    <textarea id="dataPiutangAlamat"
                              name="alamat_debitur"
                              rows="3"
                              maxlength="5000"
                              placeholder="Alamat debitur atau pihak terkait">{{ old('alamat_debitur') }}</textarea>

                    @error('alamat_debitur')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>


            {{-- =====================================
                 06. RINCIAN HAK TAGIH
            ====================================== --}}

            <section class="data-piutang-form-panel">

                <div class="data-piutang-form-panel-header">

                    <span>02</span>

                    <h2>Rincian Hak tagih</h2>

                </div>


                {{-- URAIAN PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangUraian">

                        Uraian Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <textarea id="dataPiutangUraian"
                              name="uraian"
                              rows="3"
                              maxlength="5000"
                              placeholder="Jelaskan hak tagih yang dicatat"
                              required>{{ old('uraian') }}</textarea>

                    @error('uraian')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMOR REFERENSI --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangReferensi">
                        Nomor Referensi
                    </label>

                    <input type="text"
                           id="dataPiutangReferensi"
                           name="nomor_referensi"
                           value="{{ old('nomor_referensi') }}"
                           maxlength="150"
                           placeholder="Nomor invoice, perjanjian atau dokumen">

                    @error('nomor_referensi')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- TANGGAL JATUH TEMPO --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangJatuhTempo">
                        Tanggal Jatuh Tempo
                    </label>

                    <input type="text"
       id="dataPiutangJatuhTempo"
       name="tanggal_jatuh_tempo"
       value="{{ old('tanggal_jatuh_tempo') }}"
       placeholder="dd-mm-yyyy"
       autocomplete="off">

                    <small>
                        Kosongkan apabila tidak memiliki jatuh tempo.
                    </small>

                    @error('tanggal_jatuh_tempo')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMINAL PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangNominalTampilan">

                        Nominal Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <div class="data-piutang-form-rupiah">

                        <span>Rp</span>

                        <input type="text"
                               id="dataPiutangNominalTampilan"
                               inputmode="decimal"
                               autocomplete="off"
                               maxlength="24"
                               placeholder="0"
                               required>

                    </div>

                    <input type="hidden"
                           id="dataPiutangNominal"
                           name="nominal_piutang"
                           value="{{ old('nominal_piutang') }}">

                    <small>
                        Gunakan koma untuk angka desimal, jika diperlukan.
                    </small>

                    @error('nominal_piutang')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangKeterangan">
                        Keterangan
                    </label>

                    <textarea id="dataPiutangKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Keterangan tambahan apabila diperlukan">{{ old('keterangan') }}</textarea>

                    @error('keterangan')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>

        </div>


        {{-- =====================================
             07. RINGKASAN HAK TAGIH
        ====================================== --}}

        <div class="data-piutang-form-ringkasan">

            <div>

                <span>Total Hak tagih Awal</span>

                <strong id="dataPiutangRingkasan"
                        aria-live="polite">

                    Rp 0

                </strong>

            </div>

            <div class="data-piutang-form-ringkasan-status">

                <span>Status Awal</span>

                <strong>Belum Dibayar</strong>

            </div>

        </div>


        {{-- =====================================
             08. CATATAN PENCATATAN
        ====================================== --}}

        <div class="data-piutang-form-catatan">

            <strong>Catatan:</strong>

            Pencatatan ini menghasilkan jurnal pembukuan secara otomatis sesuai akun lawan yang dipilih.

            Pastikan hak tagih yang dicatat belum terdaftar
            sebelumnya.

        </div>


        {{-- =====================================
             09. TOMBOL AKSI
        ====================================== --}}

        <div class="data-piutang-form-actions">

            <a href="{{ route('pembukuan.data.piutang') }}"
               class="data-piutang-form-btn-batal">

                Batal

            </a>

            <button type="submit"
                    id="dataPiutangBtnSimpan"
                    class="data-piutang-form-btn-simpan"
                    disabled>

                Simpan Data Piutang

            </button>

        </div>

    </form>

</div>

@endsection