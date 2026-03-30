<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Envio {{ $shipment->ticket_number }}</title>
    <style>
        @page {
            size: letter;
            margin: 12mm;
        }

        body {
            margin: 20px;
            font-family: Arial, sans-serif;
            color: #111827;
        }

        h1, h2 {
            margin: 0 0 10px;
        }

        .meta {
            margin-bottom: 16px;
            color: #4b5563;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        .totals {
            margin-top: 14px;
            font-size: 18px;
            font-weight: bold;
        }

        .actions {
            margin-top: 10px;
            display: flex;
            gap: 6px;
            justify-content: center;
        }

        .btn {
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111827;
            text-decoration: none;
            padding: 4px 8px;
            font-size: 12px;
            cursor: pointer;
        }

        @media print {
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <h1>Envio {{ $shipment->ticket_number }}</h1>
    <p class="meta">Fecha: {{ $shipment->sent_at?->format('Y-m-d H:i') }} | Cliente: {{ $shipment->client?->name ?: 'Sin cliente' }} | Registrado por: {{ $shipment->user?->name ?: 'Desconocido' }}</p>

    <table>
        <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Unidad</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($shipment->items as $item)
            <tr>
                <td>{{ $item->product_name_snapshot }}</td>
                <td>{{ number_format((float) $item->quantity, 2) }}</td>
                <td>{{ $item->quantity_type }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="totals">Total enviado: {{ number_format((float) $shipment->items->sum('quantity'), 2) }}</div>
    @if ($shipment->remarks)
        <p style="margin-top: 10px;"><strong>Observaciones:</strong> {{ $shipment->remarks }}</p>
    @endif

    <div style="margin-top: 14px; color: #4b5563; font-size: 12px;">
        Impreso: {{ now()->format('Y-m-d H:i:s') }}
    </div>

    <div class="actions">
        <button class="btn" onclick="window.print()">Imprimir</button>
        <a class="btn" href="{{ route('web.shipments.show', $shipment) }}">Volver</a>
    </div>

<script>
    window.addEventListener('load', () => {
        window.print();
    });
</script>
</body>
</html>
