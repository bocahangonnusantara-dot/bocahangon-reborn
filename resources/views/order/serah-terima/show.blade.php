
@extends('layouts.app')

@section('page-title', 'Detail Serah Terima')

@section('content')

<div class="serah-terima-detail-page">

    {{-- =========================================
         HEADER HALAMAN
    ========================================= --}}

    <div class="st-detail-header">

        <div>

            <h1>Detail Serah Terima</h1>

            <p>Informasi penyerahan dokumen kepada Klien.</p>

        </div>

        <div class="st-detail-header-actions">

            <a href="{{ route('order.serah-terima') }}"
               class="st-detail-btn st-detail-btn-secondary">

                Kembali ke Daftar Serah Terima

            </a>

            <a href="{{ route('order.serah-terima.edit', $serahTerima->id) }}" class="st-detail-btn st-detail-btn-primary">Edit</a>
            {{-- PREVIEW SERAH TERIMA --}}

<a href="{{ route(
    'order.serah-terima.preview',
    $serahTerima->id
) }}"
   class="st-detail-btn st-detail-btn-primary">

    Preview

</a>


{{-- UNDUH PDF SERAH TERIMA --}}

<a href="{{ route(
    'order.serah-terima.pdf',
    $serahTerima->id
) }}"
   class="st-detail-btn st-detail-btn-primary">

    Unduh PDF

</a>


{{-- CETAK SERAH TERIMA --}}

<a href="{{ route(
    'order.serah-terima.preview',
    [
        'serahTerimaId' => $serahTerima->id,
        'cetak' => 1
    ]
) }}"
   class="st-detail-btn st-detail-btn-primary">

    Cetak

