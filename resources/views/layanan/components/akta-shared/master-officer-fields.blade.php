@php($isPpat = $descriptor['jenis_pejabat'] === 'ppat')
<p>{{ ($sharedIdentity['lengkap'] ?? false) ? 'Identitas tersedia dari profil kantor aktif; kelayakan jabatan belum diverifikasi.' : 'Profil pejabat belum lengkap. Lengkapi melalui Input Data – Notaris & PPAT.' }}</p>
<div class="m7-fields">
<label>Nama {{ $isPpat ? 'PPAT' : 'Notaris' }}<input readonly value="{{ $sharedIdentity['nama'] ?? '' }}"></label>
<label>{{ $isPpat ? 'Wilayah Kerja (Kabupaten / Kota)' : 'Tempat Kedudukan' }}<input readonly value="{{ $sharedIdentity['kedudukan'] ?? '' }}"></label>
<label>Provinsi<input readonly value="{{ $sharedIdentity['wilayah_jabatan'] ?? '' }}"></label>
@if($isPpat)
<label>Nomor SK PPAT<input readonly value="{{ $sharedIdentity['nomor_sk'] ?? '' }}"></label>
<label>Tanggal SK PPAT<input readonly value="{{ !empty($sharedIdentity['tanggal_sk']) ? \Illuminate\Support\Carbon::parse($sharedIdentity['tanggal_sk'])->format('d-m-Y') : '' }}"></label>
@endif
</div>
