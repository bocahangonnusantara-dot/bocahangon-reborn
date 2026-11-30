@extends('layouts.app')

@section('page-title', 'Edit Akun Modal')

@section('content')

<div class="pembukuan-modal-form-page modal-edit-page">
    @if ($errors->any())

    <div id="modalFormNotifikasiError" hidden>

        {{ implode(' | ', $errors->all()) }}

    </div>

@endif

    {{-- =========================================
         HEADER
    ========================================= --}}

    <div class="pembukuan-modal-header">

        <div class="pembukuan-modal-header-info">

            <h1>Edit Akun Modal</h1>

            <p>
                {{ $akun->kode_akun }} -
                {{ $akun->nama_akun }}
            </p>

        </div>

        <a href="{{ route('pembukuan.akun.modal') }}"
           class="pembukuan-modal-btn-kembali">

            ← Kembali ke Akun Modal

        </a>

    </div>


    {{-- =========================================
         FORM EDIT AKUN MODAL
    ========================================= --}}

    

    <form id="formEditAkunModal"
          method="POST"
          action="{{ route('pembukuan.akun.modal.update', $akun->id) }}">

        @csrf
        @method('PUT')

        <input type="hidden"
               name="versi_data"
               value="{{ old('versi_data', $versiData) }}">
               <div class="modal-edit-layout">

        <div class="modal-form-panel">

            <h2>Identitas Akun Modal</h2>


            {{-- PESAN KESALAHAN --}}

            @if ($errors->any())

                <div class="modal-form-peringatan">

                    @foreach ($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif


            <div class="modal-form-grid">

                {{-- KODE AKUN --}}

                <div class="modal-form-field">

                    <label for="modalEditKode">
                        Kode Akun *
                    </label>

                    <input type="text"
                           id="modalEditKode"
                           name="kode_akun"
                           value="{{ old('kode_akun', $akun->kode_akun) }}"
                           maxlength="30"
                           inputmode="numeric"
                           pattern="3[0-9]+"
                           required>

                </div>


                {{-- NAMA AKUN --}}

                <div class="modal-form-field">

                    <label for="modalEditNama">
                        Nama Akun *
                    </label>

                    <input type="text"
                           id="modalEditNama"
                           name="nama_akun"
                           value="{{ old('nama_akun', $akun->nama_akun) }}"
                           maxlength="255"
                           required>

                </div>


                {{-- AKUN INDUK --}}

                <div class="modal-form-field modal-form-full">

                    <label for="modalEditInduk">
                        Akun Induk *
                    </label>

                    <select id="modalEditInduk"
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

                <div class="modal-form-field">

                    <label>Saldo Normal *</label>

                    <div class="modal-form-radio">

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

                <div class="modal-form-field">

                    <label>Jenis Akun *</label>

                    <div class="modal-form-radio">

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

                        <span class="modal-form-keterangan">

                            Akun memiliki subakun sehingga
                            tidak dapat diubah menjadi posting.

                        </span>

                    @endif

                </div>


                {{-- KETERANGAN --}}

                <div class="modal-form-field modal-form-full">

                    <label for="modalEditKeterangan">
                        Keterangan
                    </label>

                    <textarea id="modalEditKeterangan"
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

        <div class="modal-edit-kanan">

            {{-- ALASAN PERUBAHAN --}}

            <div class="modal-form-panel">

                <h2>Alasan Perubahan *</h2>

                <div class="modal-form-field">

                    <textarea id="modalEditAlasan"
                              name="alasan"
                              rows="3"
                              maxlength="5000"
                              aria-label="Alasan Perubahan"
                              placeholder="Masukkan alasan perubahan data akun"
                              required>{{ old('alasan') }}</textarea>

                </div>

                <div class="modal-form-catatan">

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


    <div class="modal-form-panel modal-riwayat-panel">

        <h2>Riwayat Aktivitas</h2>

        @forelse ($riwayat as $item)

            <div class="modal-riwayat-item">

                <div class="modal-riwayat-header">

                    <strong>

                        {{ $labelAktivitas[$item->jenis_aktivitas]
                            ?? ucfirst($item->jenis_aktivitas) }}

                    </strong>

                    <span>

                        {{ $item->created_at?->format('d-m-Y H:i:s') }}

                    </span>

                </div>

                <div class="modal-riwayat-pengguna">

                    Oleh: {{ $item->nama_pengguna }}

                </div>

                @if ($item->alasan)

                    <div class="modal-riwayat-alasan">

                        {{ $item->alasan }}

                    </div>

                @endif


                @if ($item->data_sebelum && $item->data_sesudah)

                    <details class="modal-riwayat-detail">

                        <summary>

                            Lihat Rincian Perubahan

                        </summary>

                        <div class="modal-riwayat-table-wrapper">

                            <table class="modal-riwayat-table">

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

            <div class="modal-riwayat-kosong">

                Belum terdapat riwayat aktivitas yang tercatat.

            </div>

                
                @endforelse

            </div>


            {{-- TOMBOL FORMULIR --}}

            <div class="modal-form-footer">

                <a href="{{ route('pembukuan.akun.modal') }}"
                   class="pembukuan-modal-btn-kembali">

                    Batal

                </a>

                <button type="submit"
                        id="modalEditSimpan"
                        class="pembukuan-modal-btn-tambah"
                        @disabled($errors->has('versi_data'))>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</form>

</div>

@endsection
