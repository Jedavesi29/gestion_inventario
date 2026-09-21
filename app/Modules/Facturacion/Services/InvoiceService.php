<?php

namespace App\Modules\Facturacion\Services;

use App\Modules\Facturacion\DTOs\CreateInvoiceData;
use App\Modules\Facturacion\Models\Invoice;
use App\Modules\Facturacion\Repositories\InvoiceRepository;
use App\Modules\Inventario\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvoiceService
{
    public function __construct(private readonly InvoiceRepository $invoiceRepository)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->invoiceRepository->paginate($perPage);
    }

    public function paginateCurrentMonth(int $perPage = 15): LengthAwarePaginator
    {
        return $this->invoiceRepository->paginateCurrentMonth($perPage);
    }

    public function all(): Collection
    {
        return $this->invoiceRepository->all();
    }

    public function findForShow(int $id): Invoice
    {
        return $this->invoiceRepository->findForShow($id);
    }

    public function findByHash(string $hash): ?Invoice
    {
        return $this->invoiceRepository->findByHash($hash);
    }

    public function create(CreateInvoiceData $data): Invoice
    {
        return DB::transaction(function () use ($data): Invoice {
            $productIds = collect($data->items)->map(static fn ($item): int => $item->productId)->unique()->values()->all();

            /** @var Collection<int, Product> $products */
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            $consecutive = $this->nextConsecutive();
            $qrHash = $this->generateUniqueHash();
            $total = 0.0;

            $invoice = $this->invoiceRepository->create([
                'client_id' => $data->clientId,
                'invoice_date' => $data->invoiceDate ?? now()->toDateTimeString(),
                'total' => 0,
                'consecutive' => $consecutive,
                'qr_hash' => $qrHash,
            ]);

            foreach ($data->items as $item) {
                $product = $products->get($item->productId);
                if ($product === null) {
                    continue;
                }

                $subtotal = round($item->quantity * $item->unitPrice, 2);
                $total += $subtotal;

                $this->invoiceRepository->createItem([
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'product_description' => sprintf('%s (%s)', $product->name, $product->quantity_type),
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unitPrice,
                    'subtotal' => $subtotal,
                ]);
            }

            $invoice->update([
                'total' => round($total, 2),
            ]);

            return $invoice->refresh()->load(['client', 'items']);
        });
    }

    public function delete(Invoice $invoice): void
    {
        $this->invoiceRepository->delete($invoice);
    }

    public function updatePaymentStatus(Invoice $invoice, string $paymentStatus): Invoice
    {
        return $this->invoiceRepository->updatePaymentStatus(
            $invoice,
            $paymentStatus,
            now(),
        );
    }

    private function nextConsecutive(): string
    {
        $last = $this->invoiceRepository->getLastConsecutive();

        if ($last === null || !preg_match('/^FAC-(\d{6})$/', $last, $matches)) {
            return 'FAC-000001';
        }

        $nextNumber = ((int) $matches[1]) + 1;

        return 'FAC-' . str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }

    private function generateUniqueHash(): string
    {
        do {
            $hash = hash('sha256', Str::uuid()->toString() . '|' . microtime(true) . '|' . random_int(1000, 999999));
        } while ($this->invoiceRepository->existsByHash($hash));

        return $hash;
    }
}
