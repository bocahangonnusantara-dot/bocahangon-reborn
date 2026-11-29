
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tanda Terima {{ $tandaTerima->nomor_tanda_terima }}
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="tt-preview-page">

    {{-- =========================================
         01. TOOLBAR PREVIEW TANDA TERIMA
    ========================================= --}}

    <nav class="tt-preview-toolbar">

        {{-- KEMBALI KE DETAIL --}}

        <a href="{{ route(
            'order.tanda-terima.show',
            $tandaTerima->id
        ) }}"
           class="tt-preview-btn tt-preview-btn-kembali">

            Kembali ke Detail Tanda Terima

        </a>


        {{-- =========================================
             AKSI DOKUMEN
        ========================================= --}}

        <div class="tt-preview-actions">

            {{-- UNDUH PDF --}}

           
<a href="{{ route(
    'order.tanda-terima.pdf',
    $tandaTerima->id
) }}"
   class="tt-preview-btn tt-preview-btn-pdf">

    Unduh PDF

</a>


           {{-- CETAK TANDA TERIMA --}}

<button
    type="button"
    class="tt-preview-btn tt-preview-btn-cetak"
    onclick="window.print()"
>

    Cetak Tanda Terima

</button>

        </div>

    </nav>


    {{-- =========================================
         02. DOKUMEN TANDA TERIMA A4
    ========================================= --}}

    <main class="tt-preview-paper">

        @include('order.tanda-terima.dokumen')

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
