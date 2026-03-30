<?php

namespace App\Modules\Inventario\Services;

use App\Modules\Inventario\DTOs\ProductData;
use App\Modules\Inventario\Models\Product;
use App\Modules\Inventario\Repositories\ProductRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(private readonly ProductRepository $productRepository)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->paginate($perPage);
    }

    public function findOrFail(int $id): Product
    {
        return $this->productRepository->findOrFail($id);
    }

    public function create(ProductData $data): Product
    {
        return $this->productRepository->create($data->toArray());
    }

    public function update(Product $product, ProductData $data): Product
    {
        return $this->productRepository->update($product, $data->toArray());
    }

    public function delete(Product $product): void
    {
        $this->productRepository->delete($product);
    }

    public function addStock(Product $product, float $quantity): Product
    {
        $product->increment('quantity', $quantity);

        return $product->refresh();
    }
}
