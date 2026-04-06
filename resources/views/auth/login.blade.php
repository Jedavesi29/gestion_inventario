@extends('layouts.app')

@section('title', 'Iniciar sesion')

@section('content')
    <div style="max-width:520px; margin:2rem auto;">
        <div class="card">
            @if ($empresa?->logo)
                <div style="display:flex; justify-content:center; margin-bottom:1rem;">
                    <img src="{{ asset($empresa->logo) }}" alt="Logo empresa" style="max-height:96px; max-width:220px; object-fit:contain;">
                </div>
            @endif
            <h1>Iniciar sesion</h1>
            <p class="muted" style="margin-bottom:0.35rem;">{{ $empresa?->razon_social ?: 'Ingresa con tu cuenta para acceder al sistema.' }}</p>
          

            <form method="POST" action="{{ route('login.store') }}" style="margin-top:1rem;">
                @csrf
                <div style="display:grid; gap:0.8rem;">
                    <div>
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div>
                        <label>Contrasena</label>
                        <input type="password" name="password" required>
                    </div>
                </div>

                <div class="actions" style="margin-top:1rem;">
                    <button class="btn btn-primary" type="submit">Entrar</button>
                </div>
            </form>
        </div>
    </div>
@endsection
