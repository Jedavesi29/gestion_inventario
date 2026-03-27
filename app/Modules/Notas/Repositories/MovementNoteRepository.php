<?php

namespace App\Modules\Notas\Repositories;

use App\Modules\Notas\Models\MovementNote;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MovementNoteRepository
{
    public function paginateByClient(int $clientId, int $perPage = 20): LengthAwarePaginator
    {
        return MovementNote::query()
            ->where('client_id', $clientId)
            ->latest('movement_date')
            ->paginate($perPage);
    }

    public function create(array $attributes): MovementNote
    {
        return MovementNote::query()->create($attributes);
    }
}
