@extends('layouts.app')

@section('page-title', 'Edit Aset')

@section('content')

<div class="pembukuan-aset-form-page">

    <div class="pembukuan-aset-header">

        <div class="pembukuan-aset-header-info">

            <h1>Edit Aset</h1>

            <p>
                Perubahan data aset usaha dan harta pribadi
                Notaris & PPAT.
            </p>

        </div>

        <a href="{{ route('pembukuan.akun.aset') }}"
           class="pembukuan-aset-btn-kembali">

            ← Kembali ke Aset

        </a>

    </div>

    <form id="formEditAset"
      method="POST"
      action="{{ route('pembukuan.akun.aset.update', $aset->id) }}">

        @csrf
        @method('PUT')
        <input type="hidden" name="versi_data" value="{{ $versiData }}">
        <input type="hidden" id="asetEditId" value="{{ $aset->id }}">

        <div class="aset-form-panel">

            {{-- IDENTITAS ASET --}}

            <h2>Identitas Aset</h2>

            <div class="aset-form-grid">

                <div class="aset-form-field">

                    <label for="asetKode">
                        Kode Aset *
                    </label>

                    <input type="text"
                           id="asetKode"
                           name="kode_aset" value="{{ $aset->kode_aset }}"
                           maxlength="50"
                           placeholder="Masukkan kode aset"
                           required>

                </div>

                <div class="aset-form-field">

                    <label for="asetNama">
                        Nama Aset *
                    </label>

                    <input type="text"
                           id="asetNama"
                           name="nama_aset" value="{{ $aset->nama_aset }}"
                           maxlength="255"
                           placeholder="Masukkan nama aset"
                           required>

                </div>

                <div class="aset-form-field">

                    <label for="asetAkun">
                        Akun Pembukuan *
                    </label>

                    <select id="asetAkun"
                            name="akun_id"
                            required>

                        <option value="">
                            Pilih Akun Pembukuan
                        </option>

                        @foreach ($daftarAkun as $akun)

                            <option
                                value="{{ $akun->id }}" @selected($aset->akun_id == $akun->id)
                                data-kelompok="{{ $kelompokAset[$akun->kode_akun] }}">

                                {{ $akun->kode_akun }}
                                -
                                {{ $akun->nama_akun }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="aset-form-field">

                    <label for="asetKelompokTampilan">
                        Kelompok Aset
                    </label>

                    <input type="text"
                           id="asetKelompokTampilan"
                           placeholder="Otomatis berdasarkan akun"
                           readonly>

                </div>

                <div class="aset-form-field aset-form-full">

                    <label>Peruntukan Aset *</label>

                    <div class="aset-form-radio">

                        @foreach ($daftarPeruntukan as $nilai => $label)

                            <label>

                                <input type="radio"
                                       name="peruntukan"
                                       value="{{ $nilai }}" @checked($aset->peruntukan === $nilai)
                                       required>

                                {{ $label }}

                            </label>

                        @endforeach

                    </div>

                </div>

            </div>

            {{-- DATA PEROLEHAN --}}

            <h2>Data Perolehan</h2>

            <div class="aset-form-grid aset-form-grid-tiga">

                <div class="aset-form-field">

                    <label for="asetTanggalPerolehan">
                        Tanggal Perolehan
                    </label>

                    <input type="text"
       id="asetTanggalPerolehan" value="{{ $aset->tanggal_perolehan?->format('d-m-Y') }}"
       placeholder="dd-mm-yyyy"
       inputmode="numeric"
       maxlength="10"
       autocomplete="off"
       data-max="{{ $tanggalHariIni }}">

<input type="hidden"
       id="asetTanggalPerolehanISO"
       name="tanggal_perolehan" value="{{ $aset->tanggal_perolehan?->format('Y-m-d') }}">

                </div>

                <div class="aset-form-field">

                    <label for="asetTahunPerolehan">
                        Tahun Perolehan
                    </label>

                    <input type="number"
                           id="asetTahunPerolehan"
                           name="tahun_perolehan" value="{{ $aset->tahun_perolehan }}"
                           min="1"
                           max="{{ $tahunSekarang }}"
                           placeholder="Tahun">

                </div>

                <div class="aset-form-field">

                    <label for="asetNilaiPerolehan">
                        Nilai Perolehan (Rp)
                    </label>

                    <input type="text"
                           id="asetNilaiPerolehan"
                           name="nilai_perolehan" value="{{ $aset->nilai_perolehan === null ? '' : str_replace('.', ',', $aset->nilai_perolehan) }}"
                           inputmode="decimal"
                           placeholder="0"
                           maxlength="26">

                </div>

            </div>

            {{-- INFORMASI TAMBAHAN --}}

            <h2>Informasi Tambahan</h2>

            <div class="aset-form-grid">

                <div class="aset-form-field">

                    <label for="asetNomorIdentitas">
                        Nomor Identitas Aset
                    </label>

                    <input type="text"
                           id="asetNomorIdentitas"
                           name="nomor_identitas" value="{{ $aset->nomor_identitas }}"
                           maxlength="255"
                           placeholder="Nomor sertipikat, rekening, BPKB, dll.">

                </div>

                <div class="aset-form-field">

                    <label for="asetLokasi">
                        Lokasi Aset
                    </label>

                    <input type="text"
                           id="asetLokasi"
                           name="lokasi" value="{{ $aset->lokasi }}"
                           maxlength="5000"
                           placeholder="Masukkan lokasi aset">

                </div>

                <div class="aset-form-field aset-form-full">

                    <label for="asetKeterangan">
                        Keterangan
                    </label>

                    <textarea id="asetKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Keterangan tambahan aset">{{ $aset->keterangan }}</textarea>

                </div>

            </div>

            <div class="aset-form-catatan">

                Pendaftaran aset tidak otomatis menambah saldo
                kas, mencatat pengeluaran, atau menghasilkan
                jurnal pembukuan.

            </div>

            <div class="aset-form-field">
                <label for="asetAlasan">Alasan Perubahan *</label>
                <textarea id="asetAlasan" name="alasan" rows="3" maxlength="5000" required></textarea>
            </div>
            {{-- TOMBOL FORMULIR --}}

            <div class="aset-form-footer">

                <a href="{{ route('pembukuan.akun.aset') }}"
                   class="pembukuan-aset-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="asetSimpan"
                        class="pembukuan-aset-btn-tambah"
                        disabled>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </form>

</div>

@endsection