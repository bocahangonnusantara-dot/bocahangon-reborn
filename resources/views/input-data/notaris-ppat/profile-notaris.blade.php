<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Notaris & PPAT - {{ $profile->nama_lengkap }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $tanggal = function ($value) {
        if (!$value) return '-';
        try { return \Carbon\Carbon::parse($value)->format('d-m-Y'); }
        catch (\Throwable $e) { return '-'; }
    };
    $nilai = fn ($value) => filled($value) ? $value : '-';
    $sections = [
        ['Identitas Pribadi', [
            ['Nama Lengkap', 'nama_lengkap'], ['Gelar Depan', 'gelar_depan'],
            ['Gelar Belakang', 'gelar_belakang'], ['Tempat Lahir', 'tempat_lahir'],
            ['Tanggal Lahir', 'tanggal_lahir', 'date'], ['NIK / KTP', 'nik'],
            ['NPWP', 'npwp'], ['Nomor Telepon', 'nomor_telepon'], ['Email', 'email'],
        ]],
        ['Alamat Rumah', [
            ['Alamat Lengkap', 'alamat_rumah'], ['RT', 'rumah_rt'],
            ['RW', 'rumah_rw'], ['Kode Pos', 'rumah_kode_pos'],
        ]],
        ['Alamat Kantor', [
            ['Alamat Kantor', 'alamat_kantor'], ['RT', 'kantor_rt'],
            ['RW', 'kantor_rw'], ['Kode Pos', 'kantor_kode_pos'],
            ['Telepon Kantor', 'telepon_kantor'], ['Email Kantor', 'email_kantor'],
        ]],
        ['SK Pengangkatan Notaris', [
            ['Nomor SK', 'notaris_nomor_sk'], ['Tanggal SK', 'notaris_tanggal_sk', 'date'],
            ['Instansi Penerbit', 'notaris_penerbit_sk'],
        ]],
        ['Berita Acara Sumpah Notaris', [
            ['Nomor Berita Acara', 'notaris_nomor_ba_sumpah'],
            ['Tanggal Sumpah', 'notaris_tanggal_sumpah', 'date'],
            ['Pejabat Pengambil Sumpah', 'notaris_pejabat_sumpah'],
            ['Tempat Sumpah', 'notaris_tempat_sumpah'],
        ]],
        ['Masa Jabatan dan Perpanjangan SK Notaris', [
            ['Mulai Menjalankan Jabatan', 'notaris_mulai_jabatan', 'date'],
            ['Akhir Masa Jabatan', 'notaris_akhir_jabatan', 'date'],
            ['Status Jabatan', 'notaris_status_jabatan'],
            ['Ada Perpanjangan', 'notaris_ada_perpanjangan'],
            ['Nomor SK Perpanjangan', 'notaris_nomor_sk_perpanjangan'],
            ['Tanggal SK Perpanjangan', 'notaris_tanggal_sk_perpanjangan', 'date'],
            ['Penerbit SK Perpanjangan', 'notaris_penerbit_sk_perpanjangan'],
            ['Akhir Perpanjangan', 'notaris_akhir_perpanjangan', 'date'],
        ]],
        ['SK Notaris Pembuat Akta Koperasi (NPAK)', [
            ['Memiliki NPAK', 'notaris_memiliki_npak'],
            ['Nomor SK NPAK', 'notaris_npak_nomor_sk'],
            ['Tanggal SK NPAK', 'notaris_npak_tanggal_sk', 'date'],
            ['Penerbit SK NPAK', 'notaris_npak_penerbit_sk'],
            ['Status NPAK', 'notaris_npak_status'],
        ]],
        ['SK Pengangkatan PPAT', [
            ['Status Pengangkatan', 'ppat_status_pengangkatan'],
            ['Nomor SK PPAT', 'ppat_nomor_sk'],
            ['Tanggal SK PPAT', 'ppat_tanggal_sk', 'date'],
            ['Penerbit SK PPAT', 'ppat_penerbit_sk'],
            ['Mulai Menjalankan Jabatan', 'ppat_mulai_jabatan', 'date'],
        ]],
        ['Berita Acara Sumpah PPAT', [
            ['Status Sumpah', 'ppat_status_sumpah'],
            ['Nomor Berita Acara', 'ppat_nomor_ba_sumpah'],
            ['Tanggal Sumpah', 'ppat_tanggal_sumpah', 'date'],
            ['Pejabat Pengambil Sumpah', 'ppat_pejabat_sumpah'],
            ['Tempat Sumpah', 'ppat_tempat_sumpah'],
        ]],
    ];
@endphp

<div class="toolbar">
    <a href="{{ route('input-data.notaris-ppat') }}" class="btn-back">← Kembali ke Data Notaris & PPAT</a>
    <button type="button" id="print-profile-button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<main class="paper">
    <header class="document-header">
        <div>
            <div class="document-eyebrow">ENOTARIUS • DOKUMEN PROFESIONAL</div>
            <h1>PROFIL NOTARIS & PPAT</h1>
            <p>Informasi Identitas, Pengangkatan dan Riwayat Profesional</p>
        </div>
        <div class="document-logo">EN</div>
    </header>
    <div class="document-content">
        <div class="profile-card">
            <div class="profile-avatar">{{ mb_strtoupper(mb_substr($profile->nama_lengkap ?? 'N', 0, 1)) }}</div>
            <div class="profile-info">
                <div class="profile-eyebrow">IDENTITAS NOTARIS & PPAT</div>
                <h2>{{ trim(implode(' ', array_filter([$profile->gelar_depan, $profile->nama_lengkap, $profile->gelar_belakang]))) }}</h2>
                <p>Dokumen Profil Profesional Notaris & PPAT</p>
            </div>
        </div>

        @foreach ($sections as $index => [$judul, $fields])
            <section class="section">
                <div class="section-title"><span>{{ sprintf('%02d', $index + 1) }}</span> {{ mb_strtoupper($judul) }}</div>
                <div class="data-grid">
                    @foreach ($fields as $field)
                        @php
                            $raw = $profile->{$field[1]};
                            $display = ($field[2] ?? null) === 'date' ? $tanggal($raw) : $nilai($raw);
                        @endphp
                        <div class="field">
                            <div class="field-label">{{ $field[0] }}</div>
                            <div class="field-value">{{ $display }}</div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <section class="section">
            <div class="section-title"><span>10</span> SERTIFIKAT KEGIATAN</div>
            <div class="profile-table-wrap">
                <table class="profile-table">
                    <thead><tr><th>No</th><th>Nama Kegiatan</th><th>Tanggal</th><th>Penyelenggara</th><th>Poin Notaris</th><th>Poin PPAT</th></tr></thead>
                    <tbody>
                    @forelse ($profile->certificates as $item)
                        <tr><td>{{ $loop->iteration }}</td><td>{{ $nilai($item->nama_kegiatan) }}</td><td>{{ $tanggal($item->tanggal_kegiatan) }}</td><td>{{ $nilai($item->penyelenggara) }}</td><td>{{ $item->poin_notaris ?? 0 }}</td><td>{{ $item->poin_ppat ?? 0 }}</td></tr>
                    @empty
                        <tr><td colspan="6">Belum ada sertifikat kegiatan.</td></tr>
                    @endforelse
                    </tbody>
                    @if ($profile->certificates->isNotEmpty())
                    <tfoot><tr><th colspan="4">Total Poin</th><th>{{ number_format($profile->certificates->sum('poin_notaris'), 2, ',', '.') }}</th><th>{{ number_format($profile->certificates->sum('poin_ppat'), 2, ',', '.') }}</th></tr></tfoot>
                    @endif
                </table>
            </div>
        </section>

        <section class="section">
            <div class="section-title"><span>11</span> RIWAYAT PENDIDIKAN</div>
            <div class="profile-table-wrap"><table class="profile-table">
                <thead><tr><th>No</th><th>Jenjang</th><th>Institusi</th><th>Jurusan</th><th>Gelar</th><th>Tahun Lulus</th></tr></thead>
                <tbody>
                @forelse ($profile->educations as $item)
                    <tr><td>{{ $loop->iteration }}</td><td>{{ $nilai($item->jenjang) }}</td><td>{{ $nilai($item->institusi) }}</td><td>{{ $nilai($item->jurusan) }}</td><td>{{ $nilai($item->gelar) }}</td><td>{{ $nilai($item->tahun_lulus) }}</td></tr>
                @empty
                    <tr><td colspan="6">Belum ada riwayat pendidikan.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </section>

        <section class="section">
            <div class="section-title"><span>12</span> PENGALAMAN KERJA</div>
            <div class="profile-table-wrap"><table class="profile-table">
                <thead><tr><th>No</th><th>Jenis</th><th>Instansi</th><th>Jabatan</th><th>Mulai</th><th>Selesai</th></tr></thead>
                <tbody>
                @forelse ($profile->workExperiences as $item)
                    <tr><td>{{ $loop->iteration }}</td><td>{{ $nilai($item->jenis) }}</td><td>{{ $nilai($item->instansi) }}</td><td>{{ $nilai($item->jabatan) }}</td><td>{{ $tanggal($item->tanggal_mulai) }}</td><td>{{ $item->masih_bekerja ? 'Masih bekerja' : $tanggal($item->tanggal_selesai) }}</td></tr>
                @empty
                    <tr><td colspan="6">Belum ada pengalaman kerja.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </section>

        <section class="section">
            <div class="section-title"><span>13</span> RIWAYAT REKANAN BANK / LEMBAGA KEUANGAN</div>
            <div class="profile-table-wrap"><table class="profile-table">
                <thead><tr><th>No</th><th>Nama Bank / Lembaga</th><th>Cabang</th><th>Nomor PKS</th><th>Status</th><th>Mulai</th></tr></thead>
                <tbody>
                @forelse ($profile->bankPartners as $item)
                    <tr><td>{{ $loop->iteration }}</td><td>{{ $nilai($item->nama) }}</td><td>{{ $nilai($item->cabang) }}</td><td>{{ $nilai($item->nomor_pks) }}</td><td>{{ $nilai($item->status) }}</td><td>{{ $tanggal($item->tanggal_mulai) }}</td></tr>
                @empty
                    <tr><td colspan="6">Belum ada rekanan bank / lembaga keuangan.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </section>

        <footer class="document-footer">
            <span>eNotarius — Profil Notaris & PPAT</span>
            <span>Dokumen Data Profesional</span>
        </footer>
    </div>
</main>
</body>
</html>
