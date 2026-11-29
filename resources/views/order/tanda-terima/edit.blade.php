
@extends('layouts.app')

@section('page-title', 'Edit Tanda Terima')

@section('content')

<div class="tt-form-page">

    {{-- =========================================
         HEADER FORMULIR
    ========================================= --}}

    <div class="tt-form-header">

    <div>

        <h1>Edit Tanda Terima</h1>

        <p>
            Perubahan data penerimaan dokumen Klien
            dengan pencatatan riwayat perubahan.
        </p>

    </div>

    <a href="{{ route('order.tanda-terima.show', $tandaTerima->id) }}"
       class="tt-btn-secondary">

        Kembali ke Detail Tanda Terima

    </a>

</div>


    <form id="formEditTandaTerima"
      method="POST"
      action="{{ route('order.tanda-terima.update', $tandaTerima->id) }}">

    @csrf
    @method('PUT')

    <input type="hidden"
           id="ttVersiData"
           name="versi_data"
           value="{{ $versiData }}">

    <script type="application/json" id="ttDataAwal">
        @json($dataAwal, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    </script>


        {{-- =========================================
             BAGIAN 1 - INFORMASI TANDA TERIMA
        ========================================= --}}

        <section class="tt-form-section">

            <h2>1. Informasi Tanda Terima</h2>

            <div class="tt-form-grid">

                <div class="tt-field">

                    <label>Nomor Tanda Terima</label>

                    <input type="text"
       id="ttNomorTandaTerima"
       value="{{ $nomorTandaTerima }}"
       readonly>

<small>
    Nomor Tanda Terima tidak dapat diubah.
</small>

                </div>

                <div class="tt-field">

                    <label for="ttTanggal">
                        Tanggal Tanda Terima
                        <span class="tt-required">*</span>
                    </label>

                    <input type="date"
       id="ttTanggal"
       name="tanggal_tanda_terima"
       value="{{ $tanggalTandaTerima }}"
       min="{{ $tanggalMinimum }}"
       max="{{ $tanggalMaksimum }}"
       required>

<small>
    Perubahan tanggal hanya diperbolehkan
    dalam bulan dan tahun penomoran yang sama.
</small>

                </div>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 2 - SUMBER PENERIMAAN DOKUMEN
        ========================================= --}}

        <section class="tt-form-section">

            <h2>2. Sumber Penerimaan Dokumen</h2>

            <div class="tt-radio-group">

    <label class="tt-radio-option">

        <input type="radio"
               name="sumber_penerimaan"
               value="dengan_order"
               @checked($tandaTerima->order_pekerjaan_id !== null)>

        Dengan Order Pekerjaan

    </label>

    <label class="tt-radio-option">

        <input type="radio"
               name="sumber_penerimaan"
               value="tanpa_order"
               @checked($tandaTerima->order_pekerjaan_id === null)>

        Tanpa Order Pekerjaan

    </label>

</div>


            {{-- PILIH ORDER PEKERJAAN --}}

            <div id="ttPanelOrder"
     class="tt-field {{ $tandaTerima->order_pekerjaan_id === null ? 'tt-hidden' : '' }}">

                <label for="ttCariOrder">
                    Cari Order Pekerjaan
                </label>

                <input type="search"
                       id="ttCariOrder"
                       placeholder="Cari Nomor Order / Nama Klien..."
                       autocomplete="off">

                <label for="ttOrderId">
                    Pilih Order Pekerjaan
                    <span class="tt-required">*</span>
                </label>

               <select id="ttOrderId"
        name="order_pekerjaan_id"
        @required($tandaTerima->order_pekerjaan_id !== null)
        @disabled($tandaTerima->order_pekerjaan_id === null)>

                    <option value="">
                        -- Pilih Order Pekerjaan --
                    </option>

                    @foreach ($daftarOrder as $order)

    <option value="{{ $order->id }}"
            data-nama="{{ $order->nama_klien }}"
            data-kontak="{{ $order->kontak_klien }}"
            data-alamat="{{ $order->alamat_klien }}"
            data-jenis="{{ $order->jenis_klien }}"
            data-klien-id="{{ $order->klien_id }}"
            @selected((int) $tandaTerima->order_pekerjaan_id === (int) $order->id)>

        {{ $order->nomor_order }} - {{ $order->nama_klien }}

    </option>

