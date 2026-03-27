<?php

namespace App\Modules\Envios\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Envios\DTOs\CreateShipmentData;
use App\Modules\Envios\DTOs\ShipmentItemData;
use App\Modules\Envios\Requests\StoreShipmentRequest;
use App\Modules\Envios\Services\ShipmentService;
use Illuminate\Http\JsonResponse;

class ShipmentController extends Controller
{
    public function __construct(private readonly ShipmentService $shipmentService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->shipmentService->paginate());
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $data = $request->safe();
        $items = array_map(
            static fn (array $item) => new ShipmentItemData(
                productId: (int) $item['product_id'],
                quantity: (float) $item['quantity'],
            ),
            $data->input('items', []),
        );

        $shipment = $this->shipmentService->create(new CreateShipmentData(
            clientId: $data->input('client_id') !== null ? (int) $data->input('client_id') : null,
            remarks: $data->input('remarks'),
            sentAt: $data->input('sent_at', now()->toDateTimeString()),
            items: $items,
        ));

        return response()->json($shipment, 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->shipmentService->findOrFail($id));
    }
}
