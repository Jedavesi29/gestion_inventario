<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Notas\DTOs\MovementNoteData;
use App\Modules\Notas\Requests\StoreMovementNoteRequest;
use App\Modules\Notas\Services\MovementNoteService;
use Illuminate\Http\RedirectResponse;

class MovementNoteWebController extends Controller
{
    public function __construct(private readonly MovementNoteService $movementNoteService)
    {
    }

    public function store(StoreMovementNoteRequest $request, int $clientId): RedirectResponse
    {
        $safe = $request->safe();
        $this->movementNoteService->create(new MovementNoteData(
            clientId: $clientId,
            type: $safe->string('type')->value(),
            amount: (float) $safe->input('amount'),
            movementDate: $safe->string('movement_date')->value(),
            description: $safe->string('description')->value(),
        ));

        return redirect()->route('web.clients.show', $clientId)->with('success', 'Movimiento agregado correctamente.');
    }
}
