@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
    <h1>Editar producto</h1>

    <form class="card" method="POST" action="{{ route('web.products.update', $product) }}" enctype="multipart/form-data" style="margin-top:1rem;">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div>
                <label>Nombre del producto</label>
                <input name="name" value="{{ old('name', $product->name) }}" required>
            </div>
            <div>
                <label>Cantidad</label>
                <input type="number" name="quantity" step="0.01" min="0" value="{{ old('quantity', $product->quantity) }}" required>
            </div>
            <div>
                <label>Tipo de cantidad</label>
                <input name="quantity_type" value="{{ old('quantity_type', $product->quantity_type) }}" required>
            </div>
            <div>
                <label>Reemplazar imagen del producto</label>
                @if ($product->image_path)
                    @php
                        $imageSrc = \Illuminate\Support\Str::startsWith($product->image_path, ['http://', 'https://'])
                            ? $product->image_path
                            : asset($product->image_path);
                    @endphp
                    <div style="margin-bottom:0.5rem;">
                        <img src="{{ $imageSrc }}" alt="Imagen actual de {{ $product->name }}" style="width:72px;height:72px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
                <small class="muted">Si no seleccionas archivo, se conserva la imagen actual.</small>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Actualizar</button>
            <a class="btn btn-secondary" href="{{ route('web.products.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
