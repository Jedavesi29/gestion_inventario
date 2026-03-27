@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
    <h1>Crear producto</h1>

    <form class="card" method="POST" action="{{ route('web.products.store') }}" enctype="multipart/form-data" style="margin-top:1rem;">
        @csrf
        <div class="form-grid">
            <div>
                <label>Nombre del producto</label>
                <input name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label>Cantidad</label>
                <input type="number" name="quantity" step="0.01" min="0" value="{{ old('quantity', 0) }}" required>
            </div>
            <div>
                <label>Tipo de cantidad</label>
                <input name="quantity_type" value="{{ old('quantity_type', 'unidad') }}" required>
            </div>
            <div>
                <label>Imagen del producto</label>
                <input type="file" name="image" accept="image/*">
                <small class="muted">Formatos: JPG, PNG, WEBP o GIF. Maximo: 4MB.</small>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-secondary" href="{{ route('web.products.index') }}">Volver</a>
        </div>
    </form>
@endsection