@endforeach

                </select>

                <small>
                    Identitas Klien otomatis diambil
                    dari Order Pekerjaan yang dipilih.
                </small>

            </div>


            {{-- TANPA ORDER PEKERJAAN --}}

            <div id="ttPanelTanpaOrder"
     class="{{ $tandaTerima->order_pekerjaan_id !== null ? 'tt-hidden' : '' }}">

                <div class="tt-field">

                    <label>Sumber Identitas Klien</label>

                    <div class="tt-radio-group">

                        <label class="tt-radio-option">

                            <input type="radio"
       name="pilihan_klien"
       value="terdaftar"
       @checked($tandaTerima->sumber_klien !== 'manual')
       @disabled($tandaTerima->order_pekerjaan_id !== null)>
                            Klien Terdaftar

                        </label>

                        <label class="tt-radio-option">

                            <input type="radio"
       name="pilihan_klien"
       value="manual"
       @checked($tandaTerima->sumber_klien === 'manual')
       @disabled($tandaTerima->order_pekerjaan_id !== null)>

                            Klien Baru / Input Manual

                        </label>

                    </div>

                </div>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 3 - IDENTITAS KLIEN
        ========================================= --}}

        <section class="tt-form-section">

            <h2>3. Identitas Klien</h2>

            <input type="hidden"
       id="ttSumberKlien"
       name="sumber_klien"
       value="{{ $tandaTerima->sumber_klien }}">

            <div class="tt-form-grid">

                <div class="tt-field">

                    <label for="ttJenisKlien">
                        Jenis Klien
                    </label>

                    <select id="ttJenisKlien"
        name="jenis_klien"
        @disabled($tandaTerima->sumber_klien === 'order')
        @required($tandaTerima->sumber_klien !== 'order')>

                        <option value="">
                            -- Pilih Jenis Klien --
                        </option>

                        @foreach ($daftarJenisKlien as $nilai => $label)

                            <option value="{{ $nilai }}"
        @selected($tandaTerima->jenis_klien === $nilai)>
    {{ $label }}
</option>

                        @endforeach

                    </select>

                </div>


                {{-- PILIH KLIEN TERDAFTAR --}}

               <div id="ttPanelKlienTerdaftar"
     class="tt-field {{ $tandaTerima->sumber_klien !== 'terdaftar' ? 'tt-hidden' : '' }}">

                    <label for="ttKlienId">
                        Pilih Klien
                        <span class="tt-required">*</span>
                    </label>

                    <select id="ttKlienId"
        name="klien_id"
        data-url="{{ route('referensi.klien') }}"
        @disabled($tandaTerima->sumber_klien !== 'terdaftar')
        @required($tandaTerima->sumber_klien === 'terdaftar')>

    <option value="">
        -- Pilih Klien --
    </option>

    @if (
        $tandaTerima->sumber_klien === 'terdaftar' &&
        $tandaTerima->klien_id !== null
    )

        <option value="{{ $tandaTerima->klien_id }}"
                selected>

            {{ $tandaTerima->nama_klien }}

        </option>

    @endif

