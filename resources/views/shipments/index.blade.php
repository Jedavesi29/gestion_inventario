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
        <div style="margin-bottom: 1.2rem; display: flex; gap: 0.6rem; align-items: end; flex-wrap: wrap;">
            <div>
                <label for="filterFromDate" style="display: block; margin-bottom: 0.25rem; font-size: 0.88rem; font-weight: 700;">Desde</label>
                <input id="filterFromDate" type="date" style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit;">
            </div>
            <div>
                <label for="filterToDate" style="display: block; margin-bottom: 0.25rem; font-size: 0.88rem; font-weight: 700;">Hasta</label>
                <input id="filterToDate" type="date" style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit;">
            </div>
            <button id="filterDateBtn" class="btn btn-primary">Filtrar</button>
            <button id="clearDateFilterBtn" class="btn btn-secondary">Limpiar</button>
            <input id="shipmentsSearchBox" type="text" placeholder="Buscar por ticket, cliente o usuario..." style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; flex: 1; max-width: 300px;">
        </div>

        <div class="table-wrap table-responsive">
        <table id="shipmentsTable" class="table table-striped dt-responsive nowrap">
            <thead>
            <tr>
                <th>Ticket</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Items</th>
                <th>Usuario</th>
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
                    <td data-label="Usuario">{{ $shipment->user?->name ?: '-' }}</td>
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
                <tr><td colspan="6" class="muted">No hay envios registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = $('#shipmentsTable').DataTable({
            language: {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
            },
            pageLength: 25,
            order: [[2, 'desc']],
            columnDefs: [
                { orderable: false, targets: 5 }
            ]
        });

        // Custom search filter for date range
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            const fromDateInput = document.getElementById('filterFromDate').value;
            const toDateInput = document.getElementById('filterToDate').value;

            if (!fromDateInput && !toDateInput) {
                return true; // No filter applied
            }

            const dateCell = data[2]; // Fecha column (index 2)
            if (!dateCell) return false;

            // Parse date from "YYYY-MM-DD HH:mm" format
            const cellDate = new Date(dateCell.split(' ')[0]);

            // Check from date
            if (fromDateInput) {
                const fromDate = new Date(fromDateInput);
                if (cellDate < fromDate) {
                    return false;
                }
            }

            // Check to date (inclusive, so we add 1 day for comparison)
            if (toDateInput) {
                const toDate = new Date(toDateInput);
                toDate.setDate(toDate.getDate() + 1);
                if (cellDate >= toDate) {
                    return false;
                }
            }

            return true;
        });

        // Filter button click
        document.getElementById('filterDateBtn').addEventListener('click', function() {
            table.draw();
        });

        // Clear filter button click
        document.getElementById('clearDateFilterBtn').addEventListener('click', function() {
            document.getElementById('filterFromDate').value = '';
            document.getElementById('filterToDate').value = '';
            document.getElementById('shipmentsSearchBox').value = '';
            table.search('').draw();
        });

        // Text search input
        document.getElementById('shipmentsSearchBox').addEventListener('keyup', function() {
            table.search(this.value).draw();
        });
    });
</script>
@endpush
