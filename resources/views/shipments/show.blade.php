@extends('layouts.app')

@section('title', 'Ticket de envio')

@section('content')
    <h1>Ticket {{ $shipment->ticket_number }}</h1>
    <p class="muted">Fecha: {{ $shipment->sent_at?->format('Y-m-d H:i') }} | Cliente: {{ $shipment->client?->name ?: 'Sin cliente' }} | Registrado por: {{ $shipment->user?->name ?: 'Desconocido' }}</p>

    <section class="card" style="margin-top:1rem;">
        <h2>Detalle del envio</h2>
        <div class="table-wrap table-responsive">
        <table>
            <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Unidad</th>
                <th>Stock antes</th>
                <th>Stock despues</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($shipment->items as $item)
                <tr>
                    <td data-label="Producto">{{ $item->product_name_snapshot }}</td>
                    <td data-label="Cantidad">{{ $item->quantity }}</td>
                    <td data-label="Unidad">{{ $item->quantity_type }}</td>
                    <td data-label="Stock antes">{{ $item->stock_before }}</td>
                    <td data-label="Stock despues">{{ $item->stock_after }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>

        @if ($shipment->remarks)
            <p style="margin-top:1rem;"><strong>Observaciones:</strong> {{ $shipment->remarks }}</p>
        @endif

        <div class="actions" style="margin-top:1rem;">
            <a class="btn btn-secondary" href="{{ route('web.shipments.index') }}">Volver a tickets</a>
            <a class="btn btn-primary" href="{{ route('web.shipments.print', $shipment) }}" target="_blank" rel="noopener">Imprimir</a>
            <a class="btn btn-primary" href="{{ route('web.shipments.create') }}">Nuevo envio</a>
        </div>
    </section>
@endsection
