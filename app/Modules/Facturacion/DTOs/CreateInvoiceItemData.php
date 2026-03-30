<?php

namespace App\Modules\Facturacion\DTOs;

class CreateInvoiceItemData
{
    public function __construct(
        public readonly int $productId,
        public readonly float $quantity,
        public readonly float $unitPrice,
    ) {
    }
}
