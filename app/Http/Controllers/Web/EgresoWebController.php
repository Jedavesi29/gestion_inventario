<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Egresos\Models\Egreso;
use App\Modules\Egresos\Requests\StoreEgresoRequest;
use App\Modules\Egresos\Requests\UpdateEgresoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EgresoWebController extends Controller
{
    public function index(): View
    {
        return view('egresos.index', [
            'egresos' => Egreso::query()->with('user')->latest('fecha')->latest('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('egresos.create');
    }

    public function store(StoreEgresoRequest $request): RedirectResponse
    {
        $egreso = Egreso::query()->create([
            ...$request->safe()->only(['descripcion', 'fecha', 'valor']),
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('web.egresos.show', $egreso)
            ->with('success', 'Egreso registrado correctamente.');
    }

    public function show(Egreso $egreso): View
    {
        return view('egresos.show', [
            'egreso' => $egreso->load('user'),
        ]);
    }

    public function edit(Egreso $egreso): View
    {
        return view('egresos.edit', [
            'egreso' => $egreso,
        ]);
    }

    public function update(UpdateEgresoRequest $request, Egreso $egreso): RedirectResponse
    {
        $egreso->update($request->safe()->only(['descripcion', 'fecha', 'valor']));

        return redirect()
            ->route('web.egresos.show', $egreso)
            ->with('success', 'Egreso actualizado correctamente.');
    }

    public function destroy(Egreso $egreso): RedirectResponse
    {
        $egreso->delete();

        return redirect()
            ->route('web.egresos.index')
            ->with('success', 'Egreso eliminado correctamente.');
    }
}