</select>

                </div>


                <div class="tt-field">

                    <label for="ttNamaKlien">
                        Nama Klien / Perusahaan
                        <span class="tt-required">*</span>
                    </label>

                    <input type="text"
       id="ttNamaKlien"
       name="nama_klien"
       value="{{ $tandaTerima->nama_klien }}"
       maxlength="255"
       placeholder="Nama Klien / Perusahaan"
       @readonly($tandaTerima->sumber_klien !== 'manual')
       required>

                </div>


                <div class="tt-field">

                    <label for="ttKontakKlien">
                        Nomor Kontak
                    </label>

                    <input type="text"
       id="ttKontakKlien"
       name="kontak_klien"
       value="{{ $tandaTerima->kontak_klien }}"
       maxlength="255"
       placeholder="Nomor HP / Telepon"
       @readonly($tandaTerima->sumber_klien !== 'manual')>

                </div>


                <div class="tt-field tt-full-width">

                    <label for="ttAlamatKlien">
                        Alamat Klien
                    </label>

                   <textarea id="ttAlamatKlien"
          name="alamat_klien"
          rows="3"
          maxlength="5000"
          placeholder="Alamat lengkap Klien"
          @readonly($tandaTerima->sumber_klien !== 'manual')>{{ $tandaTerima->alamat_klien }}</textarea>

                </div>

            </div>

        </section>


        {{-- =========================================
             BAGIAN 4 - INFORMASI PENYERAHAN
        ========================================= --}}

        <section class="tt-form-section">

            <h2>4. Informasi Penyerahan Dokumen</h2>

            <div class="tt-form-grid">

                <div class="tt-field">

                    <label for="ttDiserahkanOleh">
                        Diserahkan Oleh
                        <span class="tt-required">*</span>
                    </label>

                    <input type="text"
                           id="ttDiserahkanOleh"
                           name="diserahkan_oleh"
                           value="{{ $tandaTerima->diserahkan_oleh }}"
                           maxlength="255"
                           placeholder="Nama pihak yang menyerahkan"
                           required>

                </div>


                <div class="tt-field">

                    <label for="ttDiterimaOleh">
                        Diterima Oleh
                        <span class="tt-required">*</span>
                    </label>

                    <input type="text"
                           id="ttDiterimaOleh"
                           name="diterima_oleh"
                           value="{{ $diterimaOleh }}"
                           maxlength="255"
                           placeholder="Nama petugas penerima"
                           required>

                </div>

            </div>

        </section>


        {{-- =========================================
     BAGIAN 5 - RINCIAN DOKUMEN
========================================= --}}

<section class="tt-form-section">

    <h2>5. Rincian Dokumen</h2>

    <div class="tt-form-grid">

        <div class="tt-field tt-full-width">

            <div class="tt-master-dokumen-header">

        <label for="ttNamaDokumen">
            Nama Dokumen
            <span class="tt-required">*</span>
        </label>

        <button type="button"
                id="ttTambahMasterDokumen"
                class="tt-btn-secondary"
                data-url="{{ route('order.master-dokumen.quick-store') }}"
                disabled>

            + Dokumen Baru

        </button>

    </div>

    <input type="search"
           id="ttCariMasterDokumen"
           placeholder="Cari nama dokumen atau singkatan..."
           autocomplete="off"
           aria-label="Cari Master Dokumen">

    <select id="ttNamaDokumen"
            data-url="{{ route('order.master-dokumen.referensi') }}"
            disabled>

        <option value="">
            -- Memuat Master Dokumen --
        </option>

    </select>

    <small id="ttStatusMasterDokumen"
           role="status"
           aria-live="polite">

        Pilih dokumen dari Master Dokumen.

    </small>

