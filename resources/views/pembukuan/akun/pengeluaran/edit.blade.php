@extends('layouts.app')

@section('page-title', 'Edit Akun Pengeluaran')

@section('content')

<div class="pembukuan-pengeluaran-form-page pengeluaran-edit-page">
    @if ($errors->any())

    <div id="pengeluaranFormNotifikasiError" hidden>

        {{ implode(' | ', $errors->all()) }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-pengeluaran-header">

        <div class="pembukuan-pengeluaran-header-info">

            <h1>Edit Akun Pengeluaran</h1>

            <p>
                {{ $akun->kode_akun }} -
                {{ $akun->nama_akun }}
            </p>

        </div>

        <a href="{{ route('pembukuan.akun.pengeluaran') }}"
           class="pembukuan-pengeluaran-btn-kembali">

            ← Kembali ke Akun Pengeluaran

        </a>

    </div>


    {{-- =========================================
         FORM EDIT AKUN PENGELUARAN
    ========================================= --}}

    

    <form id="formEditAkunPengeluaran"
          method="POST"
          action="{{ route('pembukuan.akun.pengeluaran.update', $akun->id) }}">

        @csrf
        @method('PUT')

        <input type="hidden"
               name="versi_data"
               value="{{ old('versi_data', $versiData) }}">
               <div class="pengeluaran-edit-layout">

        <div class="pengeluaran-form-panel">

            <h2>Identitas Akun Pengeluaran</h2>


            {{-- PESAN KESALAHAN --}}

            @if ($errors->any())

                <div class="pengeluaran-form-peringatan">

                    @foreach ($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif


            <div class="pengeluaran-form-grid">

                {{-- KODE AKUN --}}

                <div class="pengeluaran-form-field">

                    <label for="pengeluaranEditKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="pengeluaranEditKode"
                           name="kode_akun"
                           value="{{ old('kode_akun', $akun->kode_akun) }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="5[0-9]+"
                           required>

                </div>


                {{-- NAMA AKUN --}}

                <div class="pengeluaran-form-field">

                    <label for="pengeluaranEditNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="pengeluaranEditNama"
                           name="nama_akun"
                           value="{{ old('nama_akun', $akun->nama_akun) }}"
                           maxlength="255"
                           required>

                </div>


                {{-- AKUN INDUK --}}

                <div class="pengeluaran-form-field pengeluaran-form-full">

                    <label for="pengeluaranEditInduk">
                        Akun Induk *
                    </label>

                    <select id="pengeluaranEditInduk"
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

                <div class="pengeluaran-form-field">

                    <label>Saldo Normal *</label>

                    <div class="pengeluaran-form-radio">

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

                <div class="pengeluaran-form-field">

                    <label>Jenis Akun *</label>

                    <div class="pengeluaran-form-radio">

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

                        <span class="pengeluaran-form-keterangan">

                            Akun memiliki subakun sehingga
                            tidak dapat diubah menjadi posting.

                        </span>

                    @endif

                </div>


                {{-- KETERANGAN --}}

                <div class="pengeluaran-form-field pengeluaran-form-full">

                    <label for="pengeluaranEditKeterangan">
                        Keterangan
                    </label>

                    <textarea id="pengeluaranEditKeterangan"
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

        <div class="pengeluaran-edit-kanan">

            {{-- ALASAN PERUBAHAN --}}

            <div class="pengeluaran-form-panel">

                <h2>Alasan Perubahan *</h2>

                <div class="pengeluaran-form-field">

                    <textarea id="pengeluaranEditAlasan"
                              name="alasan"
                              rows="3"
                              maxlength="5000"
                              aria-label="Alasan Perubahan"
                              placeholder="Masukkan alasan perubahan data akun"
                              required>{{ old('alasan') }}</textarea>

                </div>

                <div class="pengeluaran-form-catatan">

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


    <div class="pengeluaran-form-panel pengeluaran-riwayat-panel">

        <h2>Riwayat Aktivitas</h2>

        @forelse ($riwayat as $item)

            <div class="pengeluaran-riwayat-item">

                <div class="pengeluaran-riwayat-header">

                    <strong>

                        {{ $labelAktivitas[$item->jenis_aktivitas]
                            ?? ucfirst($item->jenis_aktivitas) }}

                    </strong>

                    <span>

                        {{ $item->created_at?->format('d-m-Y H:i:s') }}

                    </span>

                </div>

                <div class="pengeluaran-riwayat-pengguna">

                    Oleh: {{ $item->nama_pengguna }}

                </div>

                @if ($item->alasan)

                    <div class="pengeluaran-riwayat-alasan">

                        {{ $item->alasan }}

                    </div>

                @endif


                @if ($item->data_sebelum && $item->data_sesudah)

                    <details class="pengeluaran-riwayat-detail">

                        <summary>

                            Lihat Rincian Perubahan

                        </summary>

                        <div class="pengeluaran-riwayat-table-wrapper">

                            <table class="pengeluaran-riwayat-table">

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

            <div class="pengeluaran-riwayat-kosong">

                Belum terdapat riwayat aktivitas yang tercatat.

            </div>

                
                @endforelse

            </div>


            {{-- TOMBOL FORMULIR --}}

            <div class="pengeluaran-form-footer">

                <a href="{{ route('pembukuan.akun.pengeluaran') }}"
                   class="pembukuan-pengeluaran-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="pengeluaranEditSimpan"
                        class="pembukuan-pengeluaran-btn-tambah"
                        @disabled($errors->has('versi_data'))>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</form>

</div>

@endsection
