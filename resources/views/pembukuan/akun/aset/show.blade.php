
@extends('layouts.app')

@section('page-title', 'Detail Aset')

@section('content')

@php

    $formatRupiah = static function ($nilai) {

        if ($nilai === null) {
            return '—';
        }

        $bagian = explode('.', (string) $nilai, 2);

        $angka = preg_replace(
            '/\B(?=(\d{3})+(?!\d))/',
            '.',
            $bagian[0]
        );

        $desimal = str_pad(
            $bagian[1] ?? '',
            2,
            '0'
        );

        return 'Rp ' . $angka .
            ($desimal !== '00' ? ',' . $desimal : '');

    };

    $dataIdentitas = [
        'Kode Aset' => $aset->kode_aset,
        'Nama Aset' => $aset->nama_aset,
        'Akun Pembukuan' => $aset->akun
            ? $aset->akun->kode_akun . ' - ' .
              $aset->akun->nama_akun
            : '—',
        'Kelompok Aset' =>
            $daftarKelompok[$aset->kelompok_aset]
                ?? $aset->kelompok_aset,
        'Peruntukan Aset' =>
            $daftarPeruntukan[$aset->peruntukan]
                ?? $aset->peruntukan,
        'Status Kepemilikan' =>
            $daftarStatus[$aset->status]
                ?? $aset->status,
    ];

    $dataPerolehan = [
        'Sumber Perolehan' => [
            'kas_kantor' => 'Penghasilan Kantor - Kas',
            'bank_kantor' => 'Penghasilan Kantor - Bank',
            'dana_pribadi' => 'Dana Pribadi yang Sudah Tersedia',
            'hibah_warisan' => 'Hibah / Warisan',
            'aset_lama' => 'Aset Lama / Sudah Dicatat Sebelumnya',
        ][$aset->sumber_perolehan] ?? 'Belum diklasifikasikan',
        'Tanggal Perolehan' =>
            $aset->tanggal_perolehan?->format('d-m-Y'),
        'Tahun Perolehan' =>
            $aset->tahun_perolehan,
        'Nilai Perolehan' =>
            $formatRupiah($aset->nilai_perolehan),
    ];

    $dataTambahan = [
        'Nomor Identitas Aset' => $aset->nomor_identitas,
        'Lokasi Aset' => $aset->lokasi,
        'Keterangan' => $aset->keterangan,
    ];

    $dataPencatatan = [
        'Dicatat Oleh' => $aset->pengguna?->name,
        'Tanggal Pencatatan' =>
            $aset->created_at?->format('d-m-Y H:i:s'),
        'Terakhir Diperbarui' =>
            $aset->updated_at?->format('d-m-Y H:i:s'),
    ];
// INFORMASI PELEPASAN ASET

$pelepasan = $aset->pelepasan;

$dataPelepasan = [];

if ($aset->status === 'dilepas' && $pelepasan) {

    $dataPelepasan = [

        'Tanggal Pelepasan' =>
            $pelepasan->tanggal_pelepasan?->format('d-m-Y'),

        'Jenis Pelepasan' => match ($pelepasan->jenis_pelepasan) {
    'jual' => 'Penjualan',
    'hibah' => 'Hibah',
    'rusak' => 'Rusak / Tidak Layak Pakai',
    'hilang' => 'Hilang',
    'lainnya' => 'Lainnya',
    default => '—',
},

        'Nilai Penjualan' =>
            $formatRupiah($pelepasan->nilai_penjualan),

        'Nama Penerima' =>
            $pelepasan->nama_penerima,

        'Dicatat Oleh' =>
            $pelepasan->nama_pengguna,

        'Tanggal Pencatatan Pelepasan' =>
            $pelepasan->created_at?->format('d-m-Y H:i:s'),

    ];

}
    $bagianDetail = [
        'Identitas Aset' => $dataIdentitas,
        'Data Perolehan' => $dataPerolehan,
        'Informasi Tambahan' => $dataTambahan,
        'Informasi Pencatatan' => $dataPencatatan,
    ];
$ikonBagian = [
    'Identitas Aset' => '🗂️',
    'Data Perolehan' => '💳',
    'Informasi Tambahan' => '📄',
    'Informasi Pencatatan' => '🛡️',
];
    $labelAktivitas = [
        'buat' => 'Pendaftaran Aset',
        'edit' => 'Perubahan Data Aset',
        'hapus' => 'Penghapusan Aset',
        'lepas' => 'Pelepasan Aset',
    ];

@endphp

<div class="pembukuan-aset-page pembukuan-aset-detail-page">

    <div class="pembukuan-aset-panel pembukuan-aset-detail-panel">

        {{-- =========================================
             RINGKASAN ASET
        ========================================= --}}

        <div class="pembukuan-aset-detail-ringkasan">

            <div class="pembukuan-aset-detail-ringkasan-info">

                <span class="pembukuan-aset-detail-kode">
                    {{ $aset->kode_aset }}
                </span>

                <h2>{{ $aset->nama_aset }}</h2>

                <span class="pembukuan-aset-peruntukan
                    {{ $aset->peruntukan === 'usaha'
                        ? 'pembukuan-aset-usaha'
                        : 'pembukuan-aset-pribadi' }}">

                    {{ $daftarPeruntukan[$aset->peruntukan]
                        ?? $aset->peruntukan }}

                </span>

                <span class="pembukuan-aset-detail-status
                    {{ $aset->status === 'aktif'
                        ? 'status-aktif'
                        : 'status-dilepas' }}">

                    {{ $daftarStatus[$aset->status]
                        ?? $aset->status }}

                </span>

            </div>

           <div class="pembukuan-aset-detail-nilai">

    <span>Nilai Perolehan</span>

    <strong>
        {{ $formatRupiah($aset->nilai_perolehan) }}
    </strong>

    <a href="{{ route('pembukuan.akun.aset') }}"
       class="pembukuan-aset-btn-kembali">

        ← Kembali ke Aset

    </a>

