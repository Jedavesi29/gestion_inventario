<?php

namespace App\Modules\Notas\Services;

use App\Modules\Clientes\Services\ClientService;
use App\Modules\Notas\DTOs\MovementNoteData;
use App\Modules\Notas\Models\MovementNote;
use App\Modules\Notas\Repositories\MovementNoteRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MovementNoteService
{
    public function __construct(
        private readonly MovementNoteRepository $movementNoteRepository,
        private readonly ClientService $clientService,
    ) {
    }

    public function listByClient(int $clientId, int $perPage = 20): LengthAwarePaginator
    {
        $this->clientService->findOrFail($clientId);

        return $this->movementNoteRepository->paginateByClient($clientId, $perPage);
    }

    public function create(MovementNoteData $data): MovementNote
    {
        $this->clientService->findOrFail($data->clientId);

        return $this->movementNoteRepository->create($data->toArray());
    }
}
