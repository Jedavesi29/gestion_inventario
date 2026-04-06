<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $invoice->consecutive }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { margin: 0 0 8px; }
        .meta { margin-bottom: 12px; color: #4b5563; }
        .company { width: 100%; margin-bottom: 16px; }
        .company td { border: none; padding: 0; vertical-align: top; }
        .company-logo { width: 110px; height: 110px; object-fit: contain; }
        .company-name { font-size: 18px; font-weight: bold; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
        .total { margin-top: 12px; font-size: 15px; font-weight: bold; }
        .qr { margin-top: 14px; }
        .qr svg { width: 140px; height: 140px; }
    </style>
</head>
<body>
    @if ($empresa)
        <table class="company">
            <tr>
                <td style="width: 120px;">
                    @if ($empresa->logo && file_exists(public_path($empresa->logo)))
                        <img class="company-logo" src="{{ public_path($empresa->logo) }}" alt="Logo empresa">
                    @endif
                </td>
                <td>
                    <div class="company-name">{{ $empresa->razon_social }}</div>
                    <div>NIT: {{ $empresa->nit }}</div>
                    <div>Propietario: {{ $empresa->nombre_propietario }}</div>
                    <div>Celular: {{ $empresa->celular }}</div>
                    <div>Correo: {{ $empresa->correo }}</div>
                </td>
            </tr>
        </table>
    @endif

    <h1>Factura {{ $invoice->consecutive }}</h1>
    <div class="meta">
        <div>Cliente: {{ $invoice->client?->name ?: 'Sin cliente' }}</div>
        <div>Telefono: {{ $invoice->client?->phone ?: 'No registrado' }}</div>
        <div>Correo: {{ $invoice->client?->email ?: 'No registrado' }}</div>
        <div>Fecha: {{ $invoice->invoice_date?->format('Y-m-d H:i') }}</div>
    </div>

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
