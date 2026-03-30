<?php

namespace App\Modules\Facturacion\Repositories;

use App\Modules\Facturacion\Models\Invoice;
use App\Modules\Facturacion\Models\InvoiceItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InvoiceRepository
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Invoice::query()
            ->with('client')
            ->latest('invoice_date')
            ->latest('id')
            ->paginate($perPage);
    }

    public function findForShow(int $id): Invoice
    {
        return Invoice::query()
            ->with(['client', 'items'])
            ->findOrFail($id);
    }

    public function findByHash(string $hash): ?Invoice
    {
        return Invoice::query()
            ->with(['client', 'items'])
            ->where('qr_hash', $hash)
            ->first();
    }

    public function create(array $attributes): Invoice
    {
        return Invoice::query()->create($attributes);
    }

    public function createItem(array $attributes): InvoiceItem
    {
        return InvoiceItem::query()->create($attributes);
    }

    public function delete(Invoice $invoice): void
    {
        $invoice->delete();
    }

    public function getLastConsecutive(): ?string
    {
        return Invoice::query()
            ->orderByDesc('id')
            ->value('consecutive');
    }

    public function existsByHash(string $hash): bool
    {
        return Invoice::query()->where('qr_hash', $hash)->exists();
    }
}
