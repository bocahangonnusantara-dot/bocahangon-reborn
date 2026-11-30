@extends('layouts.app')

@section('page-title', 'Edit Akun Hutang')

@section('content')

<div class="pembukuan-hutang-form-page hutang-edit-page">
    @if ($errors->any())

    <div id="hutangFormNotifikasiError" hidden>

        {{ implode(' | ', $errors->all()) }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-hutang-header">

        <div class="pembukuan-hutang-header-info">

            <h1>Edit Akun Hutang</h1>

            <p>
                {{ $akun->kode_akun }} -
                {{ $akun->nama_akun }}
            </p>

        </div>

        <a href="{{ route('pembukuan.akun.hutang') }}"
           class="pembukuan-hutang-btn-kembali">

            ← Kembali ke Akun Hutang

        </a>

    </div>


    {{-- =========================================
         FORM EDIT AKUN HUTANG
    ========================================= --}}

    

    <form id="formEditAkunHutang"
          method="POST"
          action="{{ route('pembukuan.akun.hutang.update', $akun->id) }}">

        @csrf
        @method('PUT')

        <input type="hidden"
               name="versi_data"
               value="{{ old('versi_data', $versiData) }}">
               <div class="hutang-edit-layout">

        <div class="hutang-form-panel">

            <h2>Identitas Akun Hutang</h2>


            {{-- PESAN KESALAHAN --}}

            @if ($errors->any())

                <div class="hutang-form-peringatan">

                    @foreach ($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif


            <div class="hutang-form-grid">

                {{-- KODE AKUN --}}

                <div class="hutang-form-field">

                    <label for="hutangEditKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="hutangEditKode"
                           name="kode_akun"
                           value="{{ old('kode_akun', $akun->kode_akun) }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="2[0-9]+"
                           required>

                </div>


                {{-- NAMA AKUN --}}

                <div class="hutang-form-field">

                    <label for="hutangEditNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="hutangEditNama"
                           name="nama_akun"
                           value="{{ old('nama_akun', $akun->nama_akun) }}"
                           maxlength="255"
                           required>

                </div>


                {{-- AKUN INDUK --}}

                <div class="hutang-form-field hutang-form-full">

                    <label for="hutangEditInduk">
                        Akun Induk *
                    </label>

                    <select id="hutangEditInduk"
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

                </div>


                {{-- SALDO NORMAL --}}

                <div class="hutang-form-field">

                    <label>Saldo Normal *</label>

                    <div class="hutang-form-radio">

                        <label>

                            <input type="radio"
                                   name="saldo_normal"
                                   value="debit"
                                   @checked(
                                       old(
                                           'saldo_normal',
                                           $akun->saldo_normal
                                       ) === 'debit'
                                   )
                                   required>

                            Debit

                        </label>

                        <label>

                            <input type="radio"
                                   name="saldo_normal"
                                   value="kredit"
                                   @checked(
                                       old(
                                           'saldo_normal',
                                           $akun->saldo_normal
                                       ) === 'kredit'
                                   )
                                   required>

                            Kredit

                        </label>

                    </div>

                </div>


                {{-- JENIS AKUN --}}

                <div class="hutang-form-field">

                    <label>Jenis Akun *</label>

                    <div class="hutang-form-radio">

                        <label>

                            <input type="radio"
                                   name="is_posting"
                                   value="1"
                                   @checked(
                                       !$memilikiSubakun &&
                                       (string) old(
                                           'is_posting',
                                           (int) $akun->is_posting
                                       ) === '1'
                                   )
                                   @disabled($memilikiSubakun)
                                   required>

                            Posting

                        </label>

                        <label>

                            <input type="radio"
                                   name="is_posting"
                                   value="0"
                                   @checked(
                                       $memilikiSubakun ||
                                       (string) old(
                                           'is_posting',
                                           (int) $akun->is_posting
                                       ) === '0'
                                   )
                                   required>

                            Nonposting

                        </label>

                    </div>

                    @if ($memilikiSubakun)

                        <span class="hutang-form-keterangan">

                            Akun memiliki subakun sehingga
                            tidak dapat diubah menjadi posting.

                        </span>

                    @endif

                </div>


                {{-- KETERANGAN --}}

                <div class="hutang-form-field hutang-form-full">

                    <label for="hutangEditKeterangan">
                        Keterangan
                    </label>

                    <textarea id="hutangEditKeterangan"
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

        <div class="hutang-edit-kanan">

            {{-- ALASAN PERUBAHAN --}}

            <div class="hutang-form-panel">

                <h2>Alasan Perubahan *</h2>

                <div class="hutang-form-field">

                    <textarea id="hutangEditAlasan"
                              name="alasan"
                              rows="3"
                              maxlength="5000"
                              aria-label="Alasan Perubahan"
                              placeholder="Masukkan alasan perubahan data akun"
                              required>{{ old('alasan') }}</textarea>

                </div>

                <div class="hutang-form-catatan">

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


    <div class="hutang-form-panel hutang-riwayat-panel">

        <h2>Riwayat Aktivitas</h2>

        @forelse ($riwayat as $item)

            <div class="hutang-riwayat-item">

                <div class="hutang-riwayat-header">

                    <strong>

                        {{ $labelAktivitas[$item->jenis_aktivitas]
                            ?? ucfirst($item->jenis_aktivitas) }}

                    </strong>

                    <span>

                        {{ $item->created_at?->format('d-m-Y H:i:s') }}

                    </span>

                </div>

                <div class="hutang-riwayat-pengguna">

                    Oleh: {{ $item->nama_pengguna }}

                </div>

                @if ($item->alasan)

                    <div class="hutang-riwayat-alasan">

                        {{ $item->alasan }}

                    </div>

                @endif


                @if ($item->data_sebelum && $item->data_sesudah)

                    <details class="hutang-riwayat-detail">

                        <summary>

                            Lihat Rincian Perubahan

                        </summary>

                        <div class="hutang-riwayat-table-wrapper">

                            <table class="hutang-riwayat-table">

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

            <div class="hutang-riwayat-kosong">

                Belum terdapat riwayat aktivitas yang tercatat.

            </div>

                
                @endforelse

            </div>


            {{-- TOMBOL FORMULIR --}}

            <div class="hutang-form-footer">

                <a href="{{ route('pembukuan.akun.hutang') }}"
                   class="pembukuan-hutang-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="hutangEditSimpan"
                        class="pembukuan-hutang-btn-tambah"
                        @disabled($errors->has('versi_data'))>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</form>

</div>

@endsection
