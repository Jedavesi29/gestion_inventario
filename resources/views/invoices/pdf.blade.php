<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $invoice->consecutive }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { margin: 0 0 8px; }
        .meta { margin-bottom: 12px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
        .total { margin-top: 12px; font-size: 15px; font-weight: bold; }
        .qr { margin-top: 14px; }
        .qr svg { width: 140px; height: 140px; }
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

    <p class="total">Total: ${{ number_format((float) $invoice->total, 2) }}</p>

    <div class="qr">
        {!! $qrSvg !!}
        <p>{{ route('web.invoices.validate', $invoice->qr_hash) }}</p>
    </div>
</body>
</html>
