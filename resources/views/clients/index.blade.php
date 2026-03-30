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
        <p class="muted" style="margin: 0 0 0.3rem;">Balance total por cobrar</p>
        <h2 style="margin: 0; font-size: clamp(1.4rem, 2.8vw, 2rem); color: #b91c1c;">${{ number_format($totalBalance, 2) }}</h2>
    </section>

    <section class="card" style="margin-top:1rem;">
        <div class="table-wrap table-responsive">
        <table id="clientsTable" class="table table-striped dt-responsive nowrap">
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
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#clientsTable').DataTable({
            language: {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
            },
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: 4 }
            ]
        });
    });
</script>
@endpush
