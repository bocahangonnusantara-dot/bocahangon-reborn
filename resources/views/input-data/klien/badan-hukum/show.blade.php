
@extends('layouts.app')

@section('content')
@php
    $pendirian = $client->dokumens->firstWhere(
        'jenis_dokumen', 'akta_pendirian'
    );

    $skPendirian = $client->dokumens->firstWhere(
        'jenis_dokumen', 'sk_pendirian'
    );

    $tanggal = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('d-m-Y')
        : '-';


@endphp

<div class="client-page bh-profile">

   
{{-- HEADER --}}
<div class="client-header">
    <div>
        <a href="{{ route('input-data.klien-badan-hukum') }}"
           class="client-back">
            &larr; Kembali ke Input Data
        </a>

        <h2>Detail Klien Badan Hukum</h2>

        <p>
            Profil, dokumen legalitas, dan informasi klien badan hukum.
        </p>
    </div>
</div>

{{-- TOMBOL AKSI --}}
<div class="client-detail-actions">
    <a href="{{ route('input-data.klien-badan-hukum.edit', $client->id) }}"
       class="bh-profile-edit">
        Edit Klien
    </a>
</div>



    {{-- PROFIL UTAMA --}}
    <section class="bh-profile-hero">
        <div class="bh-profile-avatar">
            {{ strtoupper(substr($client->nama, 0, 1)) }}
        </div>

        <div class="bh-profile-identity">
            <span class="bh-profile-eyebrow">PROFIL BADAN HUKUM</span>

            <h3>{{ $client->nama }}</h3>

            <span class="bh-profile-badge">
                {{ $client->jenis }}
            </span>
        </div>
    </section>

    {{-- IDENTITAS --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">01</span>
            <div>
                <h3>Identitas Badan Hukum</h3>
                <p>Informasi dasar dan identitas administrasi.</p>
            </div>
        </div>

        <div class="bh-profile-grid">
            <div class="bh-profile-field">
                <span>Jenis Badan Hukum</span>
                <strong>{{ $client->jenis ?: '-' }}</strong>
            </div>

            <div class="bh-profile-field">
                <span>Nama Badan Hukum</span>
                <strong>{{ $client->nama }}</strong>
            </div>

            <div class="bh-profile-field">
                <span>Nomor NPWP</span>
                <strong>{{ $client->npwp ?: '-' }}</strong>
            </div>

            <div class="bh-profile-field">
                <span>Nomor Induk Berusaha (NIB)</span>
                <strong>{{ $client->nib ?: '-' }}</strong>
            </div>
        </div>
    </section>

    {{-- AKTA PENDIRIAN --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">02</span>
            <div>
                <h3>Akta Pendirian</h3>
                <p>Informasi akta dan Notaris pembuat akta.</p>
            </div>
        </div>

        @if($pendirian)
            <div class="bh-profile-grid">
                <div class="bh-profile-field">
                    <span>Nomor Akta</span>
                    <strong>{{ $pendirian->nomor ?: '-' }}</strong>
                </div>

                <div class="bh-profile-field">
                    <span>Tanggal Akta</span>
                    <strong>{{ $tanggal($pendirian->tanggal) }}</strong>
                </div>

                <div class="bh-profile-field">
                    <span>Nama Notaris</span>
                    <strong>{{ $pendirian->nama_notaris ?: '-' }}</strong>
                </div>

                <div class="bh-profile-field">
                    <span>Wilayah Kerja Notaris</span>
                    <strong>{{ $pendirian->wilayah_kerja ?: '-' }}</strong>
                </div>
            </div>

            @if($pendirian->file_path)
                <div class="bh-profile-document">
                    <div>
                        <strong>Dokumen Akta Pendirian</strong>
                        <small>Dokumen tersimpan</small>
                    </div>

                    <a href="{{ route('input-data.klien-badan-hukum.document', [$client->id, 'pendirian', $pendirian->id, 'file_path']) }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        Lihat Dokumen
                    </a>
                </div>
            @endif
        @else
            <div class="bh-profile-empty">
                Belum ada dokumen Akta Pendirian.
            </div>
        @endif
    </section>

    {{-- SK PENDIRIAN --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">03</span>
            <div>
                <h3>SK Pendirian</h3>
                <p>Informasi surat keputusan pendirian.</p>
            </div>
        </div>

        @if($skPendirian)
            <div class="bh-profile-grid">
                <div class="bh-profile-field">
                    <span>Nomor SK</span>
                    <strong>{{ $skPendirian->nomor ?: '-' }}</strong>
                </div>

                <div class="bh-profile-field">
                    <span>Tanggal SK</span>
                    <strong>{{ $tanggal($skPendirian->tanggal) }}</strong>
                </div>
            </div>

            @if($skPendirian->file_path)
                <div class="bh-profile-document">
                    <div>
                        <strong>Dokumen SK Pendirian</strong>
                        <small>Dokumen tersimpan</small>
                    </div>

                    <a href="{{ route('input-data.klien-badan-hukum.document', [$client->id, 'pendirian', $skPendirian->id, 'file_path']) }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        Lihat Dokumen
                    </a>
                </div>
            @endif
        @else
            <div class="bh-profile-empty">
                Belum ada dokumen SK Pendirian.
            </div>
        @endif
    </section>

    {{-- RIWAYAT AKTA PERUBAHAN --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">04</span>
            <div>
                <h3>Riwayat Akta Perubahan</h3>
                <p>Riwayat perubahan beserta SK dan SP terkait.</p>
            </div>
        </div>

        @forelse($client->aktaPerubahans as $akta)
            <div class="bh-profile-history">
                <h4>Akta Perubahan ke-{{ $loop->iteration }}</h4>

                <div class="bh-profile-grid">
                    @foreach([
                        'Nomor Akta' => $akta->nomor_akta,
                        'Tanggal Akta' => $tanggal($akta->tanggal_akta),
                        'Nama Notaris' => $akta->nama_notaris,
                        'Nomor SK' => $akta->sk_nomor,
                        'Tanggal SK' => $tanggal($akta->sk_tanggal),
                        'Nomor SP' => $akta->sp_nomor,
                        'Tanggal SP' => $tanggal($akta->sp_tanggal),
                    ] as $label => $value)
                        <div class="bh-profile-field">
                            <span>{{ $label }}</span>
                            <strong>{{ $value ?: '-' }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="bh-profile-file-links">
                    @foreach([
                        'akta_file_path' => 'Akta Perubahan',
                        'sk_file_path' => 'SK Perubahan',
                        'sp_file_path' => 'SP Pemberitahuan',
                    ] as $field => $label)
                        @if($akta->{$field})
                            <a href="{{ route('input-data.klien-badan-hukum.document', [$client->id, 'perubahan', $akta->id, $field]) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Lihat {{ $label }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bh-profile-empty">
                Belum ada riwayat Akta Perubahan.
            </div>
        @endforelse
    </section>

    {{-- ALAMAT --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">05</span>
            <div>
                <h3>Alamat Badan Hukum</h3>
                <p>Informasi lokasi dan alamat kantor.</p>
            </div>
        </div>

        <div class="bh-profile-grid">
            @foreach([
                'Provinsi' => $client->province?->name,
                'Kabupaten/Kota' => $client->regency?->name,
                'Jalan / Alamat Lengkap' => $client->jalan,
                'RT' => $client->rt,
                'RW' => $client->rw,
                'Kode Pos' => $client->kode_pos,
            ] as $label => $value)
                <div class="bh-profile-field">
                    <span>{{ $label }}</span>
                    <strong>{{ $value ?: '-' }}</strong>
                </div>
            @endforeach
        </div>
    </section>

    {{-- KONTAK --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">06</span>
            <div>
                <h3>Informasi Kontak</h3>
                <p>Kontak resmi badan hukum.</p>
            </div>
        </div>

        <div class="bh-profile-grid">
            <div class="bh-profile-field">
                <span>Nomor Telepon Kantor</span>
                <strong>{{ $client->no_telp ?: '-' }}</strong>
            </div>

            <div class="bh-profile-field">
                <span>Email Badan Hukum</span>
                <strong>{{ $client->email ?: '-' }}</strong>
            </div>
        </div>
    </section>

    {{-- CONTACT PERSON --}}
    <section class="bh-profile-card">
        <div class="bh-profile-card-header">
            <span class="bh-profile-number">07</span>
            <div>
                <h3>Contact Person</h3>
                <p>Daftar pihak yang dapat dihubungi.</p>
            </div>
        </div>

        @forelse($client->contactPersons as $contact)
            <div class="bh-profile-contact">
                <div class="bh-profile-contact-avatar">
                    {{ strtoupper(substr($contact->nama ?: 'K', 0, 1)) }}
                </div>

                <div class="bh-profile-contact-info">
                    <strong>{{ $contact->nama ?: '-' }}</strong>
                    <span>{{ $contact->pekerjaan ?: '-' }}</span>
                    <small>
                        {{ $contact->no_hp ?: '-' }}
                        · {{ $contact->email ?: '-' }}
                    </small>
                </div>
            </div>
        @empty
            <div class="bh-profile-empty">
                Belum ada Contact Person.
            </div>
        @endforelse
    </section>

</div>
@endsection
