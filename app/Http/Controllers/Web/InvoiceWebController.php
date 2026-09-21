<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Clientes\Models\Client;
use App\Modules\Facturacion\DTOs\CreateInvoiceData;
use App\Modules\Facturacion\DTOs\CreateInvoiceItemData;
use App\Modules\Facturacion\Models\Invoice;
use App\Modules\Facturacion\Requests\StoreInvoiceRequest;
use App\Modules\Facturacion\Services\InvoiceService;
use App\Modules\Inventario\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InvoiceWebController extends Controller
{
    public function __construct(private readonly InvoiceService $invoiceService)
    {
    }

    public function index(): View
    {
        return view('invoices.index', [
            'invoices' => $this->invoiceService->paginateCurrentMonth(100),
        ]);
    }

    public function history(): View
    {
        return view('invoices.history', [
            'invoices' => $this->invoiceService->all(),
        ]);
    }

    public function create(): View
    {
        return view('invoices.create', [
            'clients' => Client::query()->orderBy('name')->get(),
            'products' => Product::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $safe = $request->safe();

        $items = collect($safe->input('items', []))
            ->filter(static fn (array $item): bool => (float) ($item['quantity'] ?? 0) > 0)
            ->map(static fn (array $item): CreateInvoiceItemData => new CreateInvoiceItemData(
                productId: (int) $item['product_id'],
                quantity: (float) $item['quantity'],
                unitPrice: (float) $item['unit_price'],
            ))
            ->values()
            ->all();

        if ($items === []) {
            return back()->withInput()->withErrors([
                'items' => 'Debes agregar al menos un producto con cantidad mayor a cero.',
            ]);
        }

        $invoice = $this->invoiceService->create(new CreateInvoiceData(
            clientId: (int) $safe->input('client_id'),
            invoiceDate: $safe->input('invoice_date'),
            items: $items,
        ));

        return redirect()->route('web.invoices.show', $invoice)->with('success', 'Factura generada correctamente.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice = $this->invoiceService->findForShow((int) $invoice->id);

        return view('invoices.show', [
            'invoice' => $invoice,
            'qrSvg' => $this->buildQrSvg($invoice),
        ]);
    }

    public function print(Invoice $invoice): View
    {
        $invoice = $this->invoiceService->findForShow((int) $invoice->id);

        return view('invoices.print', [
            'invoice' => $invoice,
            'qrSvg' => $this->buildQrSvg($invoice),
        ]);
    }

    public function pdf(Invoice $invoice)
    {
        $invoice = $this->invoiceService->findForShow((int) $invoice->id);

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'qrSvg' => $this->buildQrSvg($invoice),
        ])->setPaper('a4');

        return $pdf->download('factura_' . $invoice->consecutive . '.pdf');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->invoiceService->delete($invoice);

        return redirect()->route('web.invoices.index')->with('success', 'Factura eliminada correctamente.');
    }

    public function updatePaymentStatus(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:S,N'],
        ]);

        $this->invoiceService->updatePaymentStatus($invoice, $validated['payment_status']);

        return back()->with('success', 'Estado de pago actualizado correctamente.');
    }

    public function validatePublic(string $hash): View
    {
        $invoice = $this->invoiceService->findByHash($hash);

        return view('invoices.validate', [
            'invoice' => $invoice,
            'isValid' => $invoice !== null,
        ]);
    }

    private function buildQrSvg(Invoice $invoice): string
    {
        return (string) QrCode::size(150)->generate(route('web.invoices.validate', $invoice->qr_hash));
    }
}
