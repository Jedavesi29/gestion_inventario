@extends('layouts.app')

@section('title', 'Facturación Mes')

@section('content')
    <style>
        .invoice-overdue,
        .invoice-overdue:hover {
            background: #fee2e2 !important;
            color: #991b1b;
        }

        .invoice-paid,
        .invoice-paid:hover {
            background: #dcfce7 !important;
            color: #166534;
        }

        .payment-status-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 20;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(15, 23, 42, 0.45);
        }

        .payment-status-modal.is-open {
            display: flex;
        }

        .payment-status-modal-content {
            width: min(420px, 100%);
            background: #fff;
            border-radius: 12px;
            padding: 1.2rem;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
        }

        .invoice-actions {
            gap: 0.35rem;
            flex-wrap: nowrap;
            margin: 0;
        }

        .invoice-actions .btn {
            padding: 0.35rem 0.55rem;
            font-size: 0.82rem;
            white-space: nowrap;
        }

        .invoice-actions form {
            margin: 0;
        }

        @media (max-width: 900px) {
            .invoice-actions {
                width: auto !important;
                flex-wrap: wrap;
            }

            .invoice-actions .btn,
            .invoice-actions form,
            .invoice-actions form .btn {
                width: auto !important;
            }
        }
    </style>

    <div class="page-head">
        <div>
            <h1>Facturación Mes</h1>
            <p class="muted">Facturas registradas durante el mes actual.</p>
        </div>
        <div class="actions" style="margin:0;">
            <a class="btn btn-secondary" href="{{ route('web.invoices.history') }}">Historial completo</a>
            <a class="btn btn-primary" href="{{ route('web.invoices.create') }}">Generar factura</a>
        </div>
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
            <select id="paymentStatusFilter" style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit;">
                <option value="">Todos los estados</option>
                <option value="S">Pagadas</option>
                <option value="N">No pagadas</option>
            </select>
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
                    <th>Días transcurridos</th>
                    <th>Estado de pago</th>
                    <th>Fecha actualización</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($invoices as $invoice)
                    @php
                        $daysElapsed = $invoice->invoice_date && $invoice->invoice_date->isPast()
                            ? (int) round($invoice->invoice_date->diffInDays(now()))
                            : 0;
                        $paymentStatus = $invoice->payment_status ?: 'N';
                    @endphp
                    <tr class="{{ $paymentStatus === 'S' ? 'invoice-paid' : ($daysElapsed > 30 ? 'invoice-overdue' : '') }}">
                        <td data-label="Consecutivo">{{ $invoice->consecutive }}</td>
                        <td data-label="Cliente">{{ $invoice->client?->name ?: 'Sin cliente' }}</td>
                        <td data-label="Fecha">{{ $invoice->invoice_date?->format('Y-m-d H:i') }}</td>
                        <td data-label="Total">${{ number_format((float) $invoice->total, 2) }}</td>
                        <td data-label="Días transcurridos">
                            {{ $daysElapsed }} {{ $daysElapsed === 1 ? 'día' : 'días' }}
                            @if ($paymentStatus === 'N' && $daysElapsed > 30)
                                <strong>(Vencida)</strong>
                            @endif
                        </td>
                        <td data-label="Estado de pago">
                            {{ $paymentStatus === 'S' ? 'S - Pagada' : 'N - No pagada' }}
                        </td>
                        <td data-label="Fecha actualización">{{ $invoice->payment_status_updated_at?->format('Y-m-d H:i') ?: '-' }}</td>
                        <td data-label="Acciones">
                            <div class="actions invoice-actions">
                                <a class="btn btn-secondary" href="{{ route('web.invoices.show', $invoice) }}">Ver</a>
                                <a class="btn btn-primary" href="{{ route('web.invoices.print', $invoice) }}" target="_blank" rel="noopener">Imprimir</a>
                                <button
                                    class="btn btn-secondary payment-status-button"
                                    type="button"
                                    data-url="{{ route('web.invoices.payment-status', $invoice) }}"
                                    data-status="{{ $paymentStatus }}"
                                >
                                    Estado
                                </button>
                                <form method="POST" action="{{ route('web.invoices.destroy', $invoice) }}" onsubmit="return confirm('Seguro que deseas eliminar esta factura?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">No hay facturas registradas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div id="paymentStatusModal" class="payment-status-modal" role="dialog" aria-modal="true" aria-labelledby="paymentStatusModalTitle">
        <div class="payment-status-modal-content">
            <h2 id="paymentStatusModalTitle">Actualizar estado de pago</h2>
            <form id="paymentStatusForm" method="POST">
                @csrf
                @method('PATCH')
                <label for="paymentStatusSelect">Estado</label>
                <select id="paymentStatusSelect" name="payment_status" required>
                    <option value="S">S - Pagada</option>
                    <option value="N">N - No pagada</option>
                </select>
                <div class="actions">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                    <button id="closePaymentStatusModal" class="btn btn-secondary" type="button">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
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
                { orderable: false, targets: 7 }
            ]
        });

        // Custom search filter for date range
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'invoicesTable') return true;

            const fromDateInput = document.getElementById('filterFromDate').value;
            const toDateInput = document.getElementById('filterToDate').value;
            const paymentStatus = document.getElementById('paymentStatusFilter').value;

            if (!fromDateInput && !toDateInput && !paymentStatus) {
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

            if (paymentStatus && data[5].charAt(0) !== paymentStatus) return false;

            return true;
        });

        document.getElementById('filterDateBtn').addEventListener('click', function() {
            table.draw();
        });

        document.getElementById('clearDateFilterBtn').addEventListener('click', function() {
            document.getElementById('filterFromDate').value = '';
            document.getElementById('filterToDate').value = '';
            document.getElementById('paymentStatusFilter').value = '';
            document.getElementById('invoicesSearchBox').value = '';
            table.search('').draw();
        });

        document.getElementById('paymentStatusFilter').addEventListener('change', function() {
            table.draw();
        });

        document.getElementById('invoicesSearchBox').addEventListener('keyup', function() {
            table.search(this.value).draw();
        });

        const paymentStatusModal = document.getElementById('paymentStatusModal');
        const paymentStatusForm = document.getElementById('paymentStatusForm');
        const paymentStatusSelect = document.getElementById('paymentStatusSelect');

        document.querySelectorAll('.payment-status-button').forEach(function (button) {
            button.addEventListener('click', function () {
                paymentStatusForm.action = this.dataset.url;
                paymentStatusSelect.value = this.dataset.status;
                paymentStatusModal.classList.add('is-open');
            });
        });

        function closePaymentStatusModal() {
            paymentStatusModal.classList.remove('is-open');
        }

        document.getElementById('closePaymentStatusModal').addEventListener('click', closePaymentStatusModal);
        paymentStatusModal.addEventListener('click', function (event) {
            if (event.target === paymentStatusModal) closePaymentStatusModal();
        });
    });
</script>
@endpush
