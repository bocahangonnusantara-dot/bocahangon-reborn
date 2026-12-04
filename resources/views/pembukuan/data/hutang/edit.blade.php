@extends('layouts.app')

@section('page-title', 'Edit Data Hutang')

@section('content')

@php

    $detailUrl = route(
        'pembukuan.data.hutang.show',
        $hutang->id
    );

    $rupiah = static function ($nilai) {

    $bagian = explode(
        '.',
        bcadd((string) ($nilai ?? '0'), '0', 2)
    );

    $bilanganBulat = preg_replace(
        '/\B(?=(\d{3})+(?!\d))/',
        '.',
        $bagian[0]
    );

    return 'Rp ' . $bilanganBulat
        . ($bagian[1] === '00'
            ? ''
            : ',' . $bagian[1]);

};


    $dataAwal = [
        'akun_id' => (string) $hutang->akun_id,
        'nama_kreditur' => $hutang->nama_kreditur,
        'kontak_kreditur' => $hutang->kontak_kreditur ?? '',
        'alamat_kreditur' => $hutang->alamat_kreditur ?? '',
        'uraian' => $hutang->uraian,
        'nomor_referensi' => $hutang->nomor_referensi ?? '',
        'tanggal_jatuh_tempo' =>
            $hutang->tanggal_jatuh_tempo?->format('Y-m-d') ?? '',
        'nominal_hutang' => (string) $hutang->nominal_hutang,
        'keterangan' => $hutang->keterangan ?? '',
    ];

@endphp

