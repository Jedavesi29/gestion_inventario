<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Clientes\Models\Client;
use App\Modules\Envios\Models\Shipment;
use App\Modules\Inventario\Models\Product;
use App\Modules\Notas\Models\MovementNote;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $chartProducts = Product::select('id', 'name', 'quantity')
            ->withSum('shipmentItems', 'quantity')
            ->orderBy('name')
            ->get();

        $totalStock   = $chartProducts->sum(fn($p) => (float) $p->quantity);
        $totalShipped = $chartProducts->sum(fn($p) => (float) ($p->shipment_items_sum_quantity ?? 0));
        $totalManaged = $totalStock + $totalShipped;

        return view('dashboard', [
            'totalClients'   => Client::query()->count(),
            'totalProducts'  => Product::query()->count(),
            'totalShipments' => Shipment::query()->count(),
            'totalNotes'     => MovementNote::query()->count(),
            'lowStockProducts' => Product::query()->where('quantity', '<=', 5)->orderBy('quantity')->limit(5)->get(),
            'chartProducts'  => $chartProducts,
            'totalStock'     => $totalStock,
            'totalShipped'   => $totalShipped,
            'totalManaged'   => $totalManaged,
        ]);
    }
}
