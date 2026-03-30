<?php

namespace App\Modules\Clientes\Repositories;

use App\Modules\Clientes\Models\Client;
use App\Modules\Notas\Models\MovementNote;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientRepository
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Client::query()->latest('id')->paginate($perPage);
    }

    public function totalBalance(): float
    {
        $totalBalance = Client::query()
            ->leftJoin('movement_notes', 'movement_notes.client_id', '=', 'clients.id')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN movement_notes.type = ? THEN movement_notes.amount WHEN movement_notes.type = ? THEN -movement_notes.amount ELSE 0 END), 0) as total_balance',
                [MovementNote::TYPE_CREDIT, MovementNote::TYPE_PAYMENT],
            )
            ->value('total_balance');

        return round((float) $totalBalance, 2);
    }

    public function findOrFail(int $id): Client
    {
        return Client::query()->findOrFail($id);
    }

    public function create(array $attributes): Client
    {
        return Client::query()->create($attributes);
    }

    public function update(Client $client, array $attributes): Client
    {
        $client->update($attributes);

        return $client->refresh();
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }
}
