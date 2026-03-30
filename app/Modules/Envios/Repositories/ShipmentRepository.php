<?php

namespace App\Modules\Envios\Repositories;

use App\Modules\Envios\Models\Shipment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ShipmentRepository
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Shipment::query()
            ->with(['client', 'user', 'items'])
            ->latest('sent_at')
            ->paginate($perPage);
    }

    public function findOrFail(int $id): Shipment
    {
        return Shipment::query()->with(['client', 'user', 'items.product'])->findOrFail($id);
    }

    public function create(array $attributes): Shipment
    {
        return Shipment::query()->create($attributes);
    }
}
