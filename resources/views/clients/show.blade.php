@extends('layouts.app')

@section('title', 'Cliente')

@section('content')
    <h1>{{ $client->name }}</h1>
    <p class="muted">Balance actual: <strong>${{ number_format($balance, 2) }}</strong></p>

    <section class="grid grid-2" style="margin-top:1rem;">
        <article class="card">
            <h2>Ficha del cliente</h2>
            <p><strong>Telefono:</strong> {{ $client->phone ?: '-' }}</p>
            <p><strong>Email:</strong> {{ $client->email ?: '-' }}</p>
            <p><strong>Direccion:</strong> {{ $client->address ?: '-' }}</p>
            <p><strong>Notas:</strong> {{ $client->notes ?: '-' }}</p>
        </article>

        <article class="card">
            <h2>Registrar movimiento</h2>
            <form method="POST" action="{{ route('web.clients.notes.store', $client->id) }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label>Tipo</label>
                        <select name="type" required>
                            <option value="">Seleccionar</option>
                            <option value="PAGO" @selected(old('type') === 'PAGO')>Pago</option>
                            <option value="CREDITO" @selected(old('type') === 'CREDITO')>Credito</option>
                        </select>
                    </div>
                    <div>
                        <label>Valor</label>
                        <input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required>
                    </div>
                    <div>
                        <label>Fecha</label>
                        <input type="date" name="movement_date" value="{{ old('movement_date', now()->toDateString()) }}" required>
                    </div>
                    <div style="grid-column:1/-1;">
                        <label>Descripcion</label>
                        <textarea name="description" rows="3" required>{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="actions">
                    <button class="btn btn-primary" type="submit">Agregar</button>
                </div>
            </form>
        </article>
    </section>

    <section class="card" style="margin-top:1rem;">
        <h2>Historial de movimientos</h2>
        <div class="table-wrap table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Descripcion</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($client->movementNotes as $note)
                    <tr>
                        <td data-label="Fecha">{{ $note->movement_date?->format('Y-m-d') }}</td>
                        <td data-label="Tipo">
                            <span class="tag {{ $note->type === 'CREDITO' ? 'credit' : 'payment' }}">{{ $note->type }}</span>
                        </td>
                        <td data-label="Descripcion">{{ $note->description }}</td>
                        <td data-label="Valor">${{ number_format((float) $note->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">No hay movimientos.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </section>
@endsection
