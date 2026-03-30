<?php

namespace App\Modules\Facturacion\DTOs;

class CreateInvoiceData
{
    /**
     * @param array<CreateInvoiceItemData> $items
     */
    public function __construct(
        public readonly int $clientId,
        public readonly ?string $invoiceDate,
        public readonly array $items,
    ) {
    }
}
