@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
    <h1>Editar cliente</h1>

    <form class="card" method="POST" action="{{ route('web.clients.update', $client) }}" style="margin-top:1rem;">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div>
                <label>Nombre</label>
                <input name="name" value="{{ old('name', $client->name) }}" required>
            </div>
            <div>
                <label>Telefono</label>
                <input name="phone" value="{{ old('phone', $client->phone) }}">
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $client->email) }}">
            </div>
            <div>
                <label>Direccion</label>
                <input name="address" value="{{ old('address', $client->address) }}">
            </div>
            <div style="grid-column:1/-1;">
                <label>Notas</label>
                <textarea name="notes" rows="4">{{ old('notes', $client->notes) }}</textarea>
            </div>
        </div>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Actualizar</button>
            <a class="btn btn-secondary" href="{{ route('web.clients.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
