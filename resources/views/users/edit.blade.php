@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
    <h1>Editar usuario</h1>

    <form class="card" method="POST" action="{{ route('web.users.update', $user) }}" style="margin-top:1rem;">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div>
                <label>Nombre</label>
                <input name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div>
                <label>Rol</label>
                <select name="role" required>
                    <option value="user" @selected(old('role', $user->role) === 'user')>Usuario</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrador</option>
                </select>
            </div>
            <div>
                <label>Nueva contrasena (opcional)</label>
                <input type="password" name="password">
            </div>
            <div>
                <label>Confirmar nueva contrasena</label>
                <input type="password" name="password_confirmation">
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Actualizar</button>
            <a class="btn btn-secondary" href="{{ route('web.users.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
