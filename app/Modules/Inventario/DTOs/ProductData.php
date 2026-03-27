<?php

namespace App\Modules\Inventario\DTOs;

class ProductData
{
    public function __construct(
        public readonly string $name,
        public readonly float $quantity,
        public readonly string $quantityType,
        public readonly ?string $imagePath,
    ) {
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'quantity' => $this->quantity,
            'quantity_type' => $this->quantityType,
            'image_path' => $this->imagePath,
        ];
    }
}
