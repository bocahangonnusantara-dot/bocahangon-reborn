@extends('layouts.app')

@section('title', 'Detail Rekanan Bank/Lembaga Keuangan')
@section('page-title', 'Rekanan Bank/Lembaga Keuangan')

@section('content')
@php
    $aktaPendirian = $rekanan->dokumens->firstWhere('jenis_dokumen', 'akta_pendirian');
    $skPendirian = $rekanan->dokumens->firstWhere('jenis_dokumen', 'sk_pendirian');
    $display = fn ($value) => filled($value) ? $value : '-';
    $tanggal = fn ($value) => filled($value) ? \Illuminate\Support\Carbon::parse($value)->format('d-m-Y') : '-';
    // ID tetap disimpan di database; halaman detail menampilkan nama wilayah.
    $namaWilayah = function ($tabel, $id) {
        if (!filled($id)) return '-';
        return \Illuminate\Support\Facades\DB::table($tabel)
            ->where('id', $id)
            ->value('name') ?? '-';
    };

    $wilayahKerja = function ($nilai) use ($namaWilayah) {
        if (!filled($nilai)) return '-';
        $bagian = array_map('trim', explode('/', (string) $nilai));
        if (count($bagian) !== 2) return $nilai;
        $provinsi = ctype_digit($bagian[0]) ? $namaWilayah('provinces', $bagian[0]) : $bagian[0];
        $kabupaten = ctype_digit($bagian[1]) ? $namaWilayah('regencies', $bagian[1]) : $bagian[1];
        return $provinsi . ' / ' . $kabupaten;
    };
