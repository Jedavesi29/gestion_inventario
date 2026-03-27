<?php

namespace App\Modules\Notas\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Notas\DTOs\MovementNoteData;
use App\Modules\Notas\Requests\StoreMovementNoteRequest;
use App\Modules\Notas\Services\MovementNoteService;
use Illuminate\Http\JsonResponse;

class MovementNoteController extends Controller
{
    public function __construct(private readonly MovementNoteService $movementNoteService)
    {
    }

    public function index(int $clientId): JsonResponse
    {
        return response()->json($this->movementNoteService->listByClient($clientId));
    }

    public function store(StoreMovementNoteRequest $request, int $clientId): JsonResponse
    {
        $data = $request->safe();
        $note = $this->movementNoteService->create(new MovementNoteData(
            clientId: $clientId,
            type: $data->string('type')->value(),
            amount: (float) $data->input('amount'),
            movementDate: $data->string('movement_date')->value(),
            description: $data->string('description')->value(),
        ));

        return response()->json($note, 201);
    }
}
