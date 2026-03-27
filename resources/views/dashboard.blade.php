@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    <h1>Panel de gestion empresarial</h1>
    <p class="muted">Controla clientes, movimientos, inventario y envios en un solo lugar.</p>

    <section class="grid grid-4" style="margin-top:1rem;">
        <article class="card">
            <h2>Clientes</h2>
            <p style="font-size:1.7rem;font-weight:700;">{{ $totalClients }}</p>
        </article>
        <article class="card">
            <h2>Productos</h2>
            <p style="font-size:1.7rem;font-weight:700;">{{ $totalProducts }}</p>
        </article>
        <article class="card">
            <h2>Envios</h2>
            <p style="font-size:1.7rem;font-weight:700;">{{ $totalShipments }}</p>
        </article>
        <article class="card">
            <h2>Movimientos</h2>
            <p style="font-size:1.7rem;font-weight:700;">{{ $totalNotes }}</p>
        </article>
    </section>

    <section class="grid grid-2" style="margin-top:1rem;">
        <article class="card">
            <h2>Accesos rapidos</h2>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('web.clients.create') }}">Nuevo cliente</a>
                <a class="btn btn-secondary" href="{{ route('web.products.create') }}">Nuevo producto</a>
                <a class="btn btn-primary" href="{{ route('web.shipments.create') }}">Crear envio</a>
            </div>
        </article>

        <article class="card">
            <h2>Productos con stock bajo</h2>
            @if ($lowStockProducts->isEmpty())
                <p class="muted">No hay productos criticos en este momento.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Unidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->quantity_type }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </article>
    </section>

    {{-- Grafico comparativo: stock actual vs total enviado --}}
    @if ($chartProducts->isNotEmpty())
        <section style="margin-top:1rem;">
            <article class="card">
                <h2>Inventario vs Envios por producto</h2>
                <p class="muted" style="margin:-0.4rem 0 1rem;">Comparacion entre el stock actual y las unidades despachadas en todos los envios.</p>
                <div style="position:relative;height:340px;">
                    <canvas id="productChart" aria-label="Grafico de inventario vs envios por producto" role="img"></canvas>
                </div>
            </article>
        </section>

        <section class="grid grid-3" style="margin-top:1rem;">
            <article class="card" style="text-align:center;">
                <h2 style="color:var(--accent);">Stock actual</h2>
                <p style="font-size:1.9rem;font-weight:700;color:var(--accent);margin:0.3rem 0;">
                    {{ number_format($totalStock, 2) }}
                </p>
                <p class="muted">unidades en almacen</p>
            </article>
            <article class="card" style="text-align:center;">
                <h2 style="color:#f97316;">Total enviado</h2>
                <p style="font-size:1.9rem;font-weight:700;color:#f97316;margin:0.3rem 0;">
                    {{ number_format($totalShipped, 2) }}
                </p>
                <p class="muted">unidades despachadas</p>
            </article>
            <article class="card" style="text-align:center;">
                <h2 style="color:#10b981;">Total gestionado</h2>
                <p style="font-size:1.9rem;font-weight:700;color:#10b981;margin:0.3rem 0;">
                    {{ number_format($totalManaged, 2) }}
                </p>
                <p class="muted">stock + enviado</p>
            </article>
        </section>
    @endif
@endsection

@push('scripts')
@if ($chartProducts->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
(() => {
    const labels   = @json($chartProducts->pluck('name'));
    const stock    = @json($chartProducts->pluck('quantity')->map(fn ($v) => round((float) $v, 2)));
    const shipped  = @json($chartProducts->map(fn ($p) => round((float) ($p->shipment_items_sum_quantity ?? 0), 2)));
    const managed  = stock.map((s, i) => +(s + shipped[i]).toFixed(2));

    const isDark   = document.documentElement.getAttribute('data-theme') === 'dark'
                     || window.matchMedia('(prefers-color-scheme: dark)').matches;
    const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';

    new Chart(document.getElementById('productChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Stock actual',
                    data: stock,
                    backgroundColor: 'rgba(59,130,246,0.75)',
                    borderColor: 'rgb(59,130,246)',
                    borderWidth: 1,
                    borderRadius: 4,
                },
                {
                    label: 'Total enviado',
                    data: shipped,
                    backgroundColor: 'rgba(249,115,22,0.75)',
                    borderColor: 'rgb(249,115,22)',
                    borderWidth: 1,
                    borderRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        footer(items) {
                            const i = items[0].dataIndex;
                            return `Total gestionado: ${managed[i]}`;
                        },
                    },
                },
            },
            scales: {
                x: { grid: { color: gridColor } },
                y: { beginAtZero: true, grid: { color: gridColor } },
            },
        },
    });
})();
</script>
@endif
@endpush
