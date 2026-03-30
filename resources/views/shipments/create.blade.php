@extends('layouts.app')

@section('title', 'Crear envio')

@section('content')
    <h1>Crear envio tipo carrito</h1>
    <p class="muted">Selecciona productos y cantidades. El sistema descuenta stock automaticamente al confirmar.</p>

    <form id="shipmentForm" class="card" method="POST" action="{{ route('web.shipments.store') }}" style="margin-top:1rem;">
        @csrf
        <div class="form-grid">
            <div>
                <label>Cliente (opcional)</label>
                <select name="client_id">
                    <option value="">Sin cliente</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Fecha y hora de envio</label>
                <input type="datetime-local" name="sent_at" value="{{ old('sent_at', now()->format('Y-m-d\\TH:i')) }}">
            </div>
            <div style="grid-column:1/-1;">
                <label>Observaciones</label>
                <textarea name="remarks" rows="3">{{ old('remarks') }}</textarea>
            </div>
        </div>

        <h2 style="margin-top:1rem;">Productos</h2>
        <div class="grid" style="grid-template-columns: 2fr 1fr auto; gap:0.7rem; align-items:end;">
            <div>
                <label for="productPicker">Producto</label>
                <select id="productPicker">
                    <option value="">Selecciona un producto...</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-name="{{ $product->name }}" data-stock="{{ $product->quantity }}" data-type="{{ $product->quantity_type }}">
                            {{ $product->name }} (Stock: {{ $product->quantity }} {{ $product->quantity_type }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="productQty">Cantidad a enviar</label>
                <input type="number" id="productQty" min="0.01" step="0.01" placeholder="0.00">
            </div>
            <button type="button" id="addProductBtn" class="btn btn-primary">Agregar</button>
        </div>

        <div class="table-wrap table-responsive" style="margin-top:1rem;">
            <table>
                <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock actual</th>
                    <th>Unidad</th>
                    <th>Cantidad a enviar</th>
                    <th>Accion</th>
                </tr>
                </thead>
                <tbody id="shipmentItemsBody"></tbody>
            </table>
        </div>

        <p id="emptyItemsMsg" class="muted" style="margin-top:0.7rem;">No has agregado productos al envio.</p>

        <div class="actions" style="margin-top:1rem;">
            <button class="btn btn-primary" type="submit">Confirmar envio y generar ticket</button>
            <a class="btn btn-secondary" href="{{ route('web.shipments.index') }}">Cancelar</a>
        </div>
    </form>

    <script id="products-json" type="application/json">{!! json_encode($products->mapWithKeys(fn ($product) => [
        (string) $product->id => [
            'id' => $product->id,
            'name' => $product->name,
            'stock' => (float) $product->quantity,
            'quantity_type' => $product->quantity_type,
        ],
    ])) !!}</script>
    <script id="old-items-json" type="application/json">{!! json_encode(old('items', [])) !!}</script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const picker = document.getElementById('productPicker');
            const qtyInput = document.getElementById('productQty');
            const addBtn = document.getElementById('addProductBtn');
            const body = document.getElementById('shipmentItemsBody');
            const emptyMsg = document.getElementById('emptyItemsMsg');
            const form = document.getElementById('shipmentForm');

            const rows = [];

            const productsById = JSON.parse(document.getElementById('products-json').textContent || '{}');
            const oldItems = JSON.parse(document.getElementById('old-items-json').textContent || '[]');

            function renderRows() {
                body.innerHTML = '';

                rows.forEach((row, idx) => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td data-label="Producto">${row.name}</td>
                        <td data-label="Stock actual">${row.stock.toFixed(2)}</td>
                        <td data-label="Unidad">${row.quantityType}</td>
                        <td data-label="Cantidad a enviar">${row.quantity.toFixed(2)}</td>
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

                    tr.appendChild(hiddenProduct);
                    tr.appendChild(hiddenQty);
                    body.appendChild(tr);
                });

                emptyMsg.style.display = rows.length === 0 ? 'block' : 'none';
            }

            function addOrUpdateRow(productId, quantity) {
                const product = productsById[String(productId)];
                if (!product) {
                    return;
                }

                const existingIndex = rows.findIndex((row) => row.productId === product.id);
                const normalizedQty = Number(quantity.toFixed(2));

                if (existingIndex >= 0) {
                    rows[existingIndex].quantity = normalizedQty;
                } else {
                    rows.push({
                        productId: product.id,
                        name: product.name,
                        stock: Number(product.stock),
                        quantityType: product.quantity_type,
                        quantity: normalizedQty,
                    });
                }

                renderRows();
            }

            addBtn.addEventListener('click', function() {
                const selected = picker.options[picker.selectedIndex];
                const productId = parseInt(picker.value, 10);
                const quantity = parseFloat(qtyInput.value);

                if (!selected || !productId || Number.isNaN(quantity) || quantity <= 0) {
                    alert('Selecciona un producto y una cantidad valida.');
                    return;
                }

                const maxStock = parseFloat(selected.dataset.stock || '0');
                if (!Number.isNaN(maxStock) && quantity > maxStock) {
                    alert(`La cantidad no puede superar el stock actual (${maxStock}).`);
                    return;
                }

                addOrUpdateRow(productId, quantity);

                picker.value = '';
                qtyInput.value = '';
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
                    alert('Debes agregar al menos un producto al envio.');
                }
            });

            if (Array.isArray(oldItems)) {
                oldItems.forEach((item) => {
                    const productId = Number(item.product_id);
                    const quantity = Number(item.quantity);
                    if (!Number.isNaN(productId) && !Number.isNaN(quantity) && quantity > 0) {
                        addOrUpdateRow(productId, quantity);
                    }
                });
            }

            renderRows();
        });
    </script>
@endsection
