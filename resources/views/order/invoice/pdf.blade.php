<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Invoice {{ $invoice->nomor_invoice }}</title>

    <style>
        {!! file_get_contents(resource_path('css/pages/order/invoice-preview.css')) !!}

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
    </style>

</head>

<body>

    @include('order.invoice.dokumen')

</body>

</html>