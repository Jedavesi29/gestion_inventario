<?php

namespace App\Modules\Notas\DTOs;

class MovementNoteData
{
    public function __construct(
        public readonly int $clientId,
        public readonly string $type,
        public readonly float $amount,
        public readonly string $movementDate,
        public readonly string $description,
    ) {
    }

    public function toArray(): array
    {
        return [
            'client_id' => $this->clientId,
            'type' => $this->type,
            'amount' => $this->amount,
            'movement_date' => $this->movementDate,
            'description' => $this->description,
        ];
    }
}
