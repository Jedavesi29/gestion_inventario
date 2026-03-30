<?php

namespace App\Modules\Clientes\Services;

use App\Modules\Clientes\DTOs\ClientData;
use App\Modules\Clientes\Models\Client;
use App\Modules\Clientes\Repositories\ClientRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientService
{
    public function __construct(private readonly ClientRepository $clientRepository)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->clientRepository->paginate($perPage);
    }

    public function totalBalance(): float
    {
        return $this->clientRepository->totalBalance();
    }

    public function findOrFail(int $id): Client
    {
        return $this->clientRepository->findOrFail($id);
    }

    public function create(ClientData $data): Client
    {
        return $this->clientRepository->create($data->toArray());
    }

    public function update(Client $client, ClientData $data): Client
    {
        return $this->clientRepository->update($client, $data->toArray());
    }

    public function delete(Client $client): void
    {
        $this->clientRepository->delete($client);
    }

    public function getBalance(Client $client): float
    {
        return $client->balance;
    }
}
