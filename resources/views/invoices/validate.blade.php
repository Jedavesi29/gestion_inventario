@extends('layouts.app')

@section('title', 'Validacion de factura')

@section('content')
    <section class="card" style="margin-top:1rem;">
        @if ($isValid && $invoice)
            <h1 style="margin-bottom:0.4rem; color:#166534;">Factura valida</h1>
            <p class="muted">Esta factura existe en el sistema y sus datos coinciden.</p>

            <div class="grid grid-2" style="margin-top:1rem;">
                <p><strong>Consecutivo:</strong> {{ $invoice->consecutive }}</p>
                <p><strong>Cliente:</strong> {{ $invoice->client?->name }}</p>
                <p><strong>Fecha:</strong> {{ $invoice->invoice_date?->format('Y-m-d H:i') }}</p>
                <p><strong>Total:</strong> ${{ number_format((float) $invoice->total, 2) }}</p>
            </div>

            <div class="table-wrap table-responsive" style="margin-top:1rem;">
                <table>
                    <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($invoice->items as $item)
                        <tr>
                            <td data-label="Producto">{{ $item->product_description }}</td>
                            <td data-label="Cantidad">{{ $item->quantity }}</td>
                            <td data-label="Precio unitario">${{ number_format((float) $item->unit_price, 2) }}</td>
                            <td data-label="Subtotal">${{ number_format((float) $item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <h1 style="margin-bottom:0.4rem; color:#b91c1c;">Factura no valida o no encontrada</h1>
            <p class="muted">El codigo QR no corresponde a una factura registrada o fue alterado.</p>
        @endif
    </section>
@endsection
