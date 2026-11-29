
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Tanda Terima {{ $tandaTerima->nomor_tanda_terima }}
    </title>


    {{-- =========================================
         01. SIAPKAN CSS STANDAR DOKUMEN
    ========================================= --}}

    @php

        $cssPreview = file_get_contents(
            resource_path(
                'css/pages/order/tanda-terima-preview.css'
            )
        );

        $cssPreview = preg_replace(
            '/@page\s+tanda-terima-document\s*\{[^}]*\}/i',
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
            'css/pages/order/tanda-terima-pdf.css'
        )) !!}

    </style>

</head>


<body class="tt-pdf-page">

    {{-- =========================================
         04. TEMPLATE UTAMA DOKUMEN TANDA TERIMA
    ========================================= --}}

    @include('order.tanda-terima.dokumen')

</body>

</html>
