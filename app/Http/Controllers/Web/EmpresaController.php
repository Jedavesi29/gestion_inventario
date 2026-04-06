<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Empresa\Models\Empresa;
use App\Modules\Empresa\Requests\UpsertEmpresaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmpresaController extends Controller
{
    public function edit(): View
    {
        return view('company.edit', [
            'empresa' => Empresa::query()->first(),
        ]);
    }

    public function update(UpsertEmpresaRequest $request): RedirectResponse
    {
        $empresa = Empresa::query()->first() ?? new Empresa(['id' => 1]);
        $payload = $request->safe()->only([
            'nit',
            'razon_social',
            'nombre_propietario',
            'celular',
            'correo',
        ]);

        if ($request->hasFile('logo')) {
            $payload['logo'] = $this->storeLogo($request->file('logo'));
            $this->deleteLogoIfLocal($empresa->logo);
        }

        if ($request->hasFile('favicon')) {
            $payload['favicon'] = $this->storeFavicon($request->file('favicon'));
            $this->deleteLogoIfLocal($empresa->favicon);
        }

        $empresa->fill($payload);
        $empresa->save();

        Cache::forget('empresa.config');

        return redirect()
            ->route('web.company.edit')
            ->with('success', 'La configuración de la empresa se guardó correctamente.');
    }

    private function storeLogo(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return null;
        }

        $directory = public_path('uploads/logo');
        File::ensureDirectoryExists($directory);

        $filename = sprintf('%s_%s.%s', now()->format('YmdHis'), Str::uuid()->toString(), $file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'uploads/logo/' . $filename;
    }

    private function storeFavicon(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return null;
        }

        $directory = public_path('uploads/favicon');
        File::ensureDirectoryExists($directory);

        $filename = sprintf('%s_%s.%s', now()->format('YmdHis'), Str::uuid()->toString(), $file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'uploads/favicon/' . $filename;
    }

    private function deleteLogoIfLocal(?string $path): void
    {
        if ($path === null || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
