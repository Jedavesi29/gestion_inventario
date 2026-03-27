@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div class="page-head">
        <div>
            <h1>Clientes</h1>
            <p class="muted">Administra la cartera de clientes y consulta su estado financiero.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('web.clients.create') }}">Crear cliente</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="table-wrap table-responsive">
        <table>
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Balance</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($clients as $client)
                <tr>
                    <td data-label="Nombre">{{ $client->name }}</td>
                    <td data-label="Telefono">{{ $client->phone ?: '-' }}</td>
                    <td data-label="Email">{{ $client->email ?: '-' }}</td>
                    <td data-label="Balance">${{ number_format($client->balance, 2) }}</td>
                    <td data-label="Acciones">
                        <div class="actions">
                            <a class="btn btn-secondary" href="{{ route('web.clients.show', $client) }}">Ver</a>
                            <a class="btn btn-primary" href="{{ route('web.clients.edit', $client) }}">Editar</a>
                            <form method="POST" action="{{ route('web.clients.destroy', $client) }}" onsubmit="return confirm('Seguro que deseas eliminar este cliente?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No hay clientes registrados.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @include('partials.pagination', ['paginator' => $clients])
    </section>
@endsection
