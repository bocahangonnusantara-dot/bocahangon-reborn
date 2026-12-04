@extends('layouts.app')

@section('page-title', 'Detail '.$judul)

@section('content')

@php
    $rupiah = function ($n) {
        $bagian = explode('.', (string) $n);

        return 'Rp '.preg_replace(
            '/\B(?=(\d{3})+(?!\d))/',
            '.',
            $bagian[0]
        ).(
            isset($bagian[1]) &&
            trim($bagian[1], '0') !== ''
                ? ','.$bagian[1]
                : ''
        );
    };

    $totalDebit = $trx->jurnal()->sum('debit');
    $totalKredit = $trx->jurnal()->sum('kredit');

    $seimbang = bccomp(
        (string) $totalDebit,
        (string) $totalKredit,
        2
    ) === 0 && bccomp(
        (string) $totalDebit,
        '0',
        2
    ) > 0;
@endphp

<div class="transaksi-page trx-detail-page">

    <div class="transaksi-header">

        <div>
            <div class="transaksi-breadcrumb">
                Pembukuan / Transaksi / {{ $judul }}
            </div>

            <h1>{{ $trx->nomor_transaksi }}</h1>
            <p>Detail {{ $judul }}</p>
        </div>

        <a class="transaksi-btn-kembali"
           href="{{ route($basis) }}">
            &larr; Kembali
        </a>

    </div>

@if($errors->any())<div role="alert" class="trx-batal-error">{{ $errors->first() }}</div>@endif
    <div class="trx-batal-actions">
    @if($trx->status === 'aktif' && !$trx->transaksi_asal_id && $trx->sumber_pencatatan === 'manual' && $trx->jenis_transaksi !== 'modal_awal')
<form method="POST" action="{{ route($basis.'.batalkan', $trx->id) }}" class="trx-batal-form">
    @csrf
    <input type="hidden" name="alasan">
    <button type="submit" class="trx-btn-batal">Batalkan</button>
</form>
@endif
    @if($trx->transaksi_asal_id)
        <a href="{{ route($basis.'.show', $trx->transaksi_asal_id) }}">Lihat transaksi asli</a>
    @else
        @foreach($trx->transaksiPembalik as $pembalik)
            <a href="{{ route($basis.'.show', $pembalik->id) }}">Jurnal pembalik: {{ $pembalik->nomor_transaksi }}</a>
        @endforeach
    @endif
    </div>
    @if(session('success'))

        <div class="transaksi-notifikasi-sukses"
             role="status">
            {{ session('success') }}
        </div>

    @endif

    <div class="transaksi-panel">

        <div class="transaksi-section-header">
            <h2>01. Identitas transaksi</h2>
        </div>

        <div class="trx-detail-identitas">

            @foreach([
                'Tanggal transaksi' => $trx->tanggal_transaksi->format('d-m-Y'),
                'Nama pihak' => $trx->nama_pihak,
                'Uraian' => $trx->uraian,
                'Nomor referensi' => $trx->nomor_referensi,
                'Keterangan' => $trx->keterangan,
                'Status' => $trx->transaksi_asal_id ? 'Jurnal pembalik' : ($trx->status === 'dibalik' ? 'Dibatalkan' : 'Aktif'),
                'Pengguna' => $trx->pengguna?->name
            ] as $label => $nilai)

                <div class="trx-detail-field">

                    <span>{{ $label }}</span>

                    <strong>{{ $nilai ?? '-' }}</strong>

                </div>

            @endforeach

        </div>

    </div>

    <div class="transaksi-panel">

        <div class="transaksi-section-header">
            <h2>02. Rincian jurnal</h2>
        </div>

        <div class="transaksi-table-wrapper">

            <table class="transaksi-table trx-detail-table">

                <colgroup>
                    <col style="width:6%">
                    <col style="width:14%">
                    <col style="width:40%">
                    <col style="width:20%">
                    <col style="width:20%">
                </colgroup>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode akun</th>
                        <th>Nama akun</th>
                        <th>Debit (Rp)</th>
                        <th>Kredit (Rp)</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($trx->jurnal as $j)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $j->akun->kode_akun }}</td>

                        <td>{{ $j->akun->nama_akun }}</td>

                        <td class="trx-detail-nominal">
                            {{ $rupiah($j->debit) }}
                        </td>

                        <td class="trx-detail-nominal">
                            {{ $rupiah($j->kredit) }}
                        </td>
                    </tr>

                    @endforeach

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>

                        <th class="trx-detail-nominal">
                            {{ $rupiah($totalDebit) }}
                        </th>

                        <th class="trx-detail-nominal">
                            {{ $rupiah($totalKredit) }}
                        </th>
                    </tr>
                </tfoot>

            </table>

        </div>

        <div class="trx-detail-ringkasan">

            <div>
                <span>Total Debit</span>
                <strong>{{ $rupiah($totalDebit) }}</strong>
            </div>

            <div>
                <span>Total Kredit</span>
                <strong>{{ $rupiah($totalKredit) }}</strong>
            </div>

            <div>
                <span>Status jurnal</span>
                <strong class="trx-detail-status">
                    {{ $seimbang ? 'Seimbang' : 'Tidak seimbang' }}
                </strong>
            </div>

        </div>

    </div>

    <div class="transaksi-panel">

        <div class="transaksi-section-header">
            <h2>03. Riwayat aktivitas</h2>
        </div>

        @foreach($trx->riwayat as $r)

            <div class="trx-detail-riwayat">

                <strong>
                    {{ $r->jenis_aktivitas === 'buat'
                        ? 'Pembuatan transaksi'
                        : ($r->jenis_aktivitas === 'batal' ? 'Pembatalan transaksi' : ($r->jenis_aktivitas === 'pembalik' ? 'Pembuatan jurnal pembalik' : ucfirst($r->jenis_aktivitas))) }}
                </strong>

                <span>
                    {{ $r->created_at->format('d-m-Y H:i:s') }}
                    &mdash;
                    {{ $r->nama_pengguna }}
                </span>
                @if($r->alasan)<div>Alasan: {{ $r->alasan }}</div>@endif

            </div>

        @endforeach

    </div>

</div>

@endsection