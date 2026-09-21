@extends('layouts.app')

@section('title', 'Cliente')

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

    <h1>{{ $client->name }}</h1>
    <p class="muted">Balance actual: <strong>${{ number_format($balance, 2) }}</strong></p>

    <section class="grid grid-2" style="margin-top:1rem;">
        <article class="card">
            <h2>Ficha del cliente</h2>
            <p><strong>Telefono:</strong> {{ $client->phone ?: '-' }}</p>
            <p><strong>Email:</strong> {{ $client->email ?: '-' }}</p>
            <p><strong>Direccion:</strong> {{ $client->address ?: '-' }}</p>
            <p><strong>Notas:</strong> {{ $client->notes ?: '-' }}</p>
        </article>

        <article class="card">
            <h2>Registrar movimiento</h2>
            <form method="POST" action="{{ route('web.clients.notes.store', $client->id) }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label>Tipo</label>
                        <select name="type" required>
                            <option value="">Seleccionar</option>
                            <option value="PAGO" @selected(old('type') === 'PAGO')>Pago</option>
                            <option value="CREDITO" @selected(old('type') === 'CREDITO')>Credito</option>
                        </select>
                    </div>
                    <div>
                        <label>Valor</label>
                        <input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required>
                    </div>
                    <div>
                        <label>Fecha</label>
                        <input type="date" name="movement_date" value="{{ old('movement_date', now()->toDateString()) }}" required>
                    </div>
                    <div style="grid-column:1/-1;">
                        <label>Descripcion</label>
                        <textarea name="description" rows="3" required>{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="actions">
                    <button class="btn btn-primary" type="submit">Agregar</button>
                </div>
            </form>
        </article>
    </section>

    <section class="grid grid-2" style="margin-top:1rem; align-items:start;">
        <article class="card">
            <h2>Historial de movimientos</h2>
            <div class="table-wrap table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Descripcion</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($client->movementNotes as $note)
                            <tr>
                                <td data-label="Fecha">{{ $note->movement_date?->format('Y-m-d') }}</td>
                                <td data-label="Tipo">
                                    <span class="tag {{ $note->type === 'CREDITO' ? 'credit' : 'payment' }}">{{ $note->type }}</span>
                                </td>
                                <td data-label="Descripcion">{{ $note->description }}</td>
                                <td data-label="Valor">${{ number_format((float) $note->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="muted">No hay movimientos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="card">
            <h2>Facturas del cliente</h2>
            <div class="table-wrap table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Consecutivo</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Días transcurridos</th>
                            <th>Estado de pago</th>
                            <th>Fecha actualización</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($client->invoices as $invoice)
                            @php
                                $daysElapsed = $invoice->invoice_date && $invoice->invoice_date->isPast()
                                    ? (int) round($invoice->invoice_date->diffInDays(now()))
                                    : 0;
                                $paymentStatus = $invoice->payment_status ?: 'N';
                            @endphp
                            <tr class="{{ $paymentStatus === 'S' ? 'invoice-paid' : ($daysElapsed > 30 ? 'invoice-overdue' : '') }}">
                                <td data-label="Consecutivo">{{ $invoice->consecutive }}</td>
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
                                        <button
                                            class="btn btn-secondary payment-status-button"
                                            type="button"
                                            data-url="{{ route('web.invoices.payment-status', $invoice) }}"
                                            data-status="{{ $paymentStatus }}"
                                        >
                                            Estado
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="muted">No hay facturas asociadas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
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
    document.addEventListener('DOMContentLoaded', function () {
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
