@extends('layouts.app')

@section('page-title', 'Edit Data Piutang')

@section('content')

@php

    $detailUrl = route(
        'pembukuan.data.piutang.show',
        $piutang->id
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
        'akun_id' => (string) $piutang->akun_id,
        'nama_debitur' => $piutang->nama_debitur,
        'kontak_debitur' => $piutang->kontak_debitur ?? '',
        'alamat_debitur' => $piutang->alamat_debitur ?? '',
        'uraian' => $piutang->uraian,
        'nomor_referensi' => $piutang->nomor_referensi ?? '',
        'tanggal_jatuh_tempo' =>
            $piutang->tanggal_jatuh_tempo?->format('Y-m-d') ?? '',
        'nominal_piutang' => (string) $piutang->nominal_piutang,
        'keterangan' => $piutang->keterangan ?? '',
    ];

@endphp

<div class="data-piutang-form-page data-piutang-edit-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-piutang-form-header">

        <div>

            <div class="data-piutang-form-breadcrumb">
                Pembukuan / Data / Piutang / Edit
            </div>

            <h1>Edit Data Piutang</h1>

            <p>
                Perubahan data administrasi hak tagih kantor.
            </p>

        </div>

        <a href="{{ $detailUrl }}"
           class="data-piutang-form-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. IDENTITAS PENCATATAN
    ========================================== --}}

    <div class="data-piutang-edit-identitas">

        <div>

            <span>Nomor Piutang</span>

            <h2>{{ $piutang->nomor_piutang }}</h2>

            <p>{{ $piutang->nama_debitur }}</p>

        </div>

        <span class="data-piutang-edit-sumber">
            Pencatatan Manual
        </span>

    </div>


    {{-- =========================================
         03. INFORMASI PENGUNCIAN
    ========================================== --}}

    <div class="data-piutang-form-informasi">

        <strong>Ketentuan Perubahan Data</strong>

        <p>
            Nomor dan tanggal piutang tidak dapat diubah.
            Setiap perubahan wajib disertai alasan
            dan akan dicatat dalam riwayat aktivitas.
        </p>

        @if ($sudahAdaPenerimaan)

            <p>
                Piutang ini sudah memiliki penerimaan.
                Akun Piutang dan Nominal Piutang terkunci.
            </p>

        @endif

    </div>


    {{-- =========================================
         04. VALIDASI BACKEND
    ========================================== --}}

    @if ($errors->any())

        <div class="data-piutang-form-error"
             id="dataPiutangEditNotifikasiError"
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

    <form id="formEditDataPiutang"
          action="{{ $detailUrl }}"
          method="POST"
          data-sudah-ada-penerimaan="{{ $sudahAdaPenerimaan ? '1' : '0' }}"
          data-total-penerimaan="{{ $piutang->total_penerimaan ?? '0.00' }}"
          data-tanggal-piutang="{{ $piutang->tanggal_piutang->format('Y-m-d') }}"
          data-awal="{{ json_encode($dataAwal, JSON_THROW_ON_ERROR) }}">

        @csrf

        @method('PUT')

        <input type="hidden"
               name="versi_data"
               value="{{ old('versi_data', $versiData) }}">


        <div class="data-piutang-form-grid">

            {{-- =====================================
                 06. INFORMASI PIUTANG
            ====================================== --}}

            <section class="data-piutang-form-panel">

                <div class="data-piutang-form-panel-header">

                    <span>01</span>

                    <h2>Informasi Piutang</h2>

                </div>


                {{-- TANGGAL PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditTanggal">
                        Tanggal Piutang
                    </label>

                    <input type="text"
                           id="dataPiutangEditTanggal"
                           class="data-piutang-edit-terkunci"
                           value="{{ $piutang->tanggal_piutang->format('d-m-Y') }}"
                           readonly>

                    <small>
                        Tanggal pencatatan tidak dapat diubah.
                    </small>

                </div>


                {{-- AKUN PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditAkun">

                        Akun Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    @if ($sudahAdaPenerimaan)

                        <input type="text"
                               id="dataPiutangEditAkunTampilan"
                               class="data-piutang-edit-terkunci"
                               value="{{ $piutang->akun?->kode_akun }} - {{ $piutang->akun?->nama_akun }}"
                               readonly>

                        <input type="hidden"
                               id="dataPiutangEditAkun"
                               name="akun_id"
                               value="{{ $piutang->akun_id }}">

                        <small>
                            Terkunci karena sudah ada penerimaan.
                        </small>

                    @else

                        <select id="dataPiutangEditAkun"
                                name="akun_id"
                                required>

                            <option value="">
                                -- Pilih Akun Piutang --
                            </option>

                            @foreach ($daftarAkun as $akun)

                                <option value="{{ $akun->id }}"
                                    @selected(
                                        (string) old('akun_id', $piutang->akun_id)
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

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMINAL PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditNominalTampilan">

                        Nominal Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <div class="data-piutang-form-rupiah">

                        <span>Rp</span>

                        <input type="text"
                               id="dataPiutangEditNominalTampilan"
                               inputmode="decimal"
                               autocomplete="off"
                               maxlength="24"
                               placeholder="0"
                               @readonly($sudahAdaPenerimaan)
                               required>

                    </div>

                    <input type="hidden"
                           id="dataPiutangEditNominal"
                           name="nominal_piutang"
                           value="{{ $sudahAdaPenerimaan
                               ? $piutang->nominal_piutang
                               : old('nominal_piutang', $piutang->nominal_piutang) }}">

                    @if ($sudahAdaPenerimaan)

                        <small>
                            Terkunci karena sudah ada penerimaan.
                        </small>

                    @else

                        <small>
                            Gunakan koma untuk angka desimal,
                            jika diperlukan.
                        </small>

                    @endif

                    @error('nominal_piutang')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- TANGGAL JATUH TEMPO --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditJatuhTempo">
                        Tanggal Jatuh Tempo
                    </label>

                    <div class="data-piutang-edit-tanggal-group">

                        <input type="text"
                               id="dataPiutangEditJatuhTempo"
                               name="tanggal_jatuh_tempo"
                               value="{{ old(
                                   'tanggal_jatuh_tempo',
                                   $piutang->tanggal_jatuh_tempo?->format('Y-m-d')
                               ) }}"
                               placeholder="dd-mm-yyyy"
                               autocomplete="off">

                        <button type="button"
                                id="dataPiutangEditHapusJatuhTempo"
                                class="data-piutang-edit-btn-kosongkan">

                            Kosongkan

                        </button>

                    </div>

                    <small>
                        Kosongkan apabila tidak memiliki jatuh tempo.
                    </small>

                    @error('tanggal_jatuh_tempo')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMOR REFERENSI --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditReferensi">
                        Nomor Referensi
                    </label>

                    <input type="text"
                           id="dataPiutangEditReferensi"
                           name="nomor_referensi"
                           value="{{ old('nomor_referensi', $piutang->nomor_referensi) }}"
                           maxlength="150"
                           placeholder="Nomor invoice, perjanjian atau dokumen">

                    @error('nomor_referensi')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- URAIAN PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditUraian">

                        Uraian Piutang
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <textarea id="dataPiutangEditUraian"
                              name="uraian"
                              rows="4"
                              maxlength="5000"
                              required>{{ old('uraian', $piutang->uraian) }}</textarea>

                    @error('uraian')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>


            {{-- =====================================
                 07. INFORMASI DEBITUR
            ====================================== --}}

            <section class="data-piutang-form-panel">

                <div class="data-piutang-form-panel-header">

                    <span>02</span>

                    <h2>Informasi Debitur</h2>

                </div>


                {{-- NAMA DEBITUR --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditDebitur">

                        Nama Debitur / Pihak Terkait
                        <span class="data-piutang-form-required">*</span>

                    </label>

                    <input type="text"
                           id="dataPiutangEditDebitur"
                           name="nama_debitur"
                           value="{{ old('nama_debitur', $piutang->nama_debitur) }}"
                           maxlength="255"
                           required>

                    @error('nama_debitur')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KONTAK DEBITUR --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditKontak">
                        Kontak
                    </label>

                    <input type="text"
                           id="dataPiutangEditKontak"
                           name="kontak_debitur"
                           value="{{ old('kontak_debitur', $piutang->kontak_debitur) }}"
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

                    <label for="dataPiutangEditAlamat">
                        Alamat
                    </label>

                    <textarea id="dataPiutangEditAlamat"
                              name="alamat_debitur"
                              rows="3"
                              maxlength="5000"
                              placeholder="Alamat debitur">{{ old('alamat_debitur', $piutang->alamat_debitur) }}</textarea>

                    @error('alamat_debitur')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangEditKeterangan">
                        Keterangan
                    </label>

                    <textarea id="dataPiutangEditKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000">{{ old('keterangan', $piutang->keterangan) }}</textarea>

                    @error('keterangan')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- ALASAN PERUBAHAN --}}

                <div class="data-piutang-edit-alasan">

                    <div class="data-piutang-form-field">

                        <label for="dataPiutangEditAlasan">

                            Alasan Perubahan
                            <span class="data-piutang-form-required">*</span>

                        </label>

                        <textarea id="dataPiutangEditAlasan"
                                  name="alasan"
                                  rows="4"
                                  maxlength="5000"
                                  placeholder="Jelaskan alasan perubahan data piutang"
                                  required>{{ old('alasan') }}</textarea>

                        <small>
                            Alasan perubahan akan disimpan
                            dalam riwayat aktivitas.
                        </small>

                        @error('alasan')

                            <small class="data-piutang-form-field-error">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>

                </div>

            </section>

        </div>


        {{-- =====================================
             08. RINGKASAN PIUTANG
        ====================================== --}}

        <div class="data-piutang-edit-ringkasan">

            <div class="data-piutang-edit-ringkasan-item">

                <span>Nominal Piutang</span>

                <strong id="dataPiutangEditRingkasanNominal">

                    {{ $rupiah($piutang->nominal_piutang) }}

                </strong>

            </div>

            <div class="data-piutang-edit-ringkasan-item">

                <span>Total Penerimaan</span>

                <strong id="dataPiutangEditRingkasanPenerimaan">

                    {{ $rupiah($piutang->total_penerimaan) }}

                </strong>

            </div>

            <div class="data-piutang-edit-ringkasan-item
                        data-piutang-edit-ringkasan-sisa">

                <span>Sisa Piutang</span>

                <strong id="dataPiutangEditRingkasanSisa"
                        aria-live="polite">

                    —

                </strong>

            </div>

        </div>


        {{-- =====================================
             09. STATUS PERUBAHAN
        ====================================== --}}

        <div id="dataPiutangEditStatusPerubahan"
             class="data-piutang-form-catatan"
             role="status">

            Belum ada perubahan data.

        </div>


        {{-- =====================================
             10. TOMBOL AKSI
        ====================================== --}}

        <div class="data-piutang-form-actions">

            <a href="{{ $detailUrl }}"
               class="data-piutang-form-btn-batal">

                Batal

            </a>

            <button type="submit"
                    id="dataPiutangEditBtnSimpan"
                    class="data-piutang-form-btn-simpan"
                    disabled>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection