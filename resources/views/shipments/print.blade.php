<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket {{ $shipment->ticket_number }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 3mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Courier New", Courier, monospace;
            font-size: 12px;
            color: #000;
            width: 74mm;
        }

        .ticket {
            width: 100%;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        .meta p,
        .footer p {
            margin: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 2px 0;
            text-align: left;
            vertical-align: top;
            word-break: break-word;
        }

        th:nth-child(2),
        td:nth-child(2),
        th:nth-child(3),
        td:nth-child(3) {
            text-align: right;
            white-space: nowrap;
        }

        .actions {
            margin-top: 10px;
            display: flex;
            gap: 6px;
            justify-content: center;
        }

        .btn {
            border: 1px solid #111;
            background: #fff;
            color: #111;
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
<div class="ticket">
    <div class="center">
        <strong>GESTION INVENTARIO</strong>
        <p>Ticket de envio</p>
    </div>

    <div class="line"></div>

    <div class="meta">
        <p><strong>Ticket:</strong> {{ $shipment->ticket_number }}</p>
        <p><strong>Fecha:</strong> {{ $shipment->sent_at?->format('Y-m-d H:i') }}</p>
        <p><strong>Cliente:</strong> {{ $shipment->client?->name ?: 'Sin cliente' }}</p>
    </div>

    <div class="line"></div>

    <table>
        <thead>
        <tr>
            <th>Producto</th>
            <th>Cant.</th>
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

    <div class="line"></div>

    <div class="meta">
        <p><strong>Productos:</strong> {{ $shipment->total_items }}</p>
        <p><strong>Total enviado:</strong> {{ number_format((float) $shipment->items->sum('quantity'), 2) }}</p>
        @if ($shipment->remarks)
            <p><strong>Obs.:</strong> {{ $shipment->remarks }}</p>
        @endif
    </div>

    <div class="line"></div>

    <div class="footer center">
        <p>Gracias por su gestion</p>
        <p>{{ now()->format('Y-m-d H:i:s') }}</p>
    </div>

    <div class="actions">
        <button class="btn" onclick="window.print()">Imprimir</button>
        <a class="btn" href="{{ route('web.shipments.show', $shipment) }}">Volver</a>
    </div>
</div>

<script>
    window.addEventListener('load', () => {
        window.print();
    });
</script>
</body>
</html>
