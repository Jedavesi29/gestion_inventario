@extends('layouts.app')

@section('title', 'Crear envio')

@section('content')
    <h1>Crear envio tipo carrito</h1>
    <p class="muted">Selecciona productos y cantidades. El sistema descuenta stock automaticamente al confirmar.</p>

    <form class="card" method="POST" action="{{ route('web.shipments.store') }}" style="margin-top:1rem;">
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
        <div class="table-wrap table-responsive">
        <table>
            <thead>
            <tr>
                <th>Seleccion</th>
                <th>Producto</th>
                <th>Stock actual</th>
                <th>Unidad</th>
                <th>Cantidad a enviar</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($products as $i => $product)
                <tr>
                    <td data-label="Seleccion">
                        <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $product->id }}">
                        <input type="checkbox" data-qty="qty-{{ $i }}" @checked((float) old('items.' . $i . '.quantity', 0) > 0)>
                    </td>
                    <td data-label="Producto">{{ $product->name }}</td>
                    <td data-label="Stock actual">{{ $product->quantity }}</td>
                    <td data-label="Unidad">{{ $product->quantity_type }}</td>
                    <td data-label="Cantidad a enviar">
                        <input id="qty-{{ $i }}" type="number" name="items[{{ $i }}][quantity]" step="0.01" min="0" max="{{ $product->quantity }}" value="{{ old('items.' . $i . '.quantity', 0) }}">
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>

        <div class="actions" style="margin-top:1rem;">
            <button class="btn btn-primary" type="submit">Confirmar envio y generar ticket</button>
            <a class="btn btn-secondary" href="{{ route('web.shipments.index') }}">Cancelar</a>
        </div>
    </form>

    <script>
        document.querySelectorAll('input[type="checkbox"][data-qty]').forEach((checkbox) => {
            const input = document.getElementById(checkbox.dataset.qty);
            if (!input) return;

            const syncState = () => {
                if (checkbox.checked && Number(input.value) <= 0) {
                    input.value = 1;
                }

                if (!checkbox.checked) {
                    input.value = 0;
                }
            };

            syncState();

            checkbox.addEventListener('change', () => {
                syncState();
            });
        });
    </script>
@endsection