@endphp
<div id="rekanan-bank-page" class="client-page">
    <div class="client-header client-header-bh rekanan-index-header">
        <div>
            <a href="{{ route('input-data.rekanan-bank') }}" class="client-back">&larr; Kembali ke Daftar Rekanan</a>
            <h2>Detail Rekanan Bank/Lembaga Keuangan</h2>
            <p>{{ $rekanan->nama }}</p>
        </div>
    </div>
    <div class="client-detail-actions">
        <a href="{{ route('input-data.rekanan-bank.edit', $rekanan->id) }}" class="client-add-button">Edit Rekanan</a>
    </div>
    <div class="client-table-card bh-form-card">
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">01</span> Identitas Badan Hukum</h3>
        <div class="form-grid">
            <div class="form-group"><label>Jenis Badan Hukum</label><div class="rekanan-detail-value">{{ $display($rekanan->jenis) }}</div></div>
            <div class="form-group"><label>Nama Badan Hukum</label><div class="rekanan-detail-value">{{ $display($rekanan->nama) }}</div></div>
        </div>
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">02</span> Akta Pendirian</h3>
        <div class="form-grid">
            <div class="form-group"><label>Nomor Akta</label><div class="rekanan-detail-value">{{ $display($aktaPendirian?->nomor) }}</div></div>
            <div class="form-group"><label>Tanggal Akta</label><div class="rekanan-detail-value">{{ $tanggal($aktaPendirian?->tanggal) }}</div></div>
            <div class="form-group"><label>Nama Notaris</label><div class="rekanan-detail-value">{{ $display($aktaPendirian?->nama_notaris) }}</div></div>
            <div class="form-group"><label>Wilayah Kerja Notaris</label><div class="rekanan-detail-value">{{ $wilayahKerja($aktaPendirian?->wilayah_kerja) }}</div></div>
            <div class="form-group form-full"><label>Dokumen Akta Pendirian</label>
                @if ($aktaPendirian?->file_path)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($aktaPendirian->file_path) }}" target="_blank" rel="noopener noreferrer">Lihat Dokumen</a>
                @else
                    <div class="rekanan-detail-value">-</div>
                @endif
            </div>
        </div>
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">03</span> SK Pendirian</h3>
        <div class="form-grid">
            <div class="form-group"><label>Nomor SK</label><div class="rekanan-detail-value">{{ $display($skPendirian?->nomor) }}</div></div>
            <div class="form-group"><label>Tanggal SK</label><div class="rekanan-detail-value">{{ $tanggal($skPendirian?->tanggal) }}</div></div>
            <div class="form-group form-full"><label>Dokumen SK Pendirian</label>
                @if ($skPendirian?->file_path)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($skPendirian->file_path) }}" target="_blank" rel="noopener noreferrer">Lihat Dokumen</a>
                @else
                    <div class="rekanan-detail-value">-</div>
                @endif
            </div>
        </div>
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">04</span> Riwayat Akta Perubahan</h3>
        @forelse ($rekanan->aktaPerubahans as $akta)
            <h4>Akta Perubahan {{ $loop->iteration }}</h4>
            <div class="form-grid">
            <div class="form-group"><label>Nomor Akta</label><div class="rekanan-detail-value">{{ $display($akta->nomor_akta) }}</div></div>
            <div class="form-group"><label>Tanggal Akta</label><div class="rekanan-detail-value">{{ $tanggal($akta->tanggal_akta) }}</div></div>
            <div class="form-group"><label>Nama Notaris</label><div class="rekanan-detail-value">{{ $display($akta->nama_notaris) }}</div></div>
            <div class="form-group"><label>Provinsi</label><div class="rekanan-detail-value">{{ $namaWilayah('provinces', $akta->province_id) }}</div></div>
            <div class="form-group"><label>Kabupaten/Kota</label><div class="rekanan-detail-value">{{ $namaWilayah('regencies', $akta->regency_id) }}</div></div>
            <div class="form-group"><label>Nomor SK Perubahan</label><div class="rekanan-detail-value">{{ $display($akta->sk_nomor) }}</div></div>
            <div class="form-group"><label>Tanggal SK Perubahan</label><div class="rekanan-detail-value">{{ $tanggal($akta->sk_tanggal) }}</div></div>
            <div class="form-group"><label>Nomor SP Pemberitahuan</label><div class="rekanan-detail-value">{{ $display($akta->sp_nomor) }}</div></div>
            <div class="form-group"><label>Tanggal SP Pemberitahuan</label><div class="rekanan-detail-value">{{ $tanggal($akta->sp_tanggal) }}</div></div>
                <div class="form-group"><label>Dokumen Akta Perubahan</label>
                @if ($akta->akta_file_path)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($akta->akta_file_path) }}" target="_blank" rel="noopener noreferrer">Lihat Dokumen</a>
                @else <div class="rekanan-detail-value">-</div> @endif</div>
                <div class="form-group"><label>Dokumen SK Perubahan</label>
                @if ($akta->sk_file_path)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($akta->sk_file_path) }}" target="_blank" rel="noopener noreferrer">Lihat Dokumen</a>
                @else <div class="rekanan-detail-value">-</div> @endif</div>
                <div class="form-group"><label>Dokumen SP Pemberitahuan</label>
                @if ($akta->sp_file_path)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($akta->sp_file_path) }}" target="_blank" rel="noopener noreferrer">Lihat Dokumen</a>
                @else <div class="rekanan-detail-value">-</div> @endif</div>
            </div>
        @empty
            <p>Belum ada riwayat akta perubahan.</p>
        @endforelse
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">05</span> Identitas Tambahan dan Alamat Badan Hukum</h3>
        <div class="form-grid">
            <div class="form-group"><label>NPWP</label><div class="rekanan-detail-value">{{ $display($rekanan->npwp) }}</div></div>
            <div class="form-group"><label>NIB</label><div class="rekanan-detail-value">{{ $display($rekanan->nib) }}</div></div>
            <div class="form-group"><label>Provinsi</label><div class="rekanan-detail-value">{{ $display($rekanan->province?->name) }}</div></div>
            <div class="form-group"><label>Kabupaten/Kota</label><div class="rekanan-detail-value">{{ $display($rekanan->regency?->name) }}</div></div>
            <div class="form-group"><label>Kecamatan</label><div class="rekanan-detail-value">{{ $namaWilayah('districts', $rekanan->district_id) }}</div></div>
            <div class="form-group"><label>Desa/Kelurahan</label><div class="rekanan-detail-value">{{ $namaWilayah('villages', $rekanan->village_id) }}</div></div>
            <div class="form-group"><label>Jalan</label><div class="rekanan-detail-value">{{ $display($rekanan->jalan) }}</div></div>
            <div class="form-group"><label>RT</label><div class="rekanan-detail-value">{{ $display($rekanan->rt) }}</div></div>
            <div class="form-group"><label>RW</label><div class="rekanan-detail-value">{{ $display($rekanan->rw) }}</div></div>
            <div class="form-group"><label>Kode Pos</label><div class="rekanan-detail-value">{{ $display($rekanan->kode_pos) }}</div></div>
        </div>
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">06</span> Informasi Kontak Badan Hukum</h3>
        <div class="form-grid">
            <div class="form-group"><label>Telepon Kantor</label><div class="rekanan-detail-value">{{ $display($rekanan->no_telp) }}</div></div>
            <div class="form-group"><label>Email</label><div class="rekanan-detail-value">{{ $display($rekanan->email) }}</div></div>
        </div>
        <h3 class="client-detail-section bh-section-title"><span class="bh-section-number">07</span> Contact Person Badan Hukum</h3>
        @forelse ($rekanan->contactPersons as $contact)
            <h4>Contact Person {{ $loop->iteration }}</h4>
            <div class="form-grid">
            <div class="form-group"><label>Nama</label><div class="rekanan-detail-value">{{ $display($contact->nama) }}</div></div>
            <div class="form-group"><label>Pekerjaan</label><div class="rekanan-detail-value">{{ $display($contact->pekerjaan) }}</div></div>
            <div class="form-group"><label>Tempat Lahir</label><div class="rekanan-detail-value">{{ $display($contact->tempat_lahir) }}</div></div>
            <div class="form-group"><label>Warga Negara</label><div class="rekanan-detail-value">{{ $display($contact->warga_negara) }}</div></div>
            <div class="form-group"><label>Jalan</label><div class="rekanan-detail-value">{{ $display($contact->jalan) }}</div></div>
            <div class="form-group"><label>RT</label><div class="rekanan-detail-value">{{ $display($contact->rt) }}</div></div>
            <div class="form-group"><label>RW</label><div class="rekanan-detail-value">{{ $display($contact->rw) }}</div></div>
            <div class="form-group"><label>Kode Pos</label><div class="rekanan-detail-value">{{ $display($contact->kode_pos) }}</div></div>
            <div class="form-group"><label>NIK</label><div class="rekanan-detail-value">{{ $display($contact->nik) }}</div></div>
            <div class="form-group"><label>NPWP</label><div class="rekanan-detail-value">{{ $display($contact->npwp) }}</div></div>
            <div class="form-group"><label>Email</label><div class="rekanan-detail-value">{{ $display($contact->email) }}</div></div>
            <div class="form-group"><label>Nomor HP</label><div class="rekanan-detail-value">{{ $display($contact->no_hp) }}</div></div>
            <div class="form-group"><label>Nomor Paspor</label><div class="rekanan-detail-value">{{ $display($contact->passport_nomor) }}</div></div>
            <div class="form-group"><label>Negara Paspor</label><div class="rekanan-detail-value">{{ $display($contact->passport_negara) }}</div></div>
            <div class="form-group"><label>Nomor KITAS</label><div class="rekanan-detail-value">{{ $display($contact->kitas_nomor) }}</div></div>
            <div class="form-group"><label>Negara KITAS</label><div class="rekanan-detail-value">{{ $display($contact->kitas_negara) }}</div></div>
            <div class="form-group"><label>Tanggal Lahir</label><div class="rekanan-detail-value">{{ $tanggal($contact->tanggal_lahir) }}</div></div>
            <div class="form-group"><label>Berlaku Paspor</label><div class="rekanan-detail-value">{{ $tanggal($contact->passport_berlaku) }}</div></div>
            <div class="form-group"><label>Berlaku KITAS</label><div class="rekanan-detail-value">{{ $tanggal($contact->kitas_berlaku) }}</div></div>
                <div class="form-group"><label>Dokumen Identitas</label>
                    @if ($contact->dokumen_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($contact->dokumen_path) }}" target="_blank" rel="noopener noreferrer">Lihat Dokumen</a>
                    @else <div class="rekanan-detail-value">-</div> @endif
                </div>
            </div>
        @empty
            <p>Belum ada Contact Person.</p>
        @endforelse
    </div>
</div>
@endsection
