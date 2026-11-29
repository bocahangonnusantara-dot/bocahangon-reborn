<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->nomor_invoice }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="invoice-preview-page">
    <nav class="invoice-preview-toolbar">

    <a href="{{ route('order.invoice.show', $invoice->id) }}">
        Kembali ke Detail Invoice
    </a>

    <div class="invoice-preview-actions">

        <a href="{{ route('order.invoice.pdf', $invoice->id) }}">
            Unduh PDF
        </a>

        <button
            type="button"
            class="invoice-preview-btn-cetak"
            onclick="window.print()"
        >
            Cetak Invoice
        </button>

    </div>

</nav>
    <main class="invoice-preview-paper">
        @include('order.invoice.dokumen')
    </main>
</body>
</html>
