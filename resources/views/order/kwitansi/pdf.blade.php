<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Kwitansi {{ $kwitansi->nomor_kwitansi }}</title>

    <style>
        {!! file_get_contents(resource_path('css/pages/order/kwitansi-preview.css')) !!}
    </style>

</head>

<body class="kwitansi-pdf-page">

    @include('order.kwitansi.dokumen')

</body>

</html>