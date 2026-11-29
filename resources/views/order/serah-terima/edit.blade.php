
@extends('layouts.app')

@section('page-title', 'Edit Serah Terima')

@section('content')

<div class="st-form-page">

    {{-- =========================================
         HEADER FORMULIR
    ========================================= --}}

    <div class="st-form-header">

        <div>
            <h1>Edit Serah Terima</h1>

            <p>
                Pencatatan penyerahan dokumen Klien
                untuk pekerjaan Notaris, PPAT, dan Instansi.
            </p>
        </div>

        <a href="{{ route('order.serah-terima.show', $serahTerima->id) }}"
           class="st-btn-secondary">

            Kembali ke Detail Serah Terima

        </a>

    </div>


    <form id="formEditSerahTerima"
          method="POST"
          action="{{ route('order.serah-terima.update', $serahTerima->id) }}">

        @csrf

        @method('PUT')
        <input type="hidden" id="stVersiData" name="versi_data" value="{{ $versiData }}">
        <script type="application/json" id="stDataAwal">@json($dataAwal, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>


        {{-- =========================================
             BAGIAN 1 - INFORMASI SERAH TERIMA
        ========================================= --}}

        <section class="st-form-section">

            <h2>1. Informasi Serah Terima</h2>

            <div class="st-form-grid">

                <div class="st-field">

                    <label>Nomor Serah Terima</label>

                    <input type="text"
                           value="{{ $serahTerima->nomor_serah_terima }}"
                           readonly>

                </div>

                <div class="st-field">

                    <label for="stTanggal">
                        Tanggal Serah Terima
                        <span class="st-required">*</span>
                    </label>

                    <input type="date"
                           id="stTanggal"
                           name="tanggal_serah_terima"
                           value="{{ $tanggalSerahTerima }}" min="{{ $tanggalMinimum }}" max="{{ $tanggalMaksimum }}"
                           required>

                </div>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 2 - SUMBER PENERIMAAN DOKUMEN
        ========================================= --}}

        <section class="st-form-section">

            <h2>2. Sumber Penyerahan Dokumen</h2>

            <div class="st-radio-group">

                <label class="st-radio-option">

                    <input type="radio"
                           name="sumber_penyerahan"
                           value="dengan_order"
                           checked>

                    Dengan Order Pekerjaan

                </label>

                <label class="st-radio-option">

                    <input type="radio"
                           name="sumber_penyerahan"
                           value="tanpa_order">

                    Tanpa Order Pekerjaan

                </label>

            </div>


            {{-- PILIH ORDER PEKERJAAN --}}

            <div id="stPanelOrder"
                 class="st-field">

                <label for="stCariOrder">
                    Cari Order Pekerjaan
                </label>

                <input type="search"
                       id="stCariOrder"
                       placeholder="Cari Nomor Order / Nama Klien..."
                       autocomplete="off">

                <label for="stOrderId">
                    Pilih Order Pekerjaan
                    <span class="st-required">*</span>
                </label>

                <select id="stOrderId"
                        name="order_pekerjaan_id"
                        required>

                    <option value="">
                        -- Pilih Order Pekerjaan --
                    </option>

                    @foreach ($daftarOrder as $order)

                        <option value="{{ $order->id }}"
                                data-nama="{{ $order->nama_klien }}"
                                data-kontak="{{ $order->kontak_klien }}"
                                data-alamat="{{ $order->alamat_klien }}"
                                data-jenis="{{ $order->jenis_klien }}"
                                data-klien-id="{{ $order->klien_id }}">

                            {{ $order->nomor_order }}
                            -
                            {{ $order->nama_klien }}

                        </option>

                    @endforeach

                </select>

                <small>
                    Identitas Klien otomatis diambil
                    dari Order Pekerjaan yang dipilih.
                </small>

            </div>


            {{-- TANPA ORDER PEKERJAAN --}}

            <div id="stPanelTanpaOrder"
                 class="st-hidden">

                <div class="st-field">

                    <label>Sumber Identitas Klien</label>

                    <div class="st-radio-group">

                        <label class="st-radio-option">

                            <input type="radio"
                                   name="pilihan_klien"
                                   value="terdaftar"
                                   checked
                                   disabled>

                            Klien Terdaftar

                        </label>

                        <label class="st-radio-option">

                            <input type="radio"
                                   name="pilihan_klien"
                                   value="manual"
                                   disabled>

                            Klien Baru / Input Manual

                        </label>

                    </div>

                </div>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 3 - IDENTITAS KLIEN
        ========================================= --}}

        <section class="st-form-section">

            <h2>3. Identitas Klien</h2>

            <input type="hidden"
                   id="stSumberKlien"
                   name="sumber_klien"
                   value="order">

            <div class="st-form-grid">

                <div class="st-field">

                    <label for="stJenisKlien">
                        Jenis Klien
                    </label>

                    <select id="stJenisKlien"
                            name="jenis_klien"
                            disabled>

                        <option value="">
                            -- Pilih Jenis Klien --
                        </option>

                        @foreach ($daftarJenisKlien as $nilai => $label)

                            <option value="{{ $nilai }}">
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- PILIH KLIEN TERDAFTAR --}}

                <div id="stPanelKlienTerdaftar"
                     class="st-field st-hidden">

                    <label for="stKlienId">
                        Pilih Klien
                        <span class="st-required">*</span>
                    </label>

                    <select id="stKlienId"
                            name="klien_id"
                            data-url="{{ route('referensi.klien') }}"
                            disabled>

                        <option value="">
                            -- Pilih Klien --
                        </option>

                    </select>

                </div>


                <div class="st-field">

                    <label for="stNamaKlien">
                        Nama Klien / Perusahaan
                        <span class="st-required">*</span>
                    </label>

                    <input type="text"
                           id="stNamaKlien"
                           name="nama_klien"
                           maxlength="255"
                           placeholder="Nama Klien / Perusahaan"
                           readonly
                           required>

                </div>


                <div class="st-field">

                    <label for="stKontakKlien">
                        Nomor Kontak
                    </label>

                    <input type="text"
                           id="stKontakKlien"
                           name="kontak_klien"
                           maxlength="255"
                           placeholder="Nomor HP / Telepon"
                           readonly>

                </div>


                <div class="st-field st-full-width">

                    <label for="stAlamatKlien">
                        Alamat Klien
                    </label>

                    <textarea id="stAlamatKlien"
                              name="alamat_klien"
                              rows="3"
                              maxlength="5000"
                              placeholder="Alamat lengkap Klien"
                              readonly></textarea>

                </div>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 4 - INFORMASI PENYERAHAN
        ========================================= --}}

        <section class="st-form-section">

            <h2>4. Informasi Penyerahan Dokumen</h2>

            <div class="st-form-grid">

                <div class="st-field">

                    <label for="stDiserahkanOleh">
                        Diserahkan Oleh
                        <span class="st-required">*</span>
                    </label>

                    <input type="text"
                           id="stDiserahkanOleh"
                           name="diserahkan_oleh"
                            value="{{ $diserahkanOleh }}"
                           maxlength="255"
                           placeholder="Nama pihak yang menyerahkan"
                           required>

                </div>


                <div class="st-field">

                    <label for="stDiterimaOleh">
                        Diterima Oleh
                        <span class="st-required">*</span>
                    </label>

                    <input type="text"
                           id="stDiterimaOleh"
                           name="diterima_oleh" value="{{ $serahTerima->diterima_oleh }}"
                           
                           maxlength="255"
                           placeholder="Nama pihak penerima"
                           required>

                </div>

            </div>

        </section>


        {{-- =========================================
     BAGIAN 5 - RINCIAN DOKUMEN
========================================= --}}