<div class="data-hutang-form-page data-hutang-edit-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-hutang-form-header">

        <div>

            <div class="data-hutang-form-breadcrumb">
                Pembukuan / Data / Hutang / Edit
            </div>

            <h1>Edit Data Hutang</h1>

            <p>
                Perubahan data administrasi kewajiban kantor.
            </p>

        </div>

        <a href="{{ $detailUrl }}"
           class="data-hutang-form-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. IDENTITAS PENCATATAN
    ========================================== --}}

    <div class="data-hutang-edit-identitas">

        <div>

            <span>Nomor Hutang</span>

            <h2>{{ $hutang->nomor_hutang }}</h2>

            <p>{{ $hutang->nama_kreditur }}</p>

        </div>

        <span class="data-hutang-edit-sumber">
            Pencatatan Manual
        </span>

    </div>


    {{-- =========================================
         03. INFORMASI PENGUNCIAN
    ========================================== --}}

    <div class="data-hutang-form-informasi">

        <strong>Ketentuan Perubahan Data</strong>

        <p>
            Nomor dan tanggal hutang tidak dapat diubah.
            Setiap perubahan wajib disertai alasan
            dan akan dicatat dalam riwayat aktivitas.
        </p>

        @if ($sudahAdaPembayaran)

            <p>
                Hutang ini sudah memiliki pembayaran.
                Akun Hutang dan Nominal Hutang terkunci.
            </p>

        @endif

    </div>


    {{-- =========================================
         04. VALIDASI BACKEND
    ========================================== --}}

    @if ($errors->any())

        <div class="data-hutang-form-error"
             id="dataHutangEditNotifikasiError"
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
         05. FORMULIR EDIT
    ========================================== --}}

    <form id="formEditDataHutang"
          action="{{ $detailUrl }}"
          method="POST"
          data-sudah-ada-pembayaran="{{ $sudahAdaPembayaran ? '1' : '0' }}"
          data-total-pembayaran="{{ $hutang->total_pembayaran ?? '0.00' }}"
          data-tanggal-hutang="{{ $hutang->tanggal_hutang->format('Y-m-d') }}"
          data-awal="{{ json_encode($dataAwal, JSON_THROW_ON_ERROR) }}">

        @csrf

        @method('PUT')

        <input type="hidden"
               name="versi_data"
               value="{{ old('versi_data', $versiData) }}">


        <div class="data-hutang-form-grid">

            {{-- =====================================
                 06. INFORMASI HUTANG
            ====================================== --}}

            <section class="data-hutang-form-panel">

                <div class="data-hutang-form-panel-header">

                    <span>01</span>

                    <h2>Informasi Hutang</h2>

                </div>


                {{-- TANGGAL HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditTanggal">
                        Tanggal Hutang
                    </label>

                    <input type="text"
                           id="dataHutangEditTanggal"
                           class="data-hutang-edit-terkunci"
                           value="{{ $hutang->tanggal_hutang->format('d-m-Y') }}"
                           readonly>

                    <small>
                        Tanggal pencatatan tidak dapat diubah.
                    </small>

                </div>


                {{-- AKUN HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditAkun">

                        Akun Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    @if ($sudahAdaPembayaran)

                        <input type="text"
                               id="dataHutangEditAkunTampilan"
                               class="data-hutang-edit-terkunci"
                               value="{{ $hutang->akun?->kode_akun }} - {{ $hutang->akun?->nama_akun }}"
                               readonly>

                        <input type="hidden"
                               id="dataHutangEditAkun"
                               name="akun_id"
                               value="{{ $hutang->akun_id }}">

                        <small>
                            Terkunci karena sudah ada pembayaran.
                        </small>

                    @else

                        <select id="dataHutangEditAkun"
                                name="akun_id"
                                required>

                            <option value="">
                                -- Pilih Akun Hutang --
                            </option>

                            @foreach ($daftarAkun as $akun)

                                <option value="{{ $akun->id }}"
                                    @selected(
                                        (string) old('akun_id', $hutang->akun_id)
                                        === (string) $akun->id
                                    )>

                                    {{ $akun->kode_akun }}
                                    -
                                    {{ $akun->nama_akun }}

                                    @if (!$akun->is_active)
                                        (Nonaktif)
                                    @endif

                                </option>

                            @endforeach

                        </select>

                    @endif

                    @error('akun_id')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMINAL HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditNominalTampilan">

                        Nominal Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <div class="data-hutang-form-rupiah">

                        <span>Rp</span>

                        <input type="text"
                               id="dataHutangEditNominalTampilan"
                               inputmode="decimal"
                               autocomplete="off"
                               maxlength="24"
                               placeholder="0"
                               @readonly($sudahAdaPembayaran)
                               required>

                    </div>

                    <input type="hidden"
                           id="dataHutangEditNominal"
                           name="nominal_hutang"
                           value="{{ $sudahAdaPembayaran
                               ? $hutang->nominal_hutang
                               : old('nominal_hutang', $hutang->nominal_hutang) }}">

                    @if ($sudahAdaPembayaran)

                        <small>
                            Terkunci karena sudah ada pembayaran.
                        </small>

                    @else

                        <small>
                            Gunakan koma untuk angka desimal,
                            jika diperlukan.
                        </small>

                    @endif

                    @error('nominal_hutang')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- TANGGAL JATUH TEMPO --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditJatuhTempo">
                        Tanggal Jatuh Tempo
                    </label>

                    <div class="data-hutang-edit-tanggal-group">

                        <input type="text"
                               id="dataHutangEditJatuhTempo"
                               name="tanggal_jatuh_tempo"
                               value="{{ old(
                                   'tanggal_jatuh_tempo',
                                   $hutang->tanggal_jatuh_tempo?->format('Y-m-d')
                               ) }}"
                               placeholder="dd-mm-yyyy"
                               autocomplete="off">

                        <button type="button"
                                id="dataHutangEditHapusJatuhTempo"
                                class="data-hutang-edit-btn-kosongkan">

                            Kosongkan

                        </button>

                    </div>

                    <small>
                        Kosongkan apabila tidak memiliki jatuh tempo.
                    </small>

                    @error('tanggal_jatuh_tempo')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMOR REFERENSI --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditReferensi">
                        Nomor Referensi
                    </label>

                    <input type="text"
                           id="dataHutangEditReferensi"
                           name="nomor_referensi"
                           value="{{ old('nomor_referensi', $hutang->nomor_referensi) }}"
                           maxlength="150"
                           placeholder="Nomor invoice, perjanjian atau dokumen">

                    @error('nomor_referensi')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- URAIAN HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditUraian">

                        Uraian Hutang
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <textarea id="dataHutangEditUraian"
                              name="uraian"
                              rows="4"
                              maxlength="5000"
                              required>{{ old('uraian', $hutang->uraian) }}</textarea>

                    @error('uraian')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>


            {{-- =====================================
                 07. INFORMASI KREDITUR
            ====================================== --}}

            <section class="data-hutang-form-panel">

                <div class="data-hutang-form-panel-header">

                    <span>02</span>

                    <h2>Informasi Kreditur</h2>

                </div>


                {{-- NAMA KREDITUR --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditKreditur">

                        Nama Kreditur / Pihak Terkait
                        <span class="data-hutang-form-required">*</span>

                    </label>

                    <input type="text"
                           id="dataHutangEditKreditur"
                           name="nama_kreditur"
                           value="{{ old('nama_kreditur', $hutang->nama_kreditur) }}"
                           maxlength="255"
                           required>

                    @error('nama_kreditur')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KONTAK KREDITUR --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditKontak">
                        Kontak
                    </label>

                    <input type="text"
                           id="dataHutangEditKontak"
                           name="kontak_kreditur"
                           value="{{ old('kontak_kreditur', $hutang->kontak_kreditur) }}"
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

                    <label for="dataHutangEditAlamat">
                        Alamat
                    </label>

                    <textarea id="dataHutangEditAlamat"
                              name="alamat_kreditur"
                              rows="3"
                              maxlength="5000"
                              placeholder="Alamat kreditur">{{ old('alamat_kreditur', $hutang->alamat_kreditur) }}</textarea>

                    @error('alamat_kreditur')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangEditKeterangan">
                        Keterangan
                    </label>

                    <textarea id="dataHutangEditKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000">{{ old('keterangan', $hutang->keterangan) }}</textarea>

                    @error('keterangan')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- ALASAN PERUBAHAN --}}

                <div class="data-hutang-edit-alasan">

                    <div class="data-hutang-form-field">

                        <label for="dataHutangEditAlasan">

                            Alasan Perubahan
                            <span class="data-hutang-form-required">*</span>

                        </label>

                        <textarea id="dataHutangEditAlasan"
                                  name="alasan"
                                  rows="4"
                                  maxlength="5000"
                                  placeholder="Jelaskan alasan perubahan data hutang"
                                  required>{{ old('alasan') }}</textarea>

                        <small>
                            Alasan perubahan akan disimpan
                            dalam riwayat aktivitas.
                        </small>

                        @error('alasan')

                            <small class="data-hutang-form-field-error">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>

                </div>

            </section>

        </div>


        {{-- =====================================
             08. RINGKASAN HUTANG
        ====================================== --}}

        <div class="data-hutang-edit-ringkasan">

            <div class="data-hutang-edit-ringkasan-item">

                <span>Nominal Hutang</span>

                <strong id="dataHutangEditRingkasanNominal">

                    {{ $rupiah($hutang->nominal_hutang) }}

                </strong>

            </div>

            <div class="data-hutang-edit-ringkasan-item">

                <span>Total Pembayaran</span>

                <strong id="dataHutangEditRingkasanPembayaran">

                    {{ $rupiah($hutang->total_pembayaran) }}

                </strong>

            </div>

            <div class="data-hutang-edit-ringkasan-item
                        data-hutang-edit-ringkasan-sisa">

                <span>Sisa Hutang</span>

                <strong id="dataHutangEditRingkasanSisa"
                        aria-live="polite">

                    —

                </strong>

            </div>

        </div>


        {{-- =====================================
             09. STATUS PERUBAHAN
        ====================================== --}}

        <div id="dataHutangEditStatusPerubahan"
             class="data-hutang-form-catatan"
             role="status">

            Belum ada perubahan data.

        </div>


        {{-- =====================================
             10. TOMBOL AKSI
        ====================================== --}}

        <div class="data-hutang-form-actions">

            <a href="{{ $detailUrl }}"
               class="data-hutang-form-btn-batal">

                Batal

            </a>

            <button type="submit"
                    id="dataHutangEditBtnSimpan"
                    class="data-hutang-form-btn-simpan"
                    disabled>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection