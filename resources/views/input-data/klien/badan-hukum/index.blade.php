
@extends('layouts.app')

@section('content')
<div class="client-page">

   
    
{{-- HEADER --}}
<div class="client-header client-header-bh">
    <div>
        <a href="{{ route('input-data') }}"
           class="client-back">
            &larr; Kembali ke Input Data
        </a>

        <h2>Klien Badan Hukum</h2>

        <p>
            Pengelolaan identitas, akta, SK,
            dan dokumen badan hukum.
        </p>
    </div>
</div>

{{-- TOMBOL TAMBAH KLIEN --}}
<div class="client-detail-actions">
    <a href="{{ route('input-data.klien-badan-hukum.create') }}"
       class="client-add-button">
        + Tambah Klien
    </a>
</div>


    {{-- STATISTIK --}}
    <div class="client-stat-grid">

        <div class="client-stat-card">
            <span>Total Klien Badan Hukum</span>
            <strong>{{ $totalClients }}</strong>
            <small>Seluruh klien yang terdaftar</small>
        </div>

        <div class="client-stat-card">
            <span>Klien Terbaru</span>
            <strong>{{ $newClients }}</strong>
            <small>Ditambahkan bulan ini</small>
        </div>

    </div>

    {{-- DAFTAR KLIEN --}}
    <div class="client-table-card">

        <div class="client-table-heading">
            <div>
                <h3>Daftar Klien Badan Hukum</h3>
                <p>Cari dan kelola data klien.</p>
            </div>
        </div>

        <div class="client-table-wrapper">

            <table class="client-table">

                <thead>
    <tr>
        <th>No</th>
        <th>Jenis Badan Hukum</th>
        <th>Nama Badan Hukum</th>
        <th>Alamat</th>
        <th>Kabupaten/Kota</th>
        <th>NPWP</th>
        <th>Kontak</th>
        <th>Aksi</th>
    </tr>
</thead>

                <tbody>

                    @forelse ($clients as $client)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

<td>{{ $client->jenis ?? '-' }}</td>
 
<td>
    <strong>{{ $client->nama ?? '-' }}</strong>  

                            <td>
                                {{ $client->jalan ?: '-' }}
                            </td>

                            <td>
                                {{ $client->regency?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $client->npwp ?: '-' }}
                            </td>

                            <td>
                                <div>
                                    {{ $client->no_telp ?: '-' }}
                                </div>

                                @if ($client->email)
                                    <small>
                                        {{ $client->email }}
                                    </small>
                                @endif
                            </td>

                            <td>
    <div class="client-actions">

        <a href="{{ route(
            'input-data.klien-badan-hukum.show',
            $client->id
        ) }}" class="client-action-detail">
            Detail
        </a>

        <a href="{{ route(
            'input-data.klien-badan-hukum.edit',
            $client->id
        ) }}" class="client-action-edit">
            Edit
        </a>

        <form
            action="{{ route(
                'input-data.klien-badan-hukum.destroy',
                $client->id
            ) }}"
            method="POST"
            data-confirm-delete
            data-item-name="{{ $client->nama }}"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="client-action-delete"
            >
                Hapus
            </button>
        </form>

    </div>
</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="client-empty">
                                Belum ada data klien badan hukum.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($clients->hasPages())
            <div style="margin-top:20px;">
                {{ $clients->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
