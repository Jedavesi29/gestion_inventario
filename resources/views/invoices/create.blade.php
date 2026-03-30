@extends('layouts.app')

@section('title', 'Crear factura')

@section('content')
    <div class="page-head">
        <div>
            <h1>Nueva factura</h1>
            <p class="muted">Selecciona cliente, agrega productos y genera la factura con QR.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('web.invoices.index') }}">Volver</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <form method="POST" action="{{ route('web.invoices.store') }}" id="invoiceForm">
            @csrf
            <div class="grid grid-2">
                <div>
                    <label for="client_id">Cliente</label>
                    <select name="client_id" id="client_id" required>
                        <option value="">Selecciona un cliente...</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="invoice_date">Fecha</label>
                    <input type="datetime-local" name="invoice_date" id="invoice_date" value="{{ old('invoice_date', now()->format('Y-m-d\\TH:i')) }}">
                </div>
            </div>

            <hr style="margin:1rem 0;border:none;border-top:1px solid #e5e7eb;">

            <div class="grid" style="grid-template-columns: 2fr 1fr 1fr auto; gap:0.7rem; align-items:end;">
                <div>
                    <label for="productPicker">Producto</label>
                    <select id="productPicker">
                        <option value="">Selecciona un producto...</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-name="{{ $product->name }}" data-type="{{ $product->quantity_type }}">
                                {{ $product->name }} ({{ $product->quantity_type }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="productQty">Cantidad</label>
                    <input type="number" id="productQty" min="0.01" step="0.01" placeholder="0.00">
                </div>
                <div>
                    <label for="productPrice">Precio unitario</label>
                    <input type="number" id="productPrice" min="0" step="0.01" placeholder="0.00">
                </div>
                <button type="button" id="addProductBtn" class="btn btn-primary">Agregar</button>
            </div>

            <div class="table-wrap table-responsive" style="margin-top:1rem;">
                <table>
                    <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                        <th>Accion</th>
                    </tr>
                    </thead>
                    <tbody id="invoiceItemsBody"></tbody>
                </table>
            </div>

            <p id="emptyItemsMsg" class="muted" style="margin-top:0.7rem;">No has agregado productos.</p>

            <div style="margin-top:1rem; display:flex; justify-content:space-between; align-items:center; gap:0.8rem; flex-wrap:wrap;">
                <h2 style="margin:0;">Total general: <span id="invoiceTotal">$0.00</span></h2>
                <button class="btn btn-primary" type="submit">Generar Factura</button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const picker = document.getElementById('productPicker');
        const qtyInput = document.getElementById('productQty');
        const priceInput = document.getElementById('productPrice');
        const addBtn = document.getElementById('addProductBtn');
        const body = document.getElementById('invoiceItemsBody');
        const totalEl = document.getElementById('invoiceTotal');
        const form = document.getElementById('invoiceForm');
        const emptyMsg = document.getElementById('emptyItemsMsg');

        const rows = [];

        function renderRows() {
            body.innerHTML = '';
            let total = 0;

            rows.forEach((row, idx) => {
                total += row.subtotal;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td data-label="Producto">${row.name}</td>
                    <td data-label="Cantidad">${row.quantity.toFixed(2)} ${row.quantityType}</td>
                    <td data-label="Precio unitario">$${row.unitPrice.toFixed(2)}</td>
                    <td data-label="Subtotal">$${row.subtotal.toFixed(2)}</td>
                    <td data-label="Accion"><button type="button" class="btn btn-danger" data-remove="${idx}">Quitar</button></td>
                `;

                const hiddenProduct = document.createElement('input');
                hiddenProduct.type = 'hidden';
                hiddenProduct.name = `items[${idx}][product_id]`;
                hiddenProduct.value = String(row.productId);

                const hiddenQty = document.createElement('input');
                hiddenQty.type = 'hidden';
                hiddenQty.name = `items[${idx}][quantity]`;
                hiddenQty.value = String(row.quantity);

                const hiddenPrice = document.createElement('input');
                hiddenPrice.type = 'hidden';
                hiddenPrice.name = `items[${idx}][unit_price]`;
                hiddenPrice.value = String(row.unitPrice);

                tr.appendChild(hiddenProduct);
                tr.appendChild(hiddenQty);
                tr.appendChild(hiddenPrice);
                body.appendChild(tr);
            });

            totalEl.textContent = `$${total.toFixed(2)}`;
            emptyMsg.style.display = rows.length === 0 ? 'block' : 'none';
        }

        addBtn.addEventListener('click', function() {
            const selected = picker.options[picker.selectedIndex];
            const productId = parseInt(picker.value, 10);
            const quantity = parseFloat(qtyInput.value);
            const unitPrice = parseFloat(priceInput.value);

            if (!productId || Number.isNaN(quantity) || quantity <= 0 || Number.isNaN(unitPrice) || unitPrice < 0) {
                alert('Selecciona un producto y completa cantidad/precio validos.');
                return;
            }

            rows.push({
                productId,
                name: selected.dataset.name,
                quantityType: selected.dataset.type || '',
                quantity,
                unitPrice,
                subtotal: quantity * unitPrice,
            });

            picker.value = '';
            qtyInput.value = '';
            priceInput.value = '';
            renderRows();
        });

        body.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-remove]');
            if (!btn) {
                return;
            }

            const index = Number(btn.getAttribute('data-remove'));
            rows.splice(index, 1);
            renderRows();
        });

        form.addEventListener('submit', function(e) {
            if (rows.length === 0) {
                e.preventDefault();
                alert('Debes agregar al menos un producto a la factura.');
            }
        });

        renderRows();
    });
</script>
@endpush
