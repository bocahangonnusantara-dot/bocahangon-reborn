
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Serah Terima {{ $serahTerima->nomor_serah_terima }}
    </title>


    {{-- =========================================
         01. SIAPKAN CSS STANDAR DOKUMEN
    ========================================= --}}

    @php

        $cssPreview = file_get_contents(
            resource_path(
                'css/pages/order/serah-terima-preview.css'
            )
        );

        $cssPreview = preg_replace(
            '/@page\s+serah-terima-document\s*\{[^}]*\}/i',
            '',
            $cssPreview
        );

    @endphp


    {{-- =========================================
         02. CSS STANDAR DOKUMEN
    ========================================= --}}

    <style>

        {!! $cssPreview !!}

    </style>


    {{-- =========================================
         03. CSS KHUSUS DOMPDF
    ========================================= --}}

    <style>

        {!! file_get_contents(resource_path(
            'css/pages/order/serah-terima-pdf.css'
        )) !!}

    </style>

</head>


<body class="st-pdf-page">

    {{-- =========================================
         04. TEMPLATE UTAMA DOKUMEN SERAH TERIMA
    ========================================= --}}

    @include('order.serah-terima.dokumen')

</body>

</html>
