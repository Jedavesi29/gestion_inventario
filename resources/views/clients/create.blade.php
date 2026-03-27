@extends('layouts.app')

@section('title', 'Nuevo cliente')

@section('content')
    <h1>Crear cliente</h1>
    <p class="muted">Registra un cliente para asociar movimientos y envios.</p>

    <form class="card" method="POST" action="{{ route('web.clients.store') }}" style="margin-top:1rem;">
        @csrf
        <div class="form-grid">
            <div>
                <label>Nombre</label>
                <input name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label>Telefono</label>
                <input name="phone" value="{{ old('phone') }}">
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>
            <div>
                <label>Direccion</label>
                <input name="address" value="{{ old('address') }}">
            </div>
            <div style="grid-column:1/-1;">
                <label>Notas</label>
                <textarea name="notes" rows="4">{{ old('notes') }}</textarea>
            </div>
        </div>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-secondary" href="{{ route('web.clients.index') }}">Volver</a>
        </div>
    </form>
@endsection
