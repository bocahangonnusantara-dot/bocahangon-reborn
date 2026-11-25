
<!DOCTYPE html>
<html lang="id">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Detail Klien - {{ $client->nama }}</title>

    @vite('resources/css/klien-perorangan-print.css')
</head>

<body>

    <div class="toolbar">
        <button onclick="window.print()">
            🖨 Cetak / Simpan PDF
        </button>
    </div>

    <main class="paper">

        {{-- HEADER DOKUMEN --}}
<div class="document-header">

    <div class="document-header-content">

        <a href="{{ route('input-data.klien-perorangan.show', $client) }}"
           class="document-back">
            &larr; Kembali ke Detail Klien
        </a>

        <h1>Preview & Cetak Klien Perorangan</h1>

        <p>
            Informasi lengkap identitas, alamat, kontak,
            dan dokumen klien perorangan.
        </p>

    </div>

</div>

        <div class="section">
            <div class="section-title">
                01. IDENTITAS KLIEN
            </div>

            <table class="detail-table">
                <tr>
                    <td>Nama Lengkap</td><td>:</td>
                    <td>{{ $client->nama }}</td>
                </tr>
                <tr>
                    <td>Tempat Lahir</td><td>:</td>
                    <td>{{ $client->tempat_lahir ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td><td>:</td>
                    <td>{{ $client->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Warga Negara</td><td>:</td>
                    <td>{{ $client->warga_negara ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan</td><td>:</td>
                    <td>{{ $client->pekerjaan ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">
                02. ALAMAT KLIEN
            </div>

            <table class="detail-table">
                <tr>
                    <td>Provinsi</td><td>:</td>
                    <td>{{ $client->province?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Kabupaten / Kota</td><td>:</td>
                    <td>{{ $client->regency?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Kecamatan</td><td>:</td>
                    <td>{{ $client->district?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Desa / Kelurahan</td><td>:</td>
                    <td>{{ $client->village?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jalan</td><td>:</td>
                    <td>{{ $client->jalan ?: '-' }}</td>
                </tr>
                <tr>
                    <td>RT / RW</td><td>:</td>
                    <td>{{ $client->rt ?: '-' }} / {{ $client->rw ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Kode Pos</td><td>:</td>
                    <td>{{ $client->kode_pos ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">
                03. IDENTITAS ADMINISTRASI & KONTAK
            </div>

            <table class="detail-table">
                <tr>
                    <td>NIK / KTP</td><td>:</td>
                    <td>{{ $client->nik ?: '-' }}</td>
                </tr>
                <tr>
                    <td>NPWP</td><td>:</td>
                    <td>{{ $client->npwp ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Email</td><td>:</td>
                    <td>{{ $client->email ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Nomor HP</td><td>:</td>
                    <td>{{ $client->no_hp ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">
                04. DOKUMEN KLIEN
            </div>

            <table class="detail-table">
                <tr>
                    <td>Status Dokumen</td><td>:</td>
                    <td>
                        {{ $client->dokumen_path
                            ? 'Dokumen telah diunggah'
                            : 'Belum ada dokumen' }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Dicetak dari sistem eNotarius pada
            {{ now()->format('d-m-Y H:i') }}
        </div>

    </main>

</body>
</html>
