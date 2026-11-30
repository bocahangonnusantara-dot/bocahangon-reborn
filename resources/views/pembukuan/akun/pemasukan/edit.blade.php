@extends('layouts.app')

@section('page-title', 'Edit Akun Pemasukan')

@section('content')

<div class="pembukuan-pemasukan-form-page pemasukan-edit-page">
    @if ($errors->any())

    <div id="pemasukanFormNotifikasiError" hidden>

        {{ implode(' | ', $errors->all()) }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-pemasukan-header">

        <div class="pembukuan-pemasukan-header-info">

            <h1>Edit Akun Pemasukan</h1>

            <p>
                {{ $akun->kode_akun }} -
                {{ $akun->nama_akun }}
            </p>

        </div>

        <a href="{{ route('pembukuan.akun.pemasukan') }}"
           class="pembukuan-pemasukan-btn-kembali">

            ← Kembali ke Akun Pemasukan

        </a>

    </div>


    {{-- =========================================
         FORM EDIT AKUN PEMASUKAN
    ========================================= --}}

    

    <form id="formEditAkunPemasukan"
          method="POST"
          action="{{ route('pembukuan.akun.pemasukan.update', $akun->id) }}">

        @csrf
        @method('PUT')

        <input type="hidden"
               name="versi_data"
               value="{{ old('versi_data', $versiData) }}">
               <div class="pemasukan-edit-layout">

        <div class="pemasukan-form-panel">

            <h2>Identitas Akun Pemasukan</h2>
            @if ($akunUtama)

    <div class="pemasukan-form-catatan">

        Akun ini merupakan akun pendapatan utama
        yang digunakan sebagai acuan integrasi
        layanan dan pembukuan.

        Kode akun, akun induk, saldo normal,
        dan jenis akun tidak dapat diubah.

    </div>

@endif


            {{-- PESAN KESALAHAN --}}

            @if ($errors->any())

                <div class="pemasukan-form-peringatan">

                    @foreach ($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif


            <div class="pemasukan-form-grid">

                {{-- KODE AKUN --}}

                <div class="pemasukan-form-field">

                    <label for="pemasukanEditKode">
                        Kode Akun *
                    </label>

                    <input type="text"
       id="pemasukanEditKode"
       name="kode_akun"
       value="{{ $akunUtama ? $akun->kode_akun : old('kode_akun', $akun->kode_akun) }}"
       maxlength="30"
       inputmode="numeric"
       pattern="4[0-9]+"
       @readonly($akunUtama)
       required>

                </div>


                {{-- NAMA AKUN --}}

                <div class="pemasukan-form-field">

                    <label for="pemasukanEditNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="pemasukanEditNama"
                           name="nama_akun"
                           value="{{ old('nama_akun', $akun->nama_akun) }}"
                           maxlength="255"
                           required>

                </div>


                {{-- AKUN INDUK --}}

<div class="pemasukan-form-field pemasukan-form-full">

    <label for="pemasukanEditInduk">
        Akun Induk *
    </label>

    @if ($akunUtama)

        <input type="hidden"
               name="parent_id"
               value="{{ $akun->parent_id }}">

        <input type="text"
               id="pemasukanEditInduk"
               value="{{ $akun->induk->kode_akun }} - {{ $akun->induk->nama_akun }}"
               readonly>

    @else

        <select id="pemasukanEditInduk"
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
                            $akun->parent_id
                        ) === (string) $induk->id
                    )>

                    {{ $induk->kode_akun }}
                    -
                    {{ $induk->nama_akun }}

                </option>

            @endforeach

        </select>

    @endif

</div>


                {{-- SALDO NORMAL --}}

<div class="pemasukan-form-field">

    <label>Saldo Normal *</label>

    @if ($akunUtama)

        <input type="hidden"
               name="saldo_normal"
               value="kredit">

    @endif

    <div class="pemasukan-form-radio">

        <label>

            <input type="radio"
                   name="saldo_normal"
                   value="debit"
                   @checked(
                       !$akunUtama &&
                       old(
                           'saldo_normal',
                           $akun->saldo_normal
                       ) === 'debit'
                   )
                   @disabled($akunUtama)
                   required>

            Debit

        </label>

        <label>

            <input type="radio"
                   name="saldo_normal"
                   value="kredit"
                   @checked(
                       $akunUtama ||
                       old(
                           'saldo_normal',
                           $akun->saldo_normal
                       ) === 'kredit'
                   )
                   @disabled($akunUtama)
                   required>

            Kredit

        </label>

    </div>

</div>


               {{-- JENIS AKUN --}}

<div class="pemasukan-form-field">

    <label>Jenis Akun *</label>

    @if ($akunUtama)

        <input type="hidden"
               name="is_posting"
               value="1">

    @endif

    <div class="pemasukan-form-radio">

        <label>

            <input type="radio"
                   name="is_posting"
                   value="1"
                   @checked(
                       $akunUtama ||
                       (
                           !$memilikiSubakun &&
                           (string) old(
                               'is_posting',
                               (int) $akun->is_posting
                           ) === '1'
                       )
                   )
                   @disabled($akunUtama || $memilikiSubakun)
                   required>

            Posting

        </label>

        <label>

            <input type="radio"
                   name="is_posting"
                   value="0"
                   @checked(
                       !$akunUtama &&
                       (
                           $memilikiSubakun ||
                           (string) old(
                               'is_posting',
                               (int) $akun->is_posting
                           ) === '0'
                       )
                   )
                   @disabled($akunUtama)
                   required>

            Nonposting

        </label>

    </div>

    @if ($akunUtama)

        <span class="pemasukan-form-keterangan">

            Jenis akun pendapatan utama
            ditetapkan sebagai akun posting.

        </span>

    @elseif ($memilikiSubakun)

        <span class="pemasukan-form-keterangan">

            Akun memiliki subakun sehingga
            tidak dapat diubah menjadi posting.

        </span>

    @endif

