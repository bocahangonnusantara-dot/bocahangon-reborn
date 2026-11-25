
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')

<div class="layanan-page bpn-page">

    {{-- HEADER --}}
    <div class="layanan-header">

        <a href="{{ url('/layanan/instansi') }}">
            ← Kembali ke Instansi
        </a>

        <h1>Badan Pertanahan Nasional (BPN)</h1>

        <p>
            Daftar layanan pertanahan pada
            Badan Pertanahan Nasional.
        </p>

    </div>

    
    {{-- JUMLAH LAYANAN --}}
    <div class="bpn-toolbar">

        <div class="bpn-count">
            Total Layanan:
            <strong>{{ $layananBPN->count() }}</strong>
        </div>

        <div class="bpn-search">
            <input
                type="text"
                id="cariLayananBPN"
                placeholder="Cari layanan BPN..."
                oninput="filterLayananBPN()"
            >
        </div>

    </div>

    {{-- GRID LAYANAN --}}
    <div class="layanan-grid bpn-grid"
         id="daftarLayananBPN">

        @foreach($layananBPN as $item)

            <div class="layanan-card bpn-card">

               

                <div class="bpn-card-content">

                    <div class="layanan-icon">
                        📄
                    </div>

                    <h3>{{ $item->nama }}</h3>

                </div>

            </div>

        @endforeach

    </div>

    <p id="bpnTidakDitemukan"
       class="bpn-empty"
       hidden>
        Layanan BPN tidak ditemukan.
    </p>

</div>

<script>
function filterLayananBPN() {
    const input = document.getElementById('cariLayananBPN');
    const keyword = input.value.toLowerCase().trim();

    const cards = document.querySelectorAll('.bpn-card');
    let ditemukan = 0;

    cards.forEach(card => {
        const nama = card.querySelector('h3')
            .textContent.toLowerCase();

        const cocok = nama.includes(keyword);

        card.hidden = !cocok;

        if (cocok) ditemukan++;
    });

    document.getElementById('bpnTidakDitemukan')
        .hidden = ditemukan > 0;
}
</script>

</div>

@endsection
