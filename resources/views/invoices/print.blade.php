<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $invoice->consecutive }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; color: #111827; }
        h1, h2 { margin: 0 0 10px; }
        .meta { margin-bottom: 16px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .totals { margin-top: 14px; font-size: 18px; font-weight: bold; }
        .qr { margin-top: 12px; }
        .actions { margin-top: 12px; }
        @media print { .actions { display:none; } }
    </style>
</head>
<body>
    <h1>Factura {{ $invoice->consecutive }}</h1>
    <p class="meta">Cliente: {{ $invoice->client?->name }} | Fecha: {{ $invoice->invoice_date?->format('Y-m-d H:i') }}</p>

    <table>
        <thead>
        <tr>
            <th>Descripcion</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Subtotal</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($invoice->items as $item)
            <tr>
                <td>{{ $item->product_description }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                <td>${{ number_format((float) $item->subtotal, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p class="totals">Total: ${{ number_format((float) $invoice->total, 2) }}</p>

    <div class="qr">
        {!! $qrSvg !!}
        <p style="font-size:12px; color:#4b5563;">{{ route('web.invoices.validate', $invoice->qr_hash) }}</p>
    </div>

    <div class="actions">
        <button onclick="window.print()">Imprimir</button>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
