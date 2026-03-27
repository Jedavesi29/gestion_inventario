@extends('layouts.app')

@section('title', 'Envios y tickets')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tickets de envio</h1>
            <p class="muted">Historial de salidas de inventario y trazabilidad por ticket.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('web.shipments.create') }}">Nuevo envio</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="table-wrap table-responsive">
        <table>
            <thead>
            <tr>
                <th>Ticket</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Items</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($shipments as $shipment)
                <tr>
                    <td data-label="Ticket">{{ $shipment->ticket_number }}</td>
                    <td data-label="Cliente">{{ $shipment->client?->name ?: 'Sin cliente' }}</td>
                    <td data-label="Fecha">{{ $shipment->sent_at?->format('Y-m-d H:i') }}</td>
                    <td data-label="Items">{{ $shipment->total_items }}</td>
                    <td data-label="Acciones">
                        <a class="btn btn-secondary" href="{{ route('web.shipments.show', $shipment) }}">Ver ticket</a>
                        <a class="btn btn-primary" href="{{ route('web.shipments.print', $shipment) }}" target="_blank" rel="noopener">Imprimir</a>
                        @if (auth()->user()?->isAdmin())
                            <form method="POST" action="{{ route('web.shipments.destroy', $shipment) }}" style="display:inline;" onsubmit="return confirm('Se eliminara este envio y se devolveran las cantidades al inventario. Deseas continuar?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No hay envios registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @include('partials.pagination', ['paginator' => $shipments])
    </section>
@endsection
