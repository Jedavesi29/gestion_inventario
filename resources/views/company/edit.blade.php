@extends('layouts.app')

@section('title', 'Configuración de empresa')

@section('content')
    <div class="page-head">
        <div>
            <h1>Configuración de empresa</h1>
            <p class="muted">Centraliza los datos generales que se usan en login, facturas, envíos y otras vistas.</p>
        </div>
    </div>

    <section class="card" style="margin-top:1rem;">
        <form method="POST" action="{{ route('web.company.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-2">
                <div>
                    <label for="razon_social">Razón social</label>
                    <input type="text" id="razon_social" name="razon_social" value="{{ old('razon_social', $empresa?->razon_social) }}" required>
                    @error('razon_social')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nit">NIT</label>
                    <input type="text" id="nit" name="nit" value="{{ old('nit', $empresa?->nit) }}" required>
                    @error('nit')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nombre_propietario">Nombre del propietario</label>
                    <input type="text" id="nombre_propietario" name="nombre_propietario" value="{{ old('nombre_propietario', $empresa?->nombre_propietario) }}" required>
                    @error('nombre_propietario')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="celular">Celular</label>
                    <input type="text" id="celular" name="celular" value="{{ old('celular', $empresa?->celular) }}" required>
                    @error('celular')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo', $empresa?->correo) }}" required>
                    @error('correo')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="logo">Logo</label>
                    <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp">
                    @error('logo')
                        <p class="error">{{ $message }}</p>
                    @enderror
                    <p class="muted" style="margin:0.4rem 0 0;">Se guardará en la carpeta pública del sistema como `uploads/logo`.</p>
                </div>
            </div>

            @if ($empresa?->logo)
                <div style="margin-top:1rem;">
                    <p style="margin:0 0 0.5rem; font-weight:700;">Logo actual</p>
                    <img src="{{ asset($empresa->logo) }}" alt="Logo de la empresa" style="max-height:110px; max-width:220px; object-fit:contain; border:1px solid #d1d5db; border-radius:12px; padding:0.6rem; background:#fff;">
                </div>
            @endif

            <div class="actions" style="margin-top:1rem;">
                <button class="btn btn-primary" type="submit">Guardar configuración</button>
            </div>
        </form>
    </section>
@endsection
