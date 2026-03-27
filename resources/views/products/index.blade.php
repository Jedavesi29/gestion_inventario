@extends('layouts.app')

@section('title', 'Inventario')

@section('content')
    <div class="page-head">
        <div>
            <h1>Inventario de productos</h1>
            <p class="muted">Mantiene actualizado el stock en tiempo real con cada envio.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('web.products.create') }}">Crear producto</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="table-wrap table-responsive">
        <table>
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

        @include('partials.pagination', ['paginator' => $products])
    </section>
@endsection
