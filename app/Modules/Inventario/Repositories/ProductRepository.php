<?php

namespace App\Modules\Inventario\Repositories;

use App\Modules\Inventario\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Product::query()->latest('id')->paginate($perPage);
    }

    public function findOrFail(int $id): Product
    {
        return Product::query()->findOrFail($id);
    }

    /**
     * @param int[] $productIds
     */
    public function findByIdsForUpdate(array $productIds): Collection
    {
        return Product::query()
            ->withTrashed()
            ->whereIn('id', $productIds)
            ->lockForUpdate()
            ->get();
    }

    public function create(array $attributes): Product
    {
        return Product::query()->create($attributes);
    }

    public function update(Product $product, array $attributes): Product
    {
        $product->update($attributes);

        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