</a>

        </div>

    </div>


    {{-- =========================================
         1. INFORMASI TANDA TERIMA
    ========================================= --}}

    <section class="st-detail-section">

        <h2>1. Informasi Serah Terima</h2>

        <div class="st-detail-grid">

            <div class="st-detail-field">

                <label>Nomor Serah Terima</label>

                <div class="st-detail-number">

                    {{ $serahTerima->nomor_serah_terima }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Tanggal Serah Terima</label>

                <div class="st-detail-value">

                    {{ $serahTerima->tanggal_serah_terima->format('d-m-Y') }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Sumber Penyerahan Dokumen</label>

                <div class="st-detail-value">

                    {{ $serahTerima->order_pekerjaan_id
                        ? 'Dengan Order Pekerjaan'
                        : 'Tanpa Order Pekerjaan' }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Nomor Order</label>

                <div class="st-detail-value">

                    {{ $serahTerima->orderPekerjaan?->nomor_order ?? '—' }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         2. IDENTITAS KLIEN
    ========================================= --}}

    <section class="st-detail-section">

        <h2>2. Identitas Klien</h2>

        <div class="st-detail-grid">

            <div class="st-detail-field">

                <label>Sumber Klien</label>

                <div class="st-detail-value">

                    {{ $labelSumberKlien }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Jenis Klien</label>

                <div class="st-detail-value">

                    {{ $labelJenisKlien }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Nama Klien / Perusahaan</label>

                <div class="st-detail-value">

                    {{ $serahTerima->nama_klien }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Nomor Kontak</label>

                <div class="st-detail-value">

                    {{ $serahTerima->kontak_klien ?: '—' }}

                </div>

            </div>

            <div class="st-detail-field st-detail-full">

                <label>Alamat Klien</label>

                <div class="st-detail-value st-detail-multiline">

                    {{ $serahTerima->alamat_klien ?: '—' }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         3. INFORMASI PENYERAHAN DOKUMEN
    ========================================= --}}

    <section class="st-detail-section">

        <h2>3. Informasi Penyerahan Dokumen</h2>

        <div class="st-detail-grid">

            <div class="st-detail-field">

                <label>Diserahkan Oleh</label>

                <div class="st-detail-value">

                    {{ $serahTerima->diserahkan_oleh }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Diterima Oleh</label>

                <div class="st-detail-value">

                    {{ $serahTerima->diterima_oleh }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         4. RINCIAN DOKUMEN
    ========================================= --}}

    <section class="st-detail-section">

        <h2>4. Rincian Dokumen</h2>

        <div class="st-detail-table-wrapper">

            <table class="st-detail-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama Dokumen</th>
                        <th>Sumber / Referensi</th>

                        <th>Nomor Dokumen</th>

                        <th>Atas Nama</th>

                        <th>Jenis</th>

                        <th>Jumlah</th>

                        <th>Satuan</th>

                        <th>Keterangan</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($serahTerima->dokumen as $dokumen)

                        <tr>

                            <td class="st-detail-center">

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $dokumen->nama_dokumen }}

                            </td>
                            <td>
                                @if ($dokumen->sumber_dokumen === 'tanda_terima')
                                    Tanda Terima
                                    <div class="st-detail-source-ref">{{ $dokumen->tandaTerimaDokumen?->tandaTerima?->nomor_tanda_terima ?? 'Referensi tidak tersedia' }}</div>
                                @elseif ($dokumen->sumber_dokumen === 'hasil_pekerjaan')
                                    Hasil Pekerjaan
                                @else
                                    —
                                @endif
                            </td>

                            <td>

                                {{ $dokumen->nomor_dokumen ?: '—' }}

                            </td>

                            <td>

                                {{ $dokumen->atas_nama ?: '—' }}

                            </td>

                            <td class="st-detail-center">

                                {{ ucfirst($dokumen->jenis_dokumen) }}

                            </td>

                            <td class="st-detail-center">

                                {{ number_format($dokumen->jumlah, 0, ',', '.') }}

                            </td>

                            <td class="st-detail-center">

                                {{ ucfirst($dokumen->satuan) }}

                            </td>

                            <td>

                                {{ $dokumen->keterangan ?: '—' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="st-detail-empty">

                                Tidak ada rincian dokumen.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="st-detail-total">

            <span>Total Item Dokumen:</span>

            <strong>

                {{ number_format($totalItemDokumen, 0, ',', '.') }}

            </strong>

        </div>

    </section>

    {{-- =========================================
         5. KETERANGAN TANDA TERIMA
    ========================================= --}}

    <section class="st-detail-section">

        <h2>5. Keterangan Serah Terima</h2>

        <div class="st-detail-value st-detail-multiline">

            {{ $serahTerima->keterangan ?: 'Tidak ada keterangan tambahan.' }}

        </div>

    </section>


    {{-- =========================================
         6. INFORMASI PENCATATAN
    ========================================= --}}

    <section class="st-detail-section">

        <h2>6. Informasi Pencatatan</h2>

        <div class="st-detail-grid">

            <div class="st-detail-field">

                <label>Dibuat Oleh</label>

                <div class="st-detail-value">

                    {{ $serahTerima->riwayat
                        ->firstWhere('jenis_aktivitas', 'buat')
                        ?->nama_pengguna
                        ?? $serahTerima->pengguna?->name
                        ?? '—' }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Waktu Pembuatan</label>

                <div class="st-detail-value">

                    {{ $serahTerima->created_at?->format('d-m-Y H:i:s') ?? '—' }}

                </div>

            </div>

            <div class="st-detail-field">

                <label>Terakhir Diperbarui</label>

                <div class="st-detail-value">

                    {{ $serahTerima->updated_at?->format('d-m-Y H:i:s') ?? '—' }}

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         7. RIWAYAT AKTIVITAS
    ========================================= --}}

    <section class="st-detail-section">

        <h2>7. Riwayat Aktivitas</h2>

        <div class="st-detail-history">

            @forelse ($serahTerima->riwayat as $riwayat)

                <div class="st-detail-history-item">

                    <div class="st-detail-history-marker"></div>

                    <div class="st-detail-history-content">

                        <h3>

                            {{ match ($riwayat->jenis_aktivitas) {

                                'buat' => 'Pembuatan Serah Terima',

                                'edit' => 'Perubahan Serah Terima',

                                'hapus' => 'Penghapusan Serah Terima',

                                default => ucfirst($riwayat->jenis_aktivitas),

                            } }}

                        </h3>

                        <div class="st-detail-history-meta">

                            {{ $riwayat->nama_pengguna }}

                            &bull;

                            {{ $riwayat->created_at?->format('d-m-Y H:i:s') ?? '—' }}

                        </div>

                        @if ($riwayat->alasan)

                            <div class="st-detail-history-reason">

                                <strong>Alasan:</strong>

                                {{ $riwayat->alasan }}

                            </div>

                        @endif

                        @if ($riwayat->jenis_aktivitas === 'edit')
                            @php
                                $rincian = $rincianRiwayat[$riwayat->id] ?? null;
                            @endphp
                            @if ($rincian === null)
                                <p>Rincian snapshot tidak lengkap atau tidak dapat dibaca.</p>
                            @else
                                <div class="st-audit-summary">
                                    @foreach (['utama'=>'Data Utama Berubah','diubah'=>'Dokumen Diubah','ditambah'=>'Dokumen Ditambahkan','dihapus'=>'Dokumen Dihapus'] as $key => $label)
                                        <div><span>{{ $label }}</span><strong>{{ count($rincian[$key]) }}</strong></div>
                                    @endforeach
                                </div>
                                <details class="st-audit-details">
                                    <summary>Lihat Rincian Perubahan</summary>
                                    @php
                                        $groups = [];
                                        if ($rincian['utama']) $groups[] = ['judul'=>'Data Utama','perubahan'=>$rincian['utama']];
                                        foreach (['diubah'=>'Dokumen Diubah','ditambah'=>'Dokumen Ditambahkan','dihapus'=>'Dokumen Dihapus'] as $key => $label) {
                                            foreach ($rincian[$key] as $item) $groups[] = ['judul'=>$label.' — '.$item['nama'].' (ID '.$item['id'].')','perubahan'=>$item['perubahan']];
                                        }
                                    @endphp
                                    @forelse ($groups as $group)
                                        <h4>{{ $group['judul'] }}</h4>
                                        <div class="st-audit-table-wrap">
                                            <table class="st-audit-table">
                                                <thead><tr><th>Kolom</th><th>Sebelum</th><th>Sesudah</th></tr></thead>
                                                <tbody>
                                                @foreach ($group['perubahan'] as $row)
                                                    <tr><td>{{ $row['label'] }}</td><td>{{ $row['sebelum'] ?? 'Kosong' }}</td><td>{{ $row['sesudah'] ?? 'Kosong' }}</td></tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @empty
                                        <p>Tidak ada perubahan pada kolom yang ditampilkan.</p>
                                    @endforelse
                                </details>
                            @endif
                        @endif

                    </div>

                </div>

            @empty

                <div class="st-detail-empty">

                    Belum ada riwayat aktivitas.

                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================================
         FOOTER HALAMAN
    ========================================= --}}

    <div class="st-detail-footer">

        <a href="{{ route('order.serah-terima') }}"
           class="st-detail-btn st-detail-btn-secondary">

            Kembali ke Daftar Serah Terima

        </a>

    </div>

</div>

@endsection