</div>

        </div>


        {{-- =========================================
             RINCIAN DATA ASET
        ========================================= --}}

        @foreach ($bagianDetail as $judul => $data)

            <section class="pembukuan-aset-detail-section">

                <h2>
    <span class="pembukuan-aset-section-icon"
          aria-hidden="true">
        {{ $ikonBagian[$judul] ?? '📄' }}
    </span>

    {{ $judul }}
</h2>

                <div class="pembukuan-aset-detail-grid">

                    @foreach ($data as $label => $nilai)

                        <div class="pembukuan-aset-detail-field">

                            <span>{{ $label }}</span>

                            <div>{{ $nilai ?? '—' }}</div>

                        </div>

                    @endforeach

                </div>

            </section>

        @endforeach

{{-- =========================================
     INFORMASI PELEPASAN ASET
========================================= --}}

@if ($aset->status === 'dilepas')

    <section class="pembukuan-aset-detail-section
                    pembukuan-aset-detail-section-pelepasan">

        <h2>

            <span class="pembukuan-aset-section-icon"
                  aria-hidden="true">
                📦
            </span>

            Informasi Pelepasan Aset

        </h2>

        @if ($pelepasan)
            @if ($pelepasan->transaksi_id)
                <div class="pembukuan-aset-pelepasan-catatan">
                    Jurnal: {{ \App\Models\PembukuanTransaksi::find($pelepasan->transaksi_id)?->nomor_transaksi ?? '—' }} ·
                    Akumulasi penyusutan: {{ $formatRupiah($pelepasan->akumulasi_penyusutan) }} ·
                    Nilai buku: {{ $formatRupiah($pelepasan->nilai_buku) }} ·
                    Laba/Rugi pelepasan: Rp {{ number_format((float)$pelepasan->laba_rugi, 2, ',', '.') }}
                </div>
            @endif


            <div class="pembukuan-aset-detail-grid">

                @foreach ($dataPelepasan as $label => $nilai)

                    <div class="pembukuan-aset-detail-field">

                        <span>{{ $label }}</span>

                        <div>{{ $nilai ?? '—' }}</div>

                    </div>

                @endforeach

                <div class="pembukuan-aset-detail-field
                            pembukuan-aset-pelepasan-alasan">

                    <span>Alasan / Keterangan Pelepasan</span>

                    <div>{{ $pelepasan->alasan ?? '—' }}</div>

                </div>

            </div>

            <div class="pembukuan-aset-pelepasan-catatan">

                Aset ini telah dilepas dan tidak lagi
                diperhitungkan dalam total aset aktif.
                Data perolehan dan riwayat kepemilikan
                tetap tersimpan.

            </div>

        @else

            <div class="pembukuan-aset-pelepasan-catatan">

                Data informasi pelepasan belum tersedia.

            </div>

        @endif

    </section>

@endif
        {{-- =========================================
             CATATAN NILAI ASET
        ========================================= --}}

        <div class="pembukuan-aset-detail-catatan">

            Nilai perolehan merupakan nilai yang tercatat
            pada pendaftaran aset, bukan saldo kas,
            saldo rekening bank, atau nilai pasar terkini.

        </div>


        {{-- =========================================
             RIWAYAT AKTIVITAS ASET
        ========================================= --}}

        <section class="pembukuan-aset-detail-section
                        pembukuan-aset-detail-section-riwayat">

            <h2>
    <span class="pembukuan-aset-section-icon"
          aria-hidden="true">
        🕒
    </span>

    Riwayat Aktivitas Aset
</h2>

            <div class="pembukuan-aset-detail-riwayat">

                @forelse ($aset->riwayat as $riwayat)

                    <div class="pembukuan-aset-riwayat-item">

                        <div class="pembukuan-aset-riwayat-icon">
                            📋
                        </div>

                        <div class="pembukuan-aset-riwayat-info">

                            <h3>
                                {{ $labelAktivitas[
                                    $riwayat->jenis_aktivitas
                                ] ?? ucfirst(
                                    $riwayat->jenis_aktivitas
                                ) }}
                            </h3>

                            <p>
                                {{ $riwayat->nama_pengguna }}
                                ·
                                {{ $riwayat->created_at?->format(
                                    'd-m-Y H:i:s'
                                ) }}
                            </p>

                            @if ($riwayat->alasan)

                                <div class="pembukuan-aset-riwayat-alasan">

                                    <strong>Alasan:</strong>

                                    {{ $riwayat->alasan }}

                                </div>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="pembukuan-aset-empty">

                        <h3>Belum ada riwayat aktivitas</h3>

                    </div>

                @endforelse

            </div>

        </section>

    </div>

@include('pembukuan.akun.aset.penyusutan')

</div>

@endsection
   
