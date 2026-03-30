@extends('layouts.app')

@section('title', 'Detalle de factura')

@section('content')
    <div class="page-head">
        <div>
            <h1>Factura {{ $invoice->consecutive }}</h1>
            <p class="muted">Cliente: {{ $invoice->client?->name }} | Fecha: {{ $invoice->invoice_date?->format('Y-m-d H:i') }}</p>
        </div>
        <div class="actions" style="margin:0;">
            <a class="btn btn-secondary" href="{{ route('web.invoices.index') }}">Volver</a>
            <a class="btn btn-primary" href="{{ route('web.invoices.print', $invoice) }}" target="_blank" rel="noopener">Imprimir</a>
            <a class="btn btn-primary" href="{{ route('web.invoices.pdf', $invoice) }}">Generar PDF</a>
        </div>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="grid grid-2" style="align-items:start;">
            <div>
                <h2>Detalle de productos</h2>
                <div class="table-wrap table-responsive">
                    <table>
                        <thead>
                        <tr>
                            <th>Descripcion</th>
                            <th>Cantidad</th>
                            <th>Precio unitario</th>
                            <th>Subtotal</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td data-label="Descripcion">{{ $item->product_description }}</td>
                                <td data-label="Cantidad">{{ $item->quantity }}</td>
                                <td data-label="Precio unitario">${{ number_format((float) $item->unit_price, 2) }}</td>
                                <td data-label="Subtotal">${{ number_format((float) $item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <h2 style="margin-top:1rem;">Total: ${{ number_format((float) $invoice->total, 2) }}</h2>
            </div>
            <div>
                <h2>Validacion QR</h2>
                <div style="background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:1rem; display:inline-block;">
                    {!! $qrSvg !!}
                </div>
                <p class="muted" style="margin-top:0.6rem; word-break:break-all;">
                    URL de validacion:<br>
                    <a href="{{ route('web.invoices.validate', $invoice->qr_hash) }}" target="_blank" rel="noopener">{{ route('web.invoices.validate', $invoice->qr_hash) }}</a>
                </p>
            </div>
        </div>
    </section>
@endsection
