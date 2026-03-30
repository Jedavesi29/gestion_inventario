@extends('layouts.app')

@section('title', 'Egresos')

@section('content')
    <div class="page-head">
        <div>
            <h1>Egresos</h1>
            <p class="muted">Registro y seguimiento de gastos del negocio.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('web.egresos.create') }}">Nuevo egreso</a>
    </div>

    <section class="card" style="margin-top:1rem;">
        <div style="margin-bottom: 1.2rem; display: flex; gap: 0.6rem; align-items: end; flex-wrap: wrap;">
            <div>
                <label for="filterFromDate" style="display: block; margin-bottom: 0.25rem; font-size: 0.88rem; font-weight: 700;">Desde</label>
                <input id="filterFromDate" type="date" style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit;">
            </div>
            <div>
                <label for="filterToDate" style="display: block; margin-bottom: 0.25rem; font-size: 0.88rem; font-weight: 700;">Hasta</label>
                <input id="filterToDate" type="date" style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit;">
            </div>
            <button id="filterDateBtn" class="btn btn-primary">Filtrar</button>
            <button id="clearDateFilterBtn" class="btn btn-secondary">Limpiar</button>
            <input id="egresosSearchBox" type="text" placeholder="Buscar por descripción, usuario..." style="padding: 0.55rem 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; flex: 1; max-width: 300px;">
        </div>

        <div class="table-wrap table-responsive">
            <table id="egresosTable" class="table table-striped dt-responsive nowrap">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Valor</th>
                    <th>Usuario</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($egresos as $egreso)
                    <tr>
                        <td data-label="#">{{ $egreso->id }}</td>
                        <td data-label="Descripción">{{ $egreso->descripcion }}</td>
                        <td data-label="Fecha">{{ $egreso->fecha?->format('Y-m-d') }}</td>
                        <td data-label="Valor">${{ number_format((float) $egreso->valor, 2) }}</td>
                        <td data-label="Usuario">{{ $egreso->user?->name ?: '-' }}</td>
                        <td data-label="Acciones">
                            <div class="actions" style="margin:0;">
                                <a class="btn btn-secondary" href="{{ route('web.egresos.show', $egreso) }}">Ver</a>
                                <a class="btn btn-primary" href="{{ route('web.egresos.edit', $egreso) }}">Editar</a>
                                <form method="POST" action="{{ route('web.egresos.destroy', $egreso) }}" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este egreso?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No hay egresos registrados.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = $('#egresosTable').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json' },
            pageLength: 25,
            order: [[2, 'desc']],
            columnDefs: [{ orderable: false, targets: 5 }]
        });

        $.fn.dataTable.ext.search.push(function (settings, data) {
            if (settings.nTable.id !== 'egresosTable') return true;

            const fromVal = document.getElementById('filterFromDate').value;
            const toVal   = document.getElementById('filterToDate').value;

            if (!fromVal && !toVal) return true;

            const dateCell = data[2];
            if (!dateCell) return false;

            const cellDate = new Date(dateCell.split(' ')[0]);

            if (fromVal && cellDate < new Date(fromVal)) return false;

            if (toVal) {
                const toDate = new Date(toVal);
                toDate.setDate(toDate.getDate() + 1);
                if (cellDate >= toDate) return false;
            }

            return true;
        });

        document.getElementById('filterDateBtn').addEventListener('click', function () {
            table.draw();
        });

        document.getElementById('clearDateFilterBtn').addEventListener('click', function () {
            document.getElementById('filterFromDate').value = '';
            document.getElementById('filterToDate').value   = '';
            document.getElementById('egresosSearchBox').value = '';
            table.search('').draw();
        });

        document.getElementById('egresosSearchBox').addEventListener('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
@endpush
