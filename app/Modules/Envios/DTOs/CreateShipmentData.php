<?php

namespace App\Modules\Envios\DTOs;

class CreateShipmentData
{
    /**
     * @param ShipmentItemData[] $items
     */
    public function __construct(
        public readonly ?int $clientId,
        public readonly ?int $userId,
        public readonly ?string $remarks,
        public readonly string $sentAt,
        public readonly array $items,
    ) {
    }
}
