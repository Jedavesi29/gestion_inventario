@extends('layouts.app')

@section('title', 'Facturacion')

@section('content')
    <div class="page-head">
        <div>
            <h1>Facturacion</h1>
            <p class="muted">Administra facturas, imprime y valida autenticidad con QR.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('web.invoices.create') }}">Generar factura</a>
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
            <input id="invoicesSearchBox" type="text" placeholder="Buscar por consecutivo, cliente..." style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; flex: 1; max-width: 300px;">
        </div>

        <div class="table-wrap table-responsive">
            <table id="invoicesTable" class="table table-striped dt-responsive nowrap">
                <thead>
                <tr>
                    <th>Consecutivo</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td data-label="Consecutivo">{{ $invoice->consecutive }}</td>
                        <td data-label="Cliente">{{ $invoice->client?->name ?: 'Sin cliente' }}</td>
                        <td data-label="Fecha">{{ $invoice->invoice_date?->format('Y-m-d H:i') }}</td>
                        <td data-label="Total">${{ number_format((float) $invoice->total, 2) }}</td>
                        <td data-label="Acciones">
                            <div class="actions">
                                <a class="btn btn-secondary" href="{{ route('web.invoices.show', $invoice) }}">Ver</a>
                                <a class="btn btn-primary" href="{{ route('web.invoices.print', $invoice) }}" target="_blank" rel="noopener">Imprimir</a>
                                <form method="POST" action="{{ route('web.invoices.destroy', $invoice) }}" onsubmit="return confirm('Seguro que deseas eliminar esta factura?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No hay facturas registradas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = $('#invoicesTable').DataTable({
            language: {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
            },
            pageLength: 25,
            order: [[2, 'desc']],
            columnDefs: [
                { orderable: false, targets: 4 }
            ]
        });

        // Custom search filter for date range
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'invoicesTable') return true;

            const fromDateInput = document.getElementById('filterFromDate').value;
            const toDateInput = document.getElementById('filterToDate').value;

            if (!fromDateInput && !toDateInput) {
                return true;
            }

            const dateCell = data[2]; // Fecha column (index 2)
            if (!dateCell) return false;

            const cellDate = new Date(dateCell.split(' ')[0]);

            if (fromDateInput) {
                const fromDate = new Date(fromDateInput);
                if (cellDate < fromDate) return false;
            }

            if (toDateInput) {
                const toDate = new Date(toDateInput);
                toDate.setDate(toDate.getDate() + 1);
                if (cellDate >= toDate) return false;
            }

            return true;
        });

        document.getElementById('filterDateBtn').addEventListener('click', function() {
            table.draw();
        });

        document.getElementById('clearDateFilterBtn').addEventListener('click', function() {
            document.getElementById('filterFromDate').value = '';
            document.getElementById('filterToDate').value = '';
            document.getElementById('invoicesSearchBox').value = '';
            table.search('').draw();
        });

        document.getElementById('invoicesSearchBox').addEventListener('keyup', function() {
            table.search(this.value).draw();
        });
    });
</script>
@endpush
