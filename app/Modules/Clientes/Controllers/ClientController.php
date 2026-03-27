<?php

namespace App\Modules\Clientes\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Clientes\DTOs\ClientData;
use App\Modules\Clientes\Models\Client;
use App\Modules\Clientes\Requests\StoreClientRequest;
use App\Modules\Clientes\Requests\UpdateClientRequest;
use App\Modules\Clientes\Services\ClientService;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    public function __construct(private readonly ClientService $clientService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->clientService->paginate());
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        $data = $request->safe();
        $client = $this->clientService->create(new ClientData(
            name: $data->string('name')->value(),
            phone: $data->input('phone'),
            email: $data->input('email'),
            address: $data->input('address'),
            notes: $data->input('notes'),
        ));

        return response()->json($client, 201);
    }

    public function show(int $id): JsonResponse
    {
        $client = $this->clientService->findOrFail($id)->load('movementNotes');

        return response()->json([
            'client' => $client,
            'balance' => $this->clientService->getBalance($client),
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        $data = $request->safe();
        $updated = $this->clientService->update($client, new ClientData(
            name: $data->string('name')->value(),
            phone: $data->input('phone'),
            email: $data->input('email'),
            address: $data->input('address'),
            notes: $data->input('notes'),
        ));

        return response()->json($updated);
    }

    public function destroy(Client $client): JsonResponse
    {
        $this->clientService->delete($client);

        return response()->json([], 204);
    }
}
