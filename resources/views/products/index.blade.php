@extends('layouts.app')

@section('title', 'Inventario')

@section('content')
    <div class="page-head">
        <div>
            <h1>Inventario de productos</h1>
            <p class="muted">Mantiene actualizado el stock en tiempo real con cada envio.</p>
        </div>
        <div style="display:flex;gap:0.6rem;">
            <button type="button" class="btn btn-secondary" id="openAddStockModal">&#43; Agregar stock</button>
            <a class="btn btn-primary" href="{{ route('web.products.create') }}">Crear producto</a>
        </div>
    </div>

    {{-- Modal agregar stock --}}
    <div id="addStockModal" style="display:none;position:fixed;inset:0;z-index:9999;">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.45);" id="addStockBackdrop"></div>
        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:16px;padding:2rem;width:min(480px,92vw);box-shadow:0 24px 48px rgba(0,0,0,0.18);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem;">
                <h2 style="margin:0;font-size:1.2rem;">Agregar stock</h2>
                <button type="button" id="closeAddStockModal" style="background:none;border:none;font-size:1.4rem;cursor:pointer;line-height:1;color:#6b7280;">&times;</button>
            </div>
            <form id="addStockForm" method="POST" action="">
                @csrf
                <div style="margin-bottom:1rem;">
                    <label for="stockProductSelect" style="display:block;margin-bottom:0.3rem;font-size:0.88rem;font-weight:700;">Producto</label>
                    <select id="stockProductSelect" name="product_id" required style="width:100%;padding:0.55rem 0.6rem;border:1px solid #cbd5e1;border-radius:8px;font:inherit;">
                        <option value="">Selecciona un producto...</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-url="{{ route('web.products.addStock', $product) }}" data-stock="{{ $product->quantity }}" data-type="{{ $product->quantity_type }}">
                                {{ $product->name }} &mdash; Stock actual: {{ $product->quantity }} {{ $product->quantity_type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:0.4rem;">
                    <label for="stockQtyInput" style="display:block;margin-bottom:0.3rem;font-size:0.88rem;font-weight:700;">Cantidad a agregar</label>
                    <input id="stockQtyInput" type="number" name="quantity" min="0.01" step="0.01" required placeholder="Ej: 50" style="width:100%;padding:0.55rem 0.6rem;border:1px solid #cbd5e1;border-radius:8px;font:inherit;">
                </div>
                <p id="stockPreview" style="margin:0.5rem 0 1.2rem;font-size:0.88rem;color:#6b7280;"></p>
                <div style="display:flex;gap:0.6rem;justify-content:flex-end;">
                    <button type="button" id="cancelAddStock" class="btn btn-secondary">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="table-wrap table-responsive">
        <table id="productsTable" class="table table-striped dt-responsive nowrap">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Tipo</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td data-label="Producto">{{ $product->name }}</td>
                    <td data-label="Cantidad">{{ $product->quantity }}</td>
                    <td data-label="Tipo">{{ $product->quantity_type }}</td>
                    <td data-label="Imagen">
                        @if ($product->image_path)
                            @php
                                $imageSrc = \Illuminate\Support\Str::startsWith($product->image_path, ['http://', 'https://'])
                                    ? $product->image_path
                                    : asset($product->image_path);
                            @endphp
                            <img src="{{ $imageSrc }}" alt="Imagen de {{ $product->name }}" style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                        @else
                            -
                        @endif
                    </td>
                    <td data-label="Acciones">
                        <div class="actions">
                            <a class="btn btn-primary" href="{{ route('web.products.edit', $product) }}">Editar</a>
                            <form method="POST" action="{{ route('web.products.destroy', $product) }}" onsubmit="return confirm('Seguro que deseas eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No hay productos registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#productsTable').DataTable({
            language: {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
            },
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: 4 }
            ]
        });

        // --- Modal logic ---
        const modal    = document.getElementById('addStockModal');
        const form     = document.getElementById('addStockForm');
        const select   = document.getElementById('stockProductSelect');
        const qtyInput = document.getElementById('stockQtyInput');
        const preview  = document.getElementById('stockPreview');

        function openModal() { modal.style.display = 'block'; }
        function closeModal() {
            modal.style.display = 'none';
            form.reset();
            preview.textContent = '';
        }

        document.getElementById('openAddStockModal').addEventListener('click', openModal);
        document.getElementById('closeAddStockModal').addEventListener('click', closeModal);
        document.getElementById('cancelAddStock').addEventListener('click', closeModal);
        document.getElementById('addStockBackdrop').addEventListener('click', closeModal);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        function updatePreview() {
            const opt = select.options[select.selectedIndex];
            const qty = parseFloat(qtyInput.value) || 0;
            if (!opt || !opt.dataset.url || qty <= 0) {
                preview.textContent = '';
                return;
            }
            const current  = parseFloat(opt.dataset.stock);
            const type     = opt.dataset.type;
            const newStock = (current + qty).toFixed(2);
            preview.textContent = `Stock nuevo: ${current} + ${qty} = ${newStock} ${type}`;
        }

        select.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.url) {
                form.action = opt.dataset.url;
            }
            updatePreview();
        });

        qtyInput.addEventListener('input', updatePreview);
    });
</script>
@endpush
