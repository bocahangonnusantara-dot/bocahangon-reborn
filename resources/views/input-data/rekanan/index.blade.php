
@extends('layouts.app')

@section('content')
<div class="client-page">

    <div class="client-header">
        <div>
            <a href="{{ route('input-data') }}"
               class="client-back">
                ← Kembali ke Input Data
            </a>

            <h2>Rekanan</h2>
            <p>
                Pengelolaan data rekanan Notaris & PPAT
                serta Bank / Lembaga Keuangan.
            </p>
        </div>
    </div>

    <div class="rekanan-dashboard-grid">

        <a href="{{ route('input-data.rekanan-notaris-ppat') }}"
           class="rekanan-dashboard-card">

            <div class="rekanan-dashboard-icon">
                ⚖️
            </div>

            <h3>Notaris & PPAT</h3>

            <p>
                Kelola identitas, wilayah kerja,
                SK pengangkatan, alamat, dan
                informasi kontak rekanan.
            </p>

            <span>Lihat Daftar Rekanan →</span>
        </a>

        <a href="{{ route('input-data.rekanan-bank') }}"
           class="rekanan-dashboard-card">

            <div class="rekanan-dashboard-icon">
                🏦
            </div>

            <h3>Bank / Lembaga Keuangan</h3>

            <p>
                Kelola identitas, akta pendirian,
                SK, riwayat perubahan, alamat,
                dan Contact Person.
            </p>

            <span>Lihat Daftar Rekanan →</span>
        </a>

    </div>

</div>
@endsection
