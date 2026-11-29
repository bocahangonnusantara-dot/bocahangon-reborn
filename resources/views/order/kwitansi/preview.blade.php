<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Kwitansi {{ $kwitansi->nomor_kwitansi }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="kwitansi-preview-page">

    {{-- =========================================
         01. TOOLBAR PREVIEW KWITANSI
    ========================================= --}}

    <nav class="kwitansi-preview-toolbar">

        <a href="{{ route(
            'order.kwitansi.show',
            array_merge(
                ['kwitansiId' => $kwitansi->id],
                $parameterKembali ?? []
            )
        ) }}">

            Kembali ke Detail Kwitansi

        </a>

        <div class="kwitansi-preview-actions">

            <a href="{{ route(
                'order.kwitansi.pdf',
                $kwitansi->id
            ) }}">

                Unduh PDF

            </a>

            <button
                type="button"
                class="kwitansi-preview-btn-cetak"
                onclick="window.print()"
            >

                Cetak Kwitansi

            </button>

        </div>

    </nav>


    {{-- =========================================
         02. DOKUMEN KWITANSI A4
    ========================================= --}}

    <main class="kwitansi-preview-paper">

        @include('order.kwitansi.dokumen')

        </main>

    {{-- CETAK OTOMATIS --}}

    @if (request()->query('cetak') === '1')

        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>

    @endif

</body>

</html>