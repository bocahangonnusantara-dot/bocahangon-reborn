
@extends('layouts.app')

@section('page-title', 'Catat Pembayaran Hutang')

@section('content')

@php

    $detailUrl = route(
        'pembukuan.data.hutang.show',
        ['hutangId' => $hutang->id]
    );

    $storeUrl = route(
        'pembukuan.data.hutang.pembayaran.store',
        ['hutangId' => $hutang->id]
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

    $statusPelunasan = match ($hutang->status_pelunasan) {

        'lunas' => 'Lunas',

        'dibayar_sebagian' => 'Dibayar Sebagian',

        default => 'Belum Dibayar',

    };

@endphp

<div class="data-hutang-form-page data-hutang-pembayaran-page">

    {{-- =========================================
         01. HEADER HALAMAN
    ========================================== --}}

    <div class="data-hutang-form-header">

        <div>

            <div class="data-hutang-form-breadcrumb">
                Pembukuan / Data / Hutang / Pembayaran
            </div>

            <h1>Catat Pembayaran Hutang</h1>

            <p>
                Pencatatan pembayaran kewajiban kantor.
            </p>

        </div>

        <a href="{{ $detailUrl }}"
           class="data-hutang-form-btn-kembali">

            &larr; Kembali

        </a>

    </div>


    {{-- =========================================
         02. IDENTITAS HUTANG
    ========================================== --}}

    <div class="data-hutang-edit-identitas">

        <div>

            <span>Nomor Hutang</span>

            <h2>{{ $hutang->nomor_hutang }}</h2>

            <p>{{ $hutang->nama_kreditur }}</p>

        </div>

        <span class="data-hutang-edit-sumber">

            {{ $statusPelunasan }}

        </span>

    </div>


    {{-- =========================================
         03. KETENTUAN PEMBAYARAN
    ========================================== --}}

    <div class="data-hutang-form-informasi">

        <strong>Ketentuan Pembayaran Hutang</strong>

        <p>
            Nominal pembayaran harus lebih besar dari nol
            dan tidak boleh melebihi sisa hutang.
        </p>

        <p>
            Setiap pembayaran akan dicatat dalam
            riwayat pembayaran dan riwayat aktivitas.
        </p>

        <p>
            Setelah pembayaran pertama, Akun Hutang
            dan Nominal Hutang tidak dapat diubah.
        </p>

    </div>


    {{-- =========================================
         04. VALIDASI BACKEND
    ========================================== --}}

    @if ($errors->any())

        <div class="data-hutang-form-error"
             id="dataHutangPembayaranNotifikasiError"
             role="alert">

            <strong>Data Pembayaran Belum Valid</strong>

            @error('versi_data')

                <p>
                    Informasi hutang telah diperbarui.
                    Periksa kembali nominal hutang,
                    total pembayaran dan sisa hutang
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
         05. FORMULIR PEMBAYARAN
    ========================================== --}}

    <form id="formPembayaranDataHutang"
          action="{{ $storeUrl }}"
          method="POST"
          data-nominal-hutang="{{ $hutang->nominal_hutang }}"
          data-total-pembayaran="{{ $hutang->total_pembayaran }}"
          data-sisa-hutang="{{ $hutang->sisa_hutang }}"
          data-tanggal-hutang="{{ $hutang->tanggal_hutang->format('Y-m-d') }}"
          data-tanggal-hari-ini="{{ $tanggalPembayaran }}">

        @csrf

        
        <input type="hidden"
               name="request_id"
               value="{{ old('request_id', $requestId) }}">

        <input type="hidden"
               name="versi_data"
               value="{{ $versiData }}">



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

                    <label for="dataHutangPembayaranTanggalHutang">
                        Tanggal Hutang
                    </label>

                    <input type="text"
                           id="dataHutangPembayaranTanggalHutang"
                           value="{{ $hutang->tanggal_hutang->format('d-m-Y') }}"
                           readonly>

                </div>


                {{-- AKUN HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranAkun">
                        Akun Hutang
                    </label>

                    <input type="text"
                           id="dataHutangPembayaranAkun"
                           value="{{ $hutang->akun?->kode_akun }} - {{ $hutang->akun?->nama_akun }}"
                           readonly>

                </div>


                {{-- NOMINAL HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranNominalHutang">
                        Nominal Hutang
                    </label>

                    <input type="text"
                           id="dataHutangPembayaranNominalHutang"
                           value="{{ $rupiah($hutang->nominal_hutang) }}"
                           readonly>

                </div>


                {{-- TOTAL PEMBAYARAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranTotal">
                        Total Pembayaran
                    </label>

                    <input type="text"
                           id="dataHutangPembayaranTotal"
                           value="{{ $rupiah($hutang->total_pembayaran) }}"
                           readonly>

                </div>


                {{-- SISA HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranSisa">
                        Sisa Hutang
                    </label>

                    <input type="text"
                           id="dataHutangPembayaranSisa"
                           value="{{ $rupiah($hutang->sisa_hutang) }}"
                           readonly>

                </div>


                {{-- STATUS PELUNASAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranStatus">
                        Status Pelunasan
                    </label>

                    <input type="text"
                           id="dataHutangPembayaranStatus"
                           value="{{ $statusPelunasan }}"
                           readonly>

                </div>


                {{-- URAIAN HUTANG --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranUraian">
                        Uraian Hutang
                    </label>

                    <textarea id="dataHutangPembayaranUraian"
                              rows="3"
                              readonly>{{ $hutang->uraian }}</textarea>

                </div>

            </section>


            {{-- =====================================
                 07. DATA PEMBAYARAN
            ====================================== --}}

            <section class="data-hutang-form-panel">

                <div class="data-hutang-form-panel-header">

                    <span>02</span>

                    <h2>Data Pembayaran</h2>

                </div>


                <div class="data-hutang-form-field">
 <label for="akun_bayar_id">Sumber Pembayaran (Kas/Bank) *</label>
 <select id="akun_bayar_id" name="akun_bayar_id" required>
 <option value="">-- Pilih Akun --</option>
 @foreach (\App\Models\PembukuanAkun::query()->where('is_active', true)->where('is_posting', true)->whereIn('kode_akun', ['1110','1120'])->orderBy('kode_akun')->get() as $akunJurnal)
 <option value="{{ $akunJurnal->id }}" @selected((string) old('akun_bayar_id') === (string) $akunJurnal->id)>{{ $akunJurnal->kode_akun }} - {{ $akunJurnal->nama_akun }}</option>
 @endforeach
 </select>
 @error('akun_bayar_id')<small class="data-hutang-form-field-error">{{ $message }}</small>@enderror
 </div>
 {{-- TANGGAL PEMBAYARAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranTanggal">

                        Tanggal Pembayaran

                        <span class="data-hutang-form-required">
                            *
                        </span>

                    </label>

                    <input type="text"
                           id="dataHutangPembayaranTanggal"
                           name="tanggal_pembayaran"
                           value="{{ old('tanggal_pembayaran', $tanggalPembayaran) }}"
                           placeholder="dd-mm-yyyy"
                           autocomplete="off"
                           required>

                    <small>
                        Tanggal pembayaran tidak boleh sebelum
                        tanggal hutang atau melebihi hari ini.
                    </small>

                    @error('tanggal_pembayaran')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMINAL PEMBAYARAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranNominalTampilan">

                        Nominal Pembayaran

                        <span class="data-hutang-form-required">
                            *
                        </span>

                    </label>

                    <div class="data-hutang-form-rupiah">

                        <span>Rp</span>

                        <input type="text"
                               id="dataHutangPembayaranNominalTampilan"
                               inputmode="decimal"
                               autocomplete="off"
                               maxlength="24"
                               placeholder="0"
                               required>

                    </div>

                    <input type="hidden"
                           id="dataHutangPembayaranNominal"
                           name="nominal_pembayaran"
                           value="{{ old('nominal_pembayaran', '') }}">

                    <small>
                        Maksimal pembayaran:
                        {{ $rupiah($hutang->sisa_hutang) }}
                    </small>

                    @error('nominal_pembayaran')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- NOMOR REFERENSI --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranReferensi">

                        Nomor Referensi Pembayaran

                    </label>

                    <input type="text"
                           id="dataHutangPembayaranReferensi"
                           name="nomor_referensi"
                           value="{{ old('nomor_referensi') }}"
                           maxlength="150"
                           placeholder="Nomor bukti pembayaran">

                    <small>
                        Opsional. Nomor bukti transfer,
                        kuitansi atau dokumen pembayaran.
                    </small>

                    @error('nomor_referensi')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                {{-- KETERANGAN PEMBAYARAN --}}

                <div class="data-hutang-form-field">

                    <label for="dataHutangPembayaranKeterangan">

                        Keterangan Pembayaran

                    </label>

                    <textarea id="dataHutangPembayaranKeterangan"
                              name="keterangan"
                              rows="5"
                              maxlength="5000"
                              placeholder="Keterangan tambahan pembayaran">{{ old('keterangan') }}</textarea>

                    <small>
                        Opsional. Informasi tambahan mengenai
                        pembayaran hutang.
                    </small>

                    @error('keterangan')

                        <small class="data-hutang-form-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </section>

        </div>


        {{-- =====================================
             08. RINGKASAN PEMBAYARAN
        ====================================== --}}

        <div class="data-hutang-edit-ringkasan">

            <div class="data-hutang-edit-ringkasan-item">

                <span>Sisa Hutang Sebelum</span>

                <strong id="dataHutangPembayaranRingkasanSebelum">

                    {{ $rupiah($hutang->sisa_hutang) }}

                </strong>

            </div>


            <div class="data-hutang-edit-ringkasan-item">

                <span>Pembayaran Saat Ini</span>

                <strong id="dataHutangPembayaranRingkasanNominal"
                        aria-live="polite">

                    Rp 0,00

                </strong>

            </div>


            <div class="data-hutang-edit-ringkasan-item
                        data-hutang-edit-ringkasan-sisa">

                <span>Sisa Hutang Setelah</span>

                <strong id="dataHutangPembayaranRingkasanSesudah"
                        aria-live="polite">

                    {{ $rupiah($hutang->sisa_hutang) }}

                </strong>

            </div>

        </div>


        {{-- =====================================
             09. PROGRES PELUNASAN
        ====================================== --}}

        <section class="data-hutang-form-panel">

            <div class="data-hutang-form-panel-header">

                <span>03</span>

                <h2>Progres Pelunasan Setelah Pembayaran</h2>

            </div>

            <div class="data-hutang-form-field">

                <label for="dataHutangPembayaranProgress">

                    Progres Pelunasan:

                    <strong id="dataHutangPembayaranPersentase">

                        —

                    </strong>

                </label>

                <progress id="dataHutangPembayaranProgress"
                          class="w-full h-3"
                          value="0"
                          max="100">

                </progress>

            </div>

            <div id="dataHutangPembayaranStatusForm"
                 class="data-hutang-form-catatan"
                 role="status">

                Masukkan nominal pembayaran untuk
                menghitung hasil pelunasan hutang.

            </div>

        </section>


        {{-- =====================================
             10. TOMBOL AKSI
        ====================================== --}}

        <div class="data-hutang-form-actions">

            <a href="{{ $detailUrl }}"
               class="data-hutang-form-btn-batal">

                Batal

            </a>

            <button type="submit"
                    id="dataHutangPembayaranBtnSimpan"
                    class="data-hutang-form-btn-simpan"
                    disabled>

                Simpan Pembayaran

            </button>

        </div>

    </form>

</div>

@endsection
