<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Clientes\DTOs\ClientData;
use App\Modules\Clientes\Models\Client;
use App\Modules\Clientes\Requests\StoreClientRequest;
use App\Modules\Clientes\Requests\UpdateClientRequest;
use App\Modules\Clientes\Services\ClientService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientWebController extends Controller
{
    public function __construct(private readonly ClientService $clientService)
    {
    }

    public function index(): View
    {
        return view('clients.index', [
            'clients' => $this->clientService->paginate(100),
            'totalBalance' => $this->clientService->totalBalance(),
        ]);
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $safe = $request->safe();
        $this->clientService->create(new ClientData(
            name: $safe->string('name')->value(),
            phone: $safe->input('phone'),
            email: $safe->input('email'),
            address: $safe->input('address'),
            notes: $safe->input('notes'),
        ));

        return redirect()->route('web.clients.index')->with('success', 'Cliente creado correctamente.');
    }

    public function show(Client $client): View
    {
        $client->load([
            'movementNotes' => fn ($query) => $query->latest('movement_date'),
            'invoices' => fn ($query) => $query->latest('invoice_date')->latest('id'),
        ]);

        return view('clients.show', [
            'client' => $client,
            'balance' => $this->clientService->getBalance($client),
        ]);
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', [
            'client' => $client,
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $safe = $request->safe();
        $this->clientService->update($client, new ClientData(
            name: $safe->string('name')->value(),
            phone: $safe->input('phone'),
            email: $safe->input('email'),
            address: $safe->input('address'),
            notes: $safe->input('notes'),
        ));

        return redirect()->route('web.clients.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->clientService->delete($client);

        return redirect()->route('web.clients.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
