@extends('layouts.app')

@section('title', 'Crear usuario')

@section('content')
    <h1>Crear usuario</h1>

    <form class="card" method="POST" action="{{ route('web.users.store') }}" style="margin-top:1rem;">
        @csrf
        <div class="form-grid">
            <div>
                <label>Nombre</label>
                <input name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label>Rol</label>
                <select name="role" required>
                    <option value="user" @selected(old('role') === 'user')>Usuario</option>
                    <option value="admin" @selected(old('role') === 'admin')>Administrador</option>
                </select>
            </div>
            <div>
                <label>Contrasena</label>
                <input type="password" name="password" required>
            </div>
            <div>
                <label>Confirmar contrasena</label>
                <input type="password" name="password_confirmation" required>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">Guardar</button>
            <a class="btn btn-secondary" href="{{ route('web.users.index') }}">Volver</a>
        </div>
    </form>
@endsection