</div>


                {{-- KETERANGAN --}}

                <div class="pemasukan-form-field pemasukan-form-full">

                    <label for="pemasukanEditKeterangan">
                        Keterangan
                    </label>

                    <textarea id="pemasukanEditKeterangan"
                              name="keterangan"
                              rows="3"
                              maxlength="5000"
                              placeholder="Masukkan keterangan akun">{{ old('keterangan', $akun->keterangan) }}</textarea>

                </div>


               
            </div>

        </div>


        {{-- =========================================
             KOLOM KANAN
        ========================================= --}}

        <div class="pemasukan-edit-kanan">

            {{-- ALASAN PERUBAHAN --}}

            <div class="pemasukan-form-panel">

                <h2>Alasan Perubahan *</h2>

                <div class="pemasukan-form-field">

                    <textarea id="pemasukanEditAlasan"
                              name="alasan"
                              rows="3"
                              maxlength="5000"
                              aria-label="Alasan Perubahan"
                              placeholder="Masukkan alasan perubahan data akun"
                              required>{{ old('alasan') }}</textarea>

                </div>

                <div class="pemasukan-form-catatan">

                    Setiap perubahan data akun akan dicatat
                    dalam riwayat aktivitas beserta alasan,
                    pengguna, dan waktu perubahan.

                </div>

            </div>


    {{-- =========================================
         RIWAYAT AKTIVITAS
    ========================================= --}}

    @php

        $labelAktivitas = [

            'buat' => 'Pembuatan Akun',

            'edit' => 'Perubahan Data Akun',

            'aktifkan' => 'Pengaktifan Akun',

            'nonaktifkan' => 'Penonaktifan Akun',

        ];

        $labelKolom = [

            'kode_akun' => 'Kode Akun',

            'nama_akun' => 'Nama Akun',

            'parent_id' => 'ID Akun Induk',

            'saldo_normal' => 'Saldo Normal',

            'is_posting' => 'Jenis Akun',

            'keterangan' => 'Keterangan',

            'is_active' => 'Status',

        ];

        $formatNilai = function ($kolom, $nilai) {

            if ($nilai === null || $nilai === '') {
                return '—';
            }

            return match ($kolom) {

                'is_posting' => (bool) $nilai
                    ? 'Posting'
                    : 'Nonposting',

                'is_active' => (bool) $nilai
                    ? 'Aktif'
                    : 'Nonaktif',

                'saldo_normal' => ucfirst($nilai),

                default => (string) $nilai,

            };

        };

    @endphp


    <div class="pemasukan-form-panel pemasukan-riwayat-panel">

        <h2>Riwayat Aktivitas</h2>

        @forelse ($riwayat as $item)

            <div class="pemasukan-riwayat-item">

                <div class="pemasukan-riwayat-header">

                    <strong>

                        {{ $labelAktivitas[$item->jenis_aktivitas]
                            ?? ucfirst($item->jenis_aktivitas) }}

                    </strong>

                    <span>

                        {{ $item->created_at?->format('d-m-Y H:i:s') }}

                    </span>

                </div>

                <div class="pemasukan-riwayat-pengguna">

                    Oleh: {{ $item->nama_pengguna }}

                </div>

                @if ($item->alasan)

                    <div class="pemasukan-riwayat-alasan">

                        {{ $item->alasan }}

                    </div>

                @endif


                @if ($item->data_sebelum && $item->data_sesudah)

                    <details class="pemasukan-riwayat-detail">

                        <summary>

                            Lihat Rincian Perubahan

                        </summary>

                        <div class="pemasukan-riwayat-table-wrapper">

                            <table class="pemasukan-riwayat-table">

                                <thead>

                                    <tr>

                                        <th>Data</th>

                                        <th>Sebelum</th>

                                        <th>Sesudah</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach ($labelKolom as $kolom => $label)

                                        @php

                                            $sebelum = $formatNilai(
                                                $kolom,
                                                $item->data_sebelum[$kolom] ?? null
                                            );

                                            $sesudah = $formatNilai(
                                                $kolom,
                                                $item->data_sesudah[$kolom] ?? null
                                            );

                                        @endphp

                                        @if ($sebelum !== $sesudah)

                                            <tr>

                                                <td>{{ $label }}</td>

                                                <td>{{ $sebelum }}</td>

                                                <td>{{ $sesudah }}</td>

                                            </tr>

                                        @endif

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </details>

                @endif

            </div>

        @empty

            <div class="pemasukan-riwayat-kosong">

                Belum terdapat riwayat aktivitas yang tercatat.

            </div>

                
                @endforelse

            </div>


            {{-- TOMBOL FORMULIR --}}

            <div class="pemasukan-form-footer">

                <a href="{{ route('pembukuan.akun.pemasukan') }}"
                   class="pembukuan-pemasukan-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="pemasukanEditSimpan"
                        class="pembukuan-pemasukan-btn-tambah"
                        @disabled($errors->has('versi_data'))>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</form>

</div>

@endsection

