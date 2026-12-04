
@extends('layouts.app')

@section('page-title', 'Catat Penerimaan Piutang')

@section('content')

@php

    $detailUrl = route(
        'pembukuan.data.piutang.show',
        ['piutangId' => $piutang->id]
    );

    $storeUrl = route(
        'pembukuan.data.piutang.penerimaan.store',
        ['piutangId' => $piutang->id]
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

    $statusPelunasan = match ($piutang->status_pelunasan) {

        'lunas' => 'Lunas',

        'dibayar_sebagian' => 'Dibayar Sebagian',

        default => 'Belum Dibayar',

    };

@endphp

<div class="data-piutang-form-page data-piutang-penerimaan-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-piutang-form-header">

        <div>

            <div class="data-piutang-form-breadcrumb">
                Pembukuan / Data / Piutang / Penerimaan
            </div>

            <h1>Catat Penerimaan Piutang</h1>

            <p>
                Pencatatan penerimaan hak tagih kantor.
            </p>

        </div>

        <a href="{{ $detailUrl }}"
           class="data-piutang-form-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. IDENTITAS PIUTANG
    ========================================== --}}

    <div class="data-piutang-edit-identitas">

        <div>

            <span>Nomor Piutang</span>

            <h2>{{ $piutang->nomor_piutang }}</h2>

            <p>{{ $piutang->nama_debitur }}</p>

        </div>

        <span class="data-piutang-edit-sumber">

            {{ $statusPelunasan }}

        </span>

    </div>


    {{-- =========================================
         03. KETENTUAN PENERIMAAN
    ========================================== --}}

    <div class="data-piutang-form-informasi">

        <strong>Ketentuan Penerimaan Piutang</strong>

        <p>
            Nominal penerimaan harus lebih besar dari nol
            dan tidak boleh melebihi sisa piutang.
        </p>

        <p>
            Setiap penerimaan akan dicatat dalam
            riwayat penerimaan dan riwayat aktivitas.
        </p>

        <p>
            Setelah penerimaan pertama, Akun Piutang
            dan Nominal Piutang tidak dapat diubah.
        </p>

    </div>


    {{-- =========================================
         04. VALIDASI BACKEND
    ========================================== --}}

    @if ($errors->any())

        <div class="data-piutang-form-error"
             id="dataPiutangPenerimaanNotifikasiError"
             role="alert">

            <strong>Data Penerimaan Belum Valid</strong>

            @error('versi_data')

                <p>
                    Informasi piutang telah diperbarui.
                    Periksa kembali nominal piutang,
                    total penerimaan dan sisa piutang
                    sebelum melakukan konfirmasi ulang.
                </p>

            @enderror


            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================
         05. FORMULIR PENERIMAAN
    ========================================== --}}

    <form id="formPenerimaanDataPiutang"
          action="{{ $storeUrl }}"
          method="POST"
          data-nominal-piutang="{{ $piutang->nominal_piutang }}"
          data-total-penerimaan="{{ $piutang->total_penerimaan }}"
          data-sisa-piutang="{{ $piutang->sisa_piutang }}"
          data-tanggal-piutang="{{ $piutang->tanggal_piutang->format('Y-m-d') }}"
          data-tanggal-hari-ini="{{ $tanggalPenerimaan }}">

        @csrf

        
        <input type="hidden"
               name="request_id"
               value="{{ old('request_id', $requestId) }}">

        <input type="hidden"
               name="versi_data"
               value="{{ $versiData }}">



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

                    <label for="dataPiutangPenerimaanTanggalPiutang">
                        Tanggal Piutang
                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanTanggalPiutang"
                           value="{{ $piutang->tanggal_piutang->format('d-m-Y') }}"
                           readonly>

                </div>


                {{-- AKUN PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanAkun">
                        Akun Piutang
                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanAkun"
                           value="{{ $piutang->akun?->kode_akun }} - {{ $piutang->akun?->nama_akun }}"
                           readonly>

                </div>


                {{-- NOMINAL PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanNominalPiutang">
                        Nominal Piutang
                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanNominalPiutang"
                           value="{{ $rupiah($piutang->nominal_piutang) }}"
                           readonly>

                </div>


                {{-- TOTAL PENERIMAAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanTotal">
                        Total Penerimaan
                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanTotal"
                           value="{{ $rupiah($piutang->total_penerimaan) }}"
                           readonly>

                </div>


                {{-- SISA PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanSisa">
                        Sisa Piutang
                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanSisa"
                           value="{{ $rupiah($piutang->sisa_piutang) }}"
                           readonly>

                </div>


                {{-- STATUS PELUNASAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanStatus">
                        Status Pelunasan
                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanStatus"
                           value="{{ $statusPelunasan }}"
                           readonly>

                </div>


                {{-- URAIAN PIUTANG --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanUraian">
                        Uraian Piutang
                    </label>

                    <textarea id="dataPiutangPenerimaanUraian"
                              rows="3"
                              readonly>{{ $piutang->uraian }}</textarea>

                </div>

            </section>


            {{-- =====================================
                 07. DATA PENERIMAAN
            ====================================== --}}

            <section class="data-piutang-form-panel">

                <div class="data-piutang-form-panel-header">

                    <span>02</span>

                    <h2>Data Penerimaan</h2>

                </div>


                {{-- TANGGAL PENERIMAAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanTanggal">

                        Tanggal Penerimaan

                        <span class="data-piutang-form-required">
                            *
                        </span>

                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanTanggal"
                           name="tanggal_penerimaan"
                           value="{{ old('tanggal_penerimaan', $tanggalPenerimaan) }}"
                           placeholder="dd-mm-yyyy"
                           autocomplete="off"
                           required>

                    <small>
                        Tanggal penerimaan tidak boleh sebelum
                        tanggal piutang atau melebihi hari ini.
                    </small>

                    @error('tanggal_penerimaan')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="data-piutang-form-field">
                    <label for="akun_terima_id">Sumber Penerimaan (Kas/Bank) <span class="data-piutang-form-required">*</span></label>
                    <select id="akun_terima_id" name="akun_terima_id" required>
                        <option value="">-- Pilih Sumber Penerimaan (Kas/Bank) --</option>
                        @foreach (\App\Models\PembukuanAkun::query()->where('is_active',true)->where('is_posting',true)->whereIn('kode_akun',['1110','1120'])->orderBy('kode_akun')->get() as $akunJurnal)
                            <option value="{{ $akunJurnal->id }}" @selected((string) old('akun_terima_id') === (string) $akunJurnal->id)>{{ $akunJurnal->kode_akun }} - {{ $akunJurnal->nama_akun }}</option>
                        @endforeach
                    </select>
                    @error('akun_terima_id')<small class="data-piutang-form-field-error">{{ $message }}</small>@enderror
                </div>

                {{-- NOMINAL PENERIMAAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanNominalTampilan">

                        Nominal Penerimaan

                        <span class="data-piutang-form-required">
                            *
                        </span>

                    </label>

                    <div class="data-piutang-form-rupiah">

                        <span>Rp</span>

                        <input type="text"
                               id="dataPiutangPenerimaanNominalTampilan"
                               inputmode="decimal"
                               autocomplete="off"
                               maxlength="24"
                               placeholder="0"
                               required>

                    </div>

                    <input type="hidden"
                           id="dataPiutangPenerimaanNominal"
                           name="nominal_penerimaan"
                           value="{{ old('nominal_penerimaan', '') }}">

                    <small>
                        Maksimal penerimaan:
                        {{ $rupiah($piutang->sisa_piutang) }}
                    </small>

                    @error('nominal_penerimaan')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMOR REFERENSI --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanReferensi">

                        Nomor Referensi Penerimaan

                    </label>

                    <input type="text"
                           id="dataPiutangPenerimaanReferensi"
                           name="nomor_referensi"
                           value="{{ old('nomor_referensi') }}"
                           maxlength="150"
                           placeholder="Nomor bukti penerimaan">

                    <small>
                        Opsional. Nomor bukti transfer,
                        kuitansi atau dokumen penerimaan.
                    </small>

                    @error('nomor_referensi')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KETERANGAN PENERIMAAN --}}

                <div class="data-piutang-form-field">

                    <label for="dataPiutangPenerimaanKeterangan">

                        Keterangan Penerimaan

                    </label>

                    <textarea id="dataPiutangPenerimaanKeterangan"
                              name="keterangan"
                              rows="5"
                              maxlength="5000"
                              placeholder="Keterangan tambahan penerimaan">{{ old('keterangan') }}</textarea>

                    <small>
                        Opsional. Informasi tambahan mengenai
                        penerimaan piutang.
                    </small>

                    @error('keterangan')

                        <small class="data-piutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>

        </div>


        {{-- =====================================
             08. RINGKASAN PENERIMAAN
        ====================================== --}}

        <div class="data-piutang-edit-ringkasan">

            <div class="data-piutang-edit-ringkasan-item">

                <span>Sisa Piutang Sebelum</span>

                <strong id="dataPiutangPenerimaanRingkasanSebelum">

                    {{ $rupiah($piutang->sisa_piutang) }}

                </strong>

            </div>


            <div class="data-piutang-edit-ringkasan-item">

                <span>Penerimaan Saat Ini</span>

                <strong id="dataPiutangPenerimaanRingkasanNominal"
                        aria-live="polite">

                    Rp 0,00

                </strong>

            </div>


            <div class="data-piutang-edit-ringkasan-item
                        data-piutang-edit-ringkasan-sisa">

                <span>Sisa Piutang Setelah</span>

                <strong id="dataPiutangPenerimaanRingkasanSesudah"
                        aria-live="polite">

                    {{ $rupiah($piutang->sisa_piutang) }}

                </strong>

            </div>

        </div>


        {{-- =====================================
             09. PROGRES PELUNASAN
        ====================================== --}}

        <section class="data-piutang-form-panel">

            <div class="data-piutang-form-panel-header">

                <span>03</span>

                <h2>Progres Pelunasan Setelah Penerimaan</h2>

            </div>

            <div class="data-piutang-form-field">

                <label for="dataPiutangPenerimaanProgress">

                    Progres Pelunasan:

                    <strong id="dataPiutangPenerimaanPersentase">

                        —

                    </strong>

                </label>

                <progress id="dataPiutangPenerimaanProgress"
                          class="w-full h-3"
                          value="0"
                          max="100">

                </progress>

            </div>

            <div id="dataPiutangPenerimaanStatusForm"
                 class="data-piutang-form-catatan"
                 role="status">

                Masukkan nominal penerimaan untuk
                menghitung hasil pelunasan piutang.

            </div>

        </section>


        {{-- =====================================
             10. TOMBOL AKSI
        ====================================== --}}

        <div class="data-piutang-form-actions">

            <a href="{{ $detailUrl }}"
               class="data-piutang-form-btn-batal">

                Batal

            </a>

            <button type="submit"
                    id="dataPiutangPenerimaanBtnSimpan"
                    class="data-piutang-form-btn-simpan"
                    disabled>

                Simpan Penerimaan

            </button>

        </div>

    </form>

</div>

@endsection
