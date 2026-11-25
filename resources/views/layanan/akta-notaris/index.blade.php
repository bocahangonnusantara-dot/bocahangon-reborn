
@extends('layouts.app')

@section('page-title', 'Layanan')

@section('content')
<div class="layanan-page">

    <div class="layanan-header">
        <a href="{{ route('layanan') }}">
            ← Kembali ke Master Layanan
        </a>

        <h1>Akta Notaris</h1>
        <p>
            Daftar kategori akta dan layanan
            kenotariatan yang tersedia.
        </p>
    </div>

    <div class="layanan-grid">

        <a href="{{ url('/layanan/akta-notaris/badan-hukum') }}"
           class="layanan-card">
            <div class="layanan-icon">🏢</div>
            <h3>Badan Hukum</h3>
            <p>PT, Yayasan, Perkumpulan, Koperasi, dan badan hukum lainnya.</p>
        </a>

        <a href="{{ url('/layanan/akta-notaris/badan-usaha') }}"
           class="layanan-card">
            <div class="layanan-icon">🏬</div>
            <h3>Badan Usaha</h3>
            <p>CV, Firma, Persekutuan Perdata, dan usaha lainnya.</p>
        </a>

        
{{-- 3. AKTA PERJANJIAN --}}
<a href="{{ route('layanan.akta-notaris.akta-perjanjian') }}"
   class="layanan-card">

    <div class="layanan-icon">📄</div>

    <h3>Akta Perjanjian</h3>

    <p>
        Perjanjian kerja sama, sewa-menyewa,
        utang piutang, dan perjanjian lainnya.
    </p>

</a>


        
{{-- 4. AKAD SYARIAH --}}
<a href="{{ route('layanan.akta-notaris.akad-syariah') }}"
   class="layanan-card">

    <div class="layanan-icon">🤝</div>

    <h3>Akad Syariah</h3>

    <p>
        Akad Murabahah, Musyarakah, Mudharabah,
        Ijarah, dan akad syariah lainnya.
    </p>

</a>


        
{{-- 5. AKTA PERTANAHAN DAN PROPERTI --}}
<a href="{{ route('layanan.akta-notaris.akta-pertanahan-properti') }}"
   class="layanan-card">

    <div class="layanan-icon">🏠</div>

    <h3>Akta Pertanahan dan Properti</h3>

    <p>
        PPJB, pelepasan hak, dan perjanjian
        terkait tanah atau bangunan.
    </p>

</a>


       
{{-- 6. AKTA KELUARGA DAN WARIS --}}
<a href="{{ route('layanan.akta-notaris.akta-keluarga-waris') }}"
   class="layanan-card">

    <div class="layanan-icon">👨‍👩‍👧‍👦</div>

    <h3>Akta Keluarga dan Waris</h3>

    <p>
        Perjanjian perkawinan, wasiat,
        dan akta terkait keluarga atau waris.
    </p>

</a>


       
{{-- 7. KUASA DAN PERNYATAAN --}}
<a href="{{ route('layanan.akta-notaris.kuasa-pernyataan') }}"
   class="layanan-card">

    <div class="layanan-icon">📜</div>

    <h3>Kuasa dan Pernyataan</h3>

    <p>
        Akta kuasa, pernyataan, pengakuan,
        dan akta terkait lainnya.
    </p>

</a>


       
{{-- 8. LEGALISASI DAN WAARMERKING --}}
<a href="{{ route('layanan.akta-notaris.legalisasi-waarmerking') }}"
   class="layanan-card">

    <div class="layanan-icon">✍️</div>

    <h3>Legalisasi dan Waarmerking</h3>

    <p>
        Pengesahan tanda tangan dan pembukuan
        surat di bawah tangan.
    </p>

</a>


       
{{-- 9. LAYANAN NOTARIS LAINNYA --}}
<a href="{{ route('layanan.akta-notaris.layanan-lainnya') }}"
   class="layanan-card">

    <div class="layanan-icon">📚</div>

    <h3>Layanan Notaris Lainnya</h3>

    <p>
        Layanan kenotariatan lainnya
        sesuai kewenangan Notaris.
    </p>

</a>


    </div>

</div>
@endsection
