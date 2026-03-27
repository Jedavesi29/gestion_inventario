<?php

namespace App\Modules\Inventario\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Inventario\DTOs\ProductData;
use App\Modules\Inventario\Models\Product;
use App\Modules\Inventario\Requests\StoreProductRequest;
use App\Modules\Inventario\Requests\UpdateProductRequest;
use App\Modules\Inventario\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->productService->paginate());
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $data = $request->safe();
        $product = $this->productService->create(new ProductData(
            name: $data->string('name')->value(),
            quantity: (float) $data->input('quantity'),
            quantityType: $data->string('quantity_type')->value(),
            imagePath: $data->input('image_path'),
        ));

        return response()->json($product, 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->productService->findOrFail($id));
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $data = $request->safe();
        $updated = $this->productService->update($product, new ProductData(
            name: $data->string('name')->value(),
            quantity: (float) $data->input('quantity'),
            quantityType: $data->string('quantity_type')->value(),
            imagePath: $data->input('image_path'),
        ));

        return response()->json($updated);
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->productService->delete($product);

        return response()->json([], 204);
    }
}