</div>


                <div class="tt-field">

                    <label for="ttNomorDokumen">
                        Nomor Dokumen
                    </label>

                    <input type="text"
                           id="ttNomorDokumen"
                           maxlength="255"
                           placeholder="Nomor sertipikat / dokumen">

                </div>


                <div class="tt-field">

                    <label for="ttAtasNama">
                        Atas Nama
                    </label>

                    <input type="text"
                           id="ttAtasNama"
                           maxlength="255"
                           placeholder="Nama pemilik dokumen">

                </div>


                <div class="tt-field">

                    <label for="ttJenisDokumen">
                        Jenis Dokumen
                        <span class="tt-required">*</span>
                    </label>

                    <select id="ttJenisDokumen">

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


                <div class="tt-field">

                    <label for="ttJumlahDokumen">
                        Jumlah
                        <span class="tt-required">*</span>
                    </label>

                    <input type="number"
                           id="ttJumlahDokumen"
                           value="1"
                           min="1"
                           max="999999"
                           step="1">

                </div>


                <div class="tt-field">

                    <label for="ttSatuanDokumen">
                        Satuan
                        <span class="tt-required">*</span>
                    </label>

                    <select id="ttSatuanDokumen">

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


                <div class="tt-field tt-full-width">

                    <label for="ttKeteranganDokumen">
                        Keterangan Dokumen
                    </label>

                    <textarea id="ttKeteranganDokumen"
                              rows="2"
                              maxlength="5000"
                              placeholder="Keterangan tambahan dokumen"></textarea>

                </div>

            </div>


            {{-- TOMBOL TAMBAH / EDIT DOKUMEN --}}

            <div class="tt-document-actions">

                <button type="button"
                        id="ttBatalEditDokumen"
                        class="tt-btn-secondary tt-hidden">

                    Batal Edit

                </button>

                <button type="button"
                        id="ttTambahDokumen"
                        class="tt-btn-primary">

                    + Tambah ke Tabel

                </button>

            </div>


            {{-- TABEL RINCIAN DOKUMEN --}}

            <div class="tt-table-wrapper">

                <table class="tt-document-table">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Atas Nama</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody id="ttTabelDokumen">

    @forelse ($daftarDokumen as $index => $dokumen)

        <tr>

            <td>
                {{ $index + 1 }}
            </td>

            <td>
                {{ $dokumen['nama_dokumen'] }}
            </td>

            <td>
                {{ $dokumen['nomor_dokumen'] ?: '-' }}
            </td>

            <td>
                {{ $dokumen['atas_nama'] ?: '-' }}
            </td>

            <td>
                {{ $daftarJenisDokumen[$dokumen['jenis_dokumen']] ?? $dokumen['jenis_dokumen'] }}
            </td>

            <td>
                {{ $dokumen['jumlah'] }}
            </td>

            <td>
                {{ $daftarSatuanDokumen[$dokumen['satuan']] ?? $dokumen['satuan'] }}
            </td>

            <td>
                {{ $dokumen['keterangan'] ?: '-' }}
            </td>

            <td>

                <div class="tt-document-row-actions">

                    <button type="button"
                            class="tt-btn-edit"
                            disabled>
                        Edit
                    </button>

                    <button type="button"
                            class="tt-btn-delete"
                            disabled>
                        Hapus
                    </button>

                </div>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="9">
                Belum ada dokumen.
            </td>

        </tr>

    @endforelse

</tbody>

                </table>

            </div>


            <div class="tt-document-summary">

                Total Item Dokumen:

                <strong id="ttTotalDokumen">
    {{ count($daftarDokumen) }}
</strong>

            </div>


            {{-- DATA RINCIAN UNTUK BACKEND --}}

            <input type="hidden"
       id="ttDataDokumen"
       name="dokumen"
       value="{{ json_encode($daftarDokumen, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) }}">

        </section>


        {{-- =========================================
             BAGIAN 6 - KETERANGAN TANDA TERIMA
        ========================================= --}}

        <section class="tt-form-section">

            <h2>6. Keterangan Tanda Terima</h2>

            <div class="tt-field">

                <label for="ttKeterangan">
                    Keterangan
                </label>

                <textarea id="ttKeterangan"
          name="keterangan"
          rows="4"
          maxlength="10000"
          placeholder="Masukkan catatan penerimaan dokumen apabila diperlukan...">{{ $tandaTerima->keterangan }}</textarea>

            </div>

        </section>
<!-- =========================================
     7. ALASAN PERUBAHAN
========================================= -->

<section class="tt-form-section">

    <h2>7. Alasan Perubahan</h2>

    <div class="tt-form-grid">

        <div class="tt-field tt-full-width">

            <label for="ttAlasanPerubahan">

                Alasan Perubahan
                <span class="tt-required">*</span>

            </label>

            <textarea
                id="ttAlasanPerubahan"
                name="alasan"
                rows="4"
                maxlength="5000"
                placeholder="Tuliskan alasan perubahan data Tanda Terima..."
                required></textarea>

            <small>
                Alasan perubahan wajib diisi dan akan
                disimpan dalam riwayat aktivitas Tanda Terima.
            </small>

        </div>

    </div>

</section>

        {{-- =========================================
     BAGIAN 8 - PENYIMPANAN
========================================= --}}

        <section class="tt-form-section">

            <div id="ttValidasiForm"
                 class="tt-validation"
                 role="status"
                 aria-live="polite">

                Menyiapkan data perubahan Tanda Terima...

            </div>

            <div class="tt-form-footer">

                <a href="{{ route('order.tanda-terima.show', $tandaTerima->id) }}"
                   class="tt-btn-secondary">

                    Kembali

                </a>

                <button type="submit"
                        id="ttSimpan"
                        class="tt-btn-primary"
                        disabled>

                    Simpan Perubahan

                </button>

            </div>

        </section>

    </form>

</div>

@endsection