<section class="st-form-section">

    <h2>5. Rincian Dokumen</h2>
<div class="st-field"><label for="stSumberDokumen">Sumber Dokumen</label><select id="stSumberDokumen"><option value="tanda_terima">Dokumen dari Tanda Terima</option><option value="hasil_pekerjaan">Dokumen Hasil Pekerjaan</option></select></div>
<div class="st-field" id="stPanelAsal"><label for="stDokumenAsal">Dokumen Tanda Terima</label><select id="stDokumenAsal"><option value="">-- Pilih dokumen --</option></select><small id="stSisaDokumen">Pilih identitas Klien terlebih dahulu.</small></div>
<script type="application/json" id="stReferensiAsal">@json($daftarDokumenTandaTerima, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>

    <div class="st-form-grid">

        <div class="st-field st-full-width" id="stPanelMaster">

            <div class="st-master-dokumen-header">

        <label for="stNamaDokumen">
            Nama Dokumen
            <span class="st-required">*</span>
        </label>

        <button type="button"
                id="stTambahMasterDokumen"
                class="st-btn-secondary"
                data-url="{{ route('order.master-dokumen.quick-store') }}"
                disabled>

            + Dokumen Baru

        </button>

    </div>

    <input type="search"
           id="stCariMasterDokumen"
           placeholder="Cari nama dokumen atau singkatan..."
           autocomplete="off"
           aria-label="Cari Master Dokumen">

    <select id="stNamaDokumen"
            data-url="{{ route('order.master-dokumen.referensi') }}"
            disabled>

        <option value="">
            -- Memuat Master Dokumen --
        </option>

    </select>

    <small id="stStatusMasterDokumen"
           role="status"
           aria-live="polite">

        Pilih dokumen dari Master Dokumen.

    </small>

</div>


                <div class="st-field">

                    <label for="stNomorDokumen">
                        Nomor Dokumen
                    </label>

                    <input type="text"
                           id="stNomorDokumen"
                           maxlength="255"
                           placeholder="Nomor sertipikat / dokumen">

                </div>


                <div class="st-field">

                    <label for="stAtasNama">
                        Atas Nama
                    </label>

                    <input type="text"
                           id="stAtasNama"
                           maxlength="255"
                           placeholder="Nama pemilik dokumen">

                </div>


                <div class="st-field">

                    <label for="stJenisDokumen">
                        Jenis Dokumen
                        <span class="st-required">*</span>
                    </label>

                    <select id="stJenisDokumen">

                        <option value="">
                            -- Pilih Jenis Dokumen --
                        </option>

                        @foreach ($daftarJenisDokumen as $nilai => $label)

                            <option value="{{ $nilai }}">
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>


                <div class="st-field">

                    <label for="stJumlahDokumen">
                        Jumlah
                        <span class="st-required">*</span>
                    </label>

                    <input type="number"
                           id="stJumlahDokumen"
                           value="1"
                           min="1"
                           max="999999"
                           step="1">

                </div>


                <div class="st-field">

                    <label for="stSatuanDokumen">
                        Satuan
                        <span class="st-required">*</span>
                    </label>

                    <select id="stSatuanDokumen">

                        <option value="">
                            -- Pilih Satuan --
                        </option>

                        @foreach ($daftarSatuanDokumen as $nilai => $label)

                            <option value="{{ $nilai }}">
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>
<small>
    Satuan otomatis mengikuti Master Dokumen
    dan dapat disesuaikan apabila diperlukan.
</small>
                </div>


                <div class="st-field st-full-width">

                    <label for="stKeteranganDokumen">
                        Keterangan Dokumen
                    </label>

                    <textarea id="stKeteranganDokumen"
                              rows="2"
                              maxlength="5000"
                              placeholder="Keterangan tambahan dokumen"></textarea>

                </div>

            </div>


            {{-- TOMBOL TAMBAH / EDIT DOKUMEN --}}

            <div class="st-document-actions">

                <button type="button"
                        id="stBatalEditDokumen"
                        class="st-btn-secondary st-hidden">

                    Batal Edit

                </button>

                <button type="button"
                        id="stTambahDokumen"
                        class="st-btn-primary">

                    + Tambah ke Tabel

                </button>

            </div>


            {{-- TABEL RINCIAN DOKUMEN --}}

            <div class="st-table-wrapper">

                <table class="st-document-table">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Dokumen / Sumber</th>
                            <th>Nomor Dokumen</th>
                            <th>Atas Nama</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody id="stTabelDokumen">

                        <tr>

                            <td colspan="9"
                                class="st-table-empty">

                                Belum ada dokumen ditambahkan.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <div class="st-document-summary">

                Total Item Dokumen:

                <strong id="stTotalDokumen">0</strong>

            </div>


            {{-- DATA RINCIAN UNTUK BACKEND --}}

            <input type="hidden"
                   id="stDataDokumen"
                   name="dokumen"
                   value="[]">

        </section>


        {{-- =========================================
             BAGIAN 6 - KETERANGAN SERAH TERIMA
        ========================================= --}}

        <section class="st-form-section">

            <h2>6. Keterangan Serah Terima</h2>

            <div class="st-field">

                <label for="stKeterangan">
                    Keterangan
                </label>

                <textarea id="stKeterangan"
                          name="keterangan"
                          rows="4"
                          maxlength="10000"
                          placeholder="Masukkan catatan penyerahan dokumen apabila diperlukan...">{{ $serahTerima->keterangan }}</textarea>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 7 - PENYIMPANAN
        ========================================= --}}

        <section class="st-form-section">

            <h2>7. Alasan Perubahan</h2>
            <div class="st-field"><label for="stAlasanPerubahan">Alasan Perubahan *</label><textarea id="stAlasanPerubahan" name="alasan" maxlength="5000" required rows="3"></textarea></div>
            <div id="stValidasiForm"
                 class="st-validation"
                 role="status"
                 aria-live="polite">

                Lengkapi identitas Klien dan tambahkan
                minimal satu item dokumen.

            </div>

            <div class="st-form-footer">

                <a href="{{ route('order.serah-terima.show', $serahTerima->id) }}"
                   class="st-btn-secondary">

                    Kembali

                </a>

                <button type="submit"
                        id="stSimpan"
                        class="st-btn-primary"
                        disabled>

                    Simpan Perubahan

                </button>

            </div>

        </section>

    </form>

</div>

@endsection
