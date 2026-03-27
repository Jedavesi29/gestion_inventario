@extends('layouts.app')

@section('title', 'Gestion de usuarios')

@section('content')
    <div class="page-head">
        <div>
            <h1>Gestion de usuarios</h1>
            <p class="muted">Solo administradores pueden crear, editar o eliminar usuarios.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('web.users.create') }}">Crear usuario</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div class="table-wrap table-responsive">
        <table>
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td data-label="Nombre">{{ $user->name }}</td>
                    <td data-label="Email">{{ $user->email }}</td>
                    <td data-label="Rol"><span class="tag">{{ strtoupper($user->role) }}</span></td>
                    <td data-label="Acciones">
                        <div class="actions">
                            <a class="btn btn-primary" href="{{ route('web.users.edit', $user) }}">Editar</a>
                            @if (auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('web.users.destroy', $user) }}" onsubmit="return confirm('Seguro que deseas eliminar este usuario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Eliminar</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No hay usuarios.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @include('partials.pagination', ['paginator' => $users])
    </section>
@endsection
