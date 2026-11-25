
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Karyawan - {{ $employee->nama }}</title>

    @vite([
        'resources/css/karyawan-print.css',
        'resources/js/karyawan-print.js'
    ])
</head>

<body>

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <a href="{{ route('input-data.karyawan.show', $employee) }}"
           class="toolbar-back">
            &larr; Kembali ke Detail Karyawan
        </a>

        <button type="button"
                id="print-profile-button"
                class="toolbar-print">
            Cetak / Simpan PDF
        </button>
    </div>

    {{-- KERTAS A4 --}}
    <main class="paper">

        {{-- HEADER NAVY --}}
        <header class="document-header">

            <div class="header-content">
                <div>
                    <p class="header-eyebrow">
                        DOKUMEN DATA KEPEGAWAIAN
                    </p>

                    <h1>PROFIL KARYAWAN</h1>

                    <p class="header-description">
                        Informasi Pribadi dan Kepegawaian
                    </p>
                </div>

                <div class="header-logo">EN</div>
            </div>

        </header>

        <div class="document-body">

            {{-- PROFIL UTAMA --}}
            <div class="profile-card">

                <div class="photo">
                    @if ($employee->foto)
                        <img
                            src="{{ route('input-data.karyawan.photo', $employee) }}"
                            alt="Foto {{ $employee->nama }}"
                        >
                    @else
                        <div class="photo-placeholder">
                            FOTO
                        </div>
                    @endif
                </div>

                <div class="profile-info">

                    <p class="profile-eyebrow">
                        IDENTITAS KARYAWAN
                    </p>

                    <h2>{{ $employee->nama }}</h2>

                    <p class="profile-position">
                        {{ $employee->jabatan ?: 'Jabatan belum diisi' }}
                    </p>

                    <span class="status {{ $employee->status === 'Aktif' ? 'status-active' : 'status-inactive' }}">
                        {{ $employee->status ?: 'Belum ditentukan' }}
                    </span>

                </div>

            </div>

            {{-- 01 IDENTITAS PRIBADI --}}
            <section class="section">

                <div class="section-title">
                    <span>01</span>
                    IDENTITAS PRIBADI
                </div>

                <div class="data-grid">

                    <div class="field">
                        <div class="field-label">Nama Lengkap</div>
                        <div class="field-value">{{ $employee->nama }}</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Tempat Lahir</div>
                        <div class="field-value">
                            {{ $employee->tempat_lahir ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Tanggal Lahir</div>
                        <div class="field-value">
                            {{ $employee->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Kewarganegaraan</div>
                        <div class="field-value">
                            {{ $employee->kewarganegaraan ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Pekerjaan</div>
                        <div class="field-value">
                            {{ $employee->pekerjaan ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">NIK / KTP</div>
                        <div class="field-value">
                            {{ $employee->nik ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">NPWP</div>
                        <div class="field-value">
                            {{ $employee->npwp ?: '-' }}
                        </div>
                    </div>

                </div>
            </section>

            {{-- 02 ALAMAT --}}
            <section class="section">

                <div class="section-title">
                    <span>02</span>
                    ALAMAT TEMPAT TINGGAL
                </div>

                <div class="data-grid">

                    <div class="field">
                        <div class="field-label">Provinsi</div>
                        <div class="field-value">
                            {{ $employee->province?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Kabupaten / Kota</div>
                        <div class="field-value">
                            {{ $employee->regency?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Kecamatan</div>
                        <div class="field-value">
                            {{ $employee->district?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Desa / Kelurahan</div>
                        <div class="field-value">
                            {{ $employee->village?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="field full">
                        <div class="field-label">Jalan / Alamat Lengkap</div>
                        <div class="field-value">
                            {{ $employee->jalan ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">RT / RW</div>
                        <div class="field-value">
                            {{ $employee->rt ?: '-' }} /
                            {{ $employee->rw ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Kode Pos</div>
                        <div class="field-value">
                            {{ $employee->kode_pos ?: '-' }}
                        </div>
                    </div>

                </div>
            </section>

            {{-- 03 KONTAK --}}
            <section class="section">

                <div class="section-title">
                    <span>03</span>
                    INFORMASI KONTAK
                </div>

                <div class="data-grid">

                    <div class="field">
                        <div class="field-label">Nomor HP</div>
                        <div class="field-value">
                            {{ $employee->no_hp ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Email</div>
                        <div class="field-value">
                            {{ $employee->email ?: '-' }}
                        </div>
                    </div>

                </div>
            </section>

            {{-- 04 KEPEGAWAIAN --}}
            <section class="section">

                <div class="section-title">
                    <span>04</span>
                    INFORMASI KEPEGAWAIAN
                </div>

                <div class="data-grid">

                    <div class="field">
                        <div class="field-label">Jabatan</div>
                        <div class="field-value">
                            {{ $employee->jabatan ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Status Karyawan</div>
                        <div class="field-value">
                            {{ $employee->status ?: '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Tanggal Masuk</div>
                        <div class="field-value">
                            {{ $employee->tanggal_masuk?->format('d-m-Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="field">
                        <div class="field-label">Tanggal Keluar</div>
                        <div class="field-value">
                            {{ $employee->tanggal_keluar?->format('d-m-Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="field full">
                        <div class="field-label">Keterangan</div>
                        <div class="field-value">
                            {{ $employee->keterangan ?: '-' }}
                        </div>
                    </div>

                </div>
            </section>

        </div>

        {{-- FOOTER --}}
        <footer class="document-footer">
            <span>eNotarius &mdash; Profil Karyawan</span>
            <span>Dokumen Data Kepegawaian</span>
        </footer>

    </main>

</body>
</html>
