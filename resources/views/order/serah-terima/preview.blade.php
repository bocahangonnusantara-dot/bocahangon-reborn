
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Serah Terima {{ $serahTerima->nomor_serah_terima }}
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="st-preview-page">

    {{-- =========================================
         01. TOOLBAR PREVIEW SERAH TERIMA
    ========================================= --}}

    <nav class="st-preview-toolbar">

        {{-- KEMBALI KE DETAIL --}}

        <a href="{{ route(
            'order.serah-terima.show',
            $serahTerima->id
        ) }}"
           class="st-preview-btn st-preview-btn-kembali">

            Kembali ke Detail Serah Terima

        </a>


        {{-- =========================================
             AKSI DOKUMEN
        ========================================= --}}

        <div class="st-preview-actions">

            {{-- UNDUH PDF --}}

           
<a href="{{ route(
    'order.serah-terima.pdf',
    $serahTerima->id
) }}"
   class="st-preview-btn st-preview-btn-pdf">

    Unduh PDF

</a>


           {{-- CETAK SERAH TERIMA --}}

<button
    type="button"
    class="st-preview-btn st-preview-btn-cetak"
    onclick="window.print()"
>

    Cetak Serah Terima

</button>

        </div>

    </nav>


    {{-- =========================================
         02. DOKUMEN SERAH TERIMA A4
    ========================================= --}}

    <main class="st-preview-paper">

        @include('order.serah-terima.dokumen')

    </main>
{{-- =========================================
     03. CETAK OTOMATIS
========================================= --}}

@if (request()->query('cetak') === '1')

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>

@endif
</body>

</html>
