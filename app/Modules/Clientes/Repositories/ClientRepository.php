<?php

namespace App\Modules\Clientes\Repositories;

use App\Modules\Clientes\Models\Client;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientRepository
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Client::query()->latest('id')->paginate($perPage);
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
