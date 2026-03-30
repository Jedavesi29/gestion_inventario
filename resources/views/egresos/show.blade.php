@extends('layouts.app')

@section('title', 'Egreso #' . $egreso->id)

@section('content')
    <div class="page-head">
        <div>
            <h1>Egreso #{{ $egreso->id }}</h1>
            <p class="muted">Fecha: {{ $egreso->fecha?->format('Y-m-d') }} | Registrado por: {{ $egreso->user?->name ?: 'Desconocido' }}</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('web.egresos.index') }}">Volver a egresos</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <h2>Detalle del egreso</h2>

        <div class="grid grid-2" style="margin-bottom:1rem;">
            <div>
                <p style="margin:0 0 0.2rem;font-size:0.85rem;font-weight:700;color:#6b7280;">Descripción</p>
                <p style="margin:0;">{{ $egreso->descripcion }}</p>
            </div>
            <div>
                <p style="margin:0 0 0.2rem;font-size:0.85rem;font-weight:700;color:#6b7280;">Valor</p>
                <p style="margin:0;font-size:1.4rem;font-weight:700;color:var(--accent);">${{ number_format((float) $egreso->valor, 2) }}</p>
            </div>
            <div>
                <p style="margin:0 0 0.2rem;font-size:0.85rem;font-weight:700;color:#6b7280;">Fecha</p>
                <p style="margin:0;">{{ $egreso->fecha?->format('Y-m-d') }}</p>
            </div>
            <div>
                <p style="margin:0 0 0.2rem;font-size:0.85rem;font-weight:700;color:#6b7280;">Registrado por</p>
                <p style="margin:0;">{{ $egreso->user?->name ?: 'Desconocido' }}</p>
            </div>
            <div>
                <p style="margin:0 0 0.2rem;font-size:0.85rem;font-weight:700;color:#6b7280;">Creado</p>
                <p style="margin:0;">{{ $egreso->created_at?->format('Y-m-d H:i') }}</p>
            </div>
            @if ($egreso->updated_at && $egreso->updated_at->ne($egreso->created_at))
            <div>
                <p style="margin:0 0 0.2rem;font-size:0.85rem;font-weight:700;color:#6b7280;">Última modificación</p>
                <p style="margin:0;">{{ $egreso->updated_at?->format('Y-m-d H:i') }}</p>
            </div>
            @endif
        </div>

        <div class="actions">
            <a class="btn btn-primary" href="{{ route('web.egresos.edit', $egreso) }}">Editar</a>
            <a class="btn btn-primary" href="{{ route('web.egresos.create') }}">Nuevo egreso</a>
            <form method="POST" action="{{ route('web.egresos.destroy', $egreso) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este egreso?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Eliminar</button>
            </form>
        </div>
    </section>
@endsection
