<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Clientes\Models\Client;
use App\Modules\Envios\DTOs\CreateShipmentData;
use App\Modules\Envios\DTOs\ShipmentItemData;
use App\Modules\Envios\Models\Shipment;
use App\Modules\Envios\Requests\StoreShipmentRequest;
use App\Modules\Envios\Services\InsufficientStockException;
use App\Modules\Envios\Services\ShipmentService;
use App\Modules\Inventario\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShipmentWebController extends Controller
{
    public function __construct(private readonly ShipmentService $shipmentService)
    {
    }

    public function index(): View
    {
        return view('shipments.index', [
            'shipments' => $this->shipmentService->paginate(100),
        ]);
    }

    public function create(): View
    {
        return view('shipments.create', [
            'clients' => Client::query()->orderBy('name')->get(),
            'products' => Product::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $safe = $request->safe();
        $items = collect($safe->input('items', []))
            ->filter(static fn (array $item): bool => (float) ($item['quantity'] ?? 0) > 0)
            ->map(static fn (array $item): ShipmentItemData => new ShipmentItemData(
                productId: (int) $item['product_id'],
                quantity: (float) $item['quantity'],
            ))
            ->values()
            ->all();

        if (count($items) === 0) {
            return back()->withInput()->withErrors(['items' => 'Selecciona al menos un producto con cantidad mayor que cero.']);
        }

        try {
            $shipment = $this->shipmentService->create(new CreateShipmentData(
                clientId: $safe->input('client_id') !== null && $safe->input('client_id') !== '' ? (int) $safe->input('client_id') : null,
                userId: Auth::id(),
                remarks: $safe->input('remarks'),
                sentAt: $safe->input('sent_at', now()->toDateTimeString()),
                items: $items,
            ));
        } catch (InsufficientStockException $exception) {
            return back()->withInput()->withErrors(['items' => $exception->getMessage()]);
        }

        return redirect()->route('web.shipments.show', $shipment->id)->with('success', 'Envio creado y stock actualizado.');
    }

    public function show(Shipment $shipment): View
    {
        return view('shipments.show', [
            'shipment' => $shipment->load(['client', 'items.product']),
        ]);
    }

    public function print(Shipment $shipment): View
    {
        return view('shipments.print', [
            'shipment' => $shipment->load(['client', 'items.product']),
        ]);
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $this->shipmentService->delete($shipment);

        return redirect()
            ->route('web.shipments.index')
            ->with('success', 'Envio eliminado y cantidades devueltas al inventario.');
    }
}
