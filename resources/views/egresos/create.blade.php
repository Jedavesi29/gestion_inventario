@extends('layouts.app')

@section('title', 'Nuevo egreso')

@section('content')
    <div class="page-head">
        <div>
            <h1>Nuevo egreso</h1>
            <p class="muted">Registra un gasto o egreso del negocio.</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('web.egresos.index') }}">Volver</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <form method="POST" action="{{ route('web.egresos.store') }}">
            @csrf

            <div class="grid grid-2">
                <div>
                    <label for="descripcion">Descripción <span style="color:var(--danger)">*</span></label>
                    <textarea name="descripcion" id="descripcion" rows="3" style="resize:vertical;" required maxlength="500">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div style="margin-bottom:0.8rem;">
                        <label for="fecha">Fecha <span style="color:var(--danger)">*</span></label>
                        <input type="date" name="fecha" id="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" required>
                        @error('fecha')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="valor">Valor ($) <span style="color:var(--danger)">*</span></label>
                        <input type="number" name="valor" id="valor" value="{{ old('valor') }}" min="0.01" step="0.01" placeholder="0.00" required>
                        @error('valor')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="actions" style="margin-top:1.2rem;">
                <button class="btn btn-primary" type="submit">Guardar egreso</button>
                <a class="btn btn-secondary" href="{{ route('web.egresos.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
