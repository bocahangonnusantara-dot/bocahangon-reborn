@extends('layouts.app')

@section('title', 'Buku Daftar Akta Notaris')
@section('page-title', 'Buku Daftar Akta Notaris')

@section('content')

<div class="page-header">
    <h1>Buku Daftar Akta Notaris</h1>
    <p>Buku register pencatatan akta Notaris.</p>
</div>

<div class="buku-akta-container">

    <div class="buku-akta-toolbar">
        <button type="button" onclick="window.print()">
            <i class="fas fa-print"></i>
            Cetak Buku Daftar Akta
        </button>
    </div>

    <div class="buku-akta-kertas">

        <h2>BUKU DAFTAR AKTA NOTARIS</h2>

        <table class="tabel-buku-akta">

            <colgroup>
                <col style="width:10%">
                <col style="width:12%">
                <col style="width:15%">
                <col style="width:28%">
                <col style="width:35%">
            </colgroup>

            <thead>
                <tr>
                    <th>Nomor<br>Urut</th>
                    <th>Nomor<br>Bulanan</th>
                    <th>Tanggal<br>Akta</th>
                    <th>Sifat Surat</th>
                    <th>
                        Nama Penghadap<br>
                        dan atau yang diwakili/kuasa
                    </th>
                </tr>
            </thead>

            <tbody id="daftar-akta-body">
                {{-- Data akta nantinya ditampilkan di sini --}}
            </tbody>

        </table>

    </div>

</div>

@endsection