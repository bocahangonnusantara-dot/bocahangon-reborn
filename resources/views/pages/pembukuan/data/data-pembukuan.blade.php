@extends('layouts.app')

@section('title', 'Data Pembukuan')
@section('page-title', 'Data')

@section('content')

<div class="page-header">
    <h1>Data</h1>
    <p>
        Pengelolaan data hutang dan piutang kantor Notaris & PPAT.
        Silakan pilih data yang akan dikelola.
    </p>
</div>

<div class="bpn-service-grid">

    <a href="{{ route('pembukuan.data.hutang') }}" class="bpn-service-item">
        <span>Data Hutang</span>
    </a>

    <a href="{{ route('pembukuan.data.piutang') }}" class="bpn-service-item">
        <span>Data Piutang</span>
    </a>

</div>

@endsection