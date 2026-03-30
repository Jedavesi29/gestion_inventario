<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Inventario\DTOs\ProductData;
use App\Modules\Inventario\Models\Product;
use App\Modules\Inventario\Requests\StoreProductRequest;
use App\Modules\Inventario\Requests\UpdateProductRequest;
use App\Modules\Inventario\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductWebController extends Controller
{
    public function __construct(private readonly ProductService $productService)
    {
    }

    public function index(): View
    {
        return view('products.index', [
            'products' => $this->productService->paginate(100),
        ]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $safe = $request->safe();
        $imagePath = $request->hasFile('image') ? $this->storeImage($request->file('image')) : $safe->input('image_path');

        $this->productService->create(new ProductData(
            name: $safe->string('name')->value(),
            quantity: (float) $safe->input('quantity'),
            quantityType: $safe->string('quantity_type')->value(),
            imagePath: $imagePath,
        ));

        return redirect()->route('web.products.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $safe = $request->safe();
        $imagePath = $product->image_path;

        if ($request->hasFile('image')) {
            $imagePath = $this->storeImage($request->file('image'));
            $this->deleteImageIfLocal($product->image_path);
        }

        $this->productService->update($product, new ProductData(
            name: $safe->string('name')->value(),
            quantity: (float) $safe->input('quantity'),
            quantityType: $safe->string('quantity_type')->value(),
            imagePath: $imagePath,
        ));

        return redirect()->route('web.products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteImageIfLocal($product->image_path);
        $this->productService->delete($product);

        return redirect()->route('web.products.index')->with('success', 'Producto eliminado correctamente.');
    }

    public function addStock(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        $this->productService->addStock($product, (float) $request->input('quantity'));

        return redirect()->route('web.products.index')->with('success', "Se agregaron {$request->input('quantity')} unidades a '{$product->name}'.");
    }

    private function storeImage(?UploadedFile $file): ?string
    {
        if ($file === null) {
            return null;
        }

        $directory = public_path('uploads/products');
        File::ensureDirectoryExists($directory);

        $filename = sprintf('%s_%s.%s', now()->format('YmdHis'), Str::uuid()->toString(), $file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteImageIfLocal(?string $path): void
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
