<?php

namespace App\Modules\Envios\Services;

use App\Modules\Clientes\Services\ClientService;
use App\Modules\Envios\DTOs\CreateShipmentData;
use App\Modules\Envios\Models\Shipment;
use App\Modules\Envios\Repositories\ShipmentRepository;
use App\Modules\Inventario\Repositories\ProductRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ShipmentService
{
    public function __construct(
        private readonly ShipmentRepository $shipmentRepository,
        private readonly ProductRepository $productRepository,
        private readonly ClientService $clientService,
    ) {
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->shipmentRepository->paginate($perPage);
    }

    public function findOrFail(int $id): Shipment
    {
        return $this->shipmentRepository->findOrFail($id);
    }

    public function create(CreateShipmentData $data): Shipment
    {
        return DB::transaction(function () use ($data): Shipment {
            if ($data->clientId !== null) {
                $this->clientService->findOrFail($data->clientId);
            }

            $productIds = array_map(
                static fn ($item) => $item->productId,
                $data->items,
            );

            $products = $this->productRepository->findByIdsForUpdate($productIds)->keyBy('id');

            $totalItems = 0;
            $itemRows = [];

            foreach ($data->items as $item) {
                $product = $products->get($item->productId);

                if ($product === null) {
                    throw new InsufficientStockException("Producto {$item->productId} no encontrado.");
                }

                $stockBefore = (float) $product->quantity;
                if ($item->quantity > $stockBefore) {
                    throw new InsufficientStockException("Stock insuficiente para {$product->name}.");
                }

                $stockAfter = $stockBefore - $item->quantity;
                $product->update(['quantity' => $stockAfter]);

                $totalItems++;
                $itemRows[] = [
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'quantity_type' => $product->quantity_type,
                    'product_name_snapshot' => $product->name,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                ];
            }

            $shipment = $this->shipmentRepository->create([
                'ticket_number' => $this->generateTicketNumber(),
                'client_id' => $data->clientId,
                'user_id' => $data->userId,
                'sent_at' => $data->sentAt,
                'total_items' => $totalItems,
                'remarks' => $data->remarks,
            ]);

            $shipment->items()->createMany($itemRows);

            return $shipment->load(['client', 'items.product']);
        });
    }

    public function delete(Shipment $shipment): void
    {
        DB::transaction(function () use ($shipment): void {
            $shipment->loadMissing('items');

            $productIds = $shipment->items
                ->pluck('product_id')
                ->unique()
                ->values()
                ->all();

            if (count($productIds) > 0) {
                $products = $this->productRepository->findByIdsForUpdate($productIds)->keyBy('id');

                foreach ($shipment->items as $item) {
                    $product = $products->get($item->product_id);

                    if ($product === null) {
                        continue;
                    }

                    $product->update([
                        'quantity' => (float) $product->quantity + (float) $item->quantity,
                    ]);
                }
            }

            $shipment->delete();
        });
    }

    private function generateTicketNumber(): string
    {
        return sprintf('ENV-%s-%04d', now()->format('YmdHis'), random_int(1, 9999));
    }
}
