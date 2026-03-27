<?php

namespace App\Modules\Envios\DTOs;

class ShipmentItemData
{
    public function __construct(
        public readonly int $productId,
        public readonly float $quantity,
    ) {
    }
}
