
@extends('layouts.app')

@section('title', 'Transaksi Pembukuan')
@section('page-title', 'Transaksi')

@section('content')

<div class="page-header">
    <h1>Transaksi</h1>
    <p>
        Pengelolaan seluruh aktivitas transaksi keuangan
        kantor Notaris & PPAT.
    </p>
</div>

<div class="transaksi-pembukuan">

    {{-- 01. PENERIMAAN --}}
    <div class="transaksi-section">

        <div class="transaksi-section-header">
            <h3>01. Penerimaan</h3>
            <p>
                Pencatatan penerimaan uang ke kas atau rekening bank kantor.
            </p>
        </div>

        <div class="bpn-service-grid">

            <a href="{{ route('pembukuan.transaksi.pemasukan') }}"
               class="bpn-service-item">
                <span>Pemasukan</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.penyetoran-piutang') }}"
               class="bpn-service-item">
                <span>Penerimaan Piutang</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.tambah-modal') }}"
               class="bpn-service-item">
                <span>Tambah Modal</span>
            </a>

        </div>

    </div>

    {{-- 02. PENGELUARAN --}}
    <div class="transaksi-section">

        <div class="transaksi-section-header">
            <h3>02. Pengeluaran</h3>
            <p>
                Pencatatan pembayaran dan pengeluaran dana kantor.
            </p>
        </div>

        <div class="bpn-service-grid">

            <a href="{{ route('pembukuan.transaksi.pengeluaran') }}"
               class="bpn-service-item">
                <span>Pengeluaran</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.pembayaran-hutang') }}"
               class="bpn-service-item">
                <span>Pembayaran Hutang</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.tarik-modal') }}"
               class="bpn-service-item">
                <span>Penarikan Modal</span>
            </a>

        </div>

    </div>

    {{-- 03. PENCATATAN DAN PENYESUAIAN --}}
    <div class="transaksi-section">

        <div class="transaksi-section-header">
            <h3>03. Pencatatan dan Penyesuaian</h3>
            <p>
                Pencatatan kewajiban, tagihan, saldo modal,
                dan penyesuaian pembukuan.
            </p>
        </div>

        <div class="bpn-service-grid">

            <a href="{{ route('pembukuan.transaksi.tambah-hutang') }}"
               class="bpn-service-item">
                <span>Tambah Hutang</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.tambah-piutang') }}"
               class="bpn-service-item">
                <span>Tambah Piutang</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.set-modal-awal') }}"
               class="bpn-service-item">
                <span>Set Modal Awal</span>
            </a>

            <a href="{{ route('pembukuan.transaksi.penyesuaian') }}"
               class="bpn-service-item">
                <span>Penyesuaian</span>
            </a>

        </div>

    </div>

</div>

@endsection
