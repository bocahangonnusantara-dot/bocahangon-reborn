@extends('layouts.app')

@section('title', 'Akun Pembukuan')
@section('page-title', 'Akun')

@section('content')

<div class="page-header">
    <h1>Akun</h1>
    <p>
        Pengelolaan kelompok akun keuangan kantor Notaris & PPAT.
        Silakan pilih akun yang akan dikelola.
    </p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('pembukuan.akun.aset') }}" class="bpn-service-item">
        <span>Aset</span>
    </a>

    <a href="{{ route('pembukuan.akun.modal') }}" class="bpn-service-item">
        <span>Modal</span>
    </a>

    <a href="{{ route('pembukuan.akun.pemasukan') }}" class="bpn-service-item">
        <span>Pemasukan</span>
    </a>

    <a href="{{ route('pembukuan.akun.pengeluaran') }}" class="bpn-service-item">
        <span>Pengeluaran</span>
    </a>

    <a href="{{ route('pembukuan.akun.hutang') }}" class="bpn-service-item">
        <span>Hutang</span>
    </a>

    <a href="{{ route('pembukuan.akun.piutang') }}" class="bpn-service-item">
        <span>Piutang</span>
    </a>

</div>

@endsection