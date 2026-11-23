<?php

namespace App\Http\Controllers\Retail;

use App\Exports\PurchaseOrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Retail\StorePurchaseOrderRequest;
use App\Models\Inventory\InventoryItem;
use App\Models\Retail\PurchaseOrder;
use App\Models\Retail\Supplier;
use App\Services\Retail\PurchaseOrderService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseOrderController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        private PurchaseOrderService $service,
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();

        $query = PurchaseOrder::where('store_id', $current->store_id)
            ->with(['supplier:id,name', 'creator:id,name'])
            ->withCount('items');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        $purchaseOrders = $query->latest('order_date')->paginate(20)->withQueryString();

        return view('purchase-order.index', [
            'purchaseOrders' => $purchaseOrders,
            'canCreatePO'    => $this->hasPermission($current, 'purchase.order.create'),
            'canUpdatePO'    => $this->hasPermission($current, 'purchase.order.update'),
            'canDeletePO'    => $this->hasPermission($current, 'purchase.order.delete'),
        ]);
    }

    public function create(Request $request)
    {
        $current = $this->currentStoreMember();

        $suppliers = Supplier::where('store_id', $current->store_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $items = InventoryItem::where('store_id', $current->store_id)
            ->orderBy('name')
            ->get(['id', 'name', 'cost_price']);

        $view = view('purchase-order.partials._form', compact('suppliers', 'items'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('purchase-order.form-page', compact('suppliers', 'items'));
    }

    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless($this->hasPermission($current, 'purchase.order.create'), 403);

        try {
            $po = $this->service->store(
                data: $request->validated(),
                storeId: $current->store_id,
                userId: auth()->id(),
            );

            return redirect()
                ->route('purchase-order.index')
                ->with('success', "PO {$po->po_number} berhasil dibuat.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal membuat Purchase Order.')->withInput();
        }
    }

    public function show(Request $request, PurchaseOrder $purchaseOrder)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $purchaseOrder->store_id === (string) $current->store_id, 404);

        $purchaseOrder->load([
            'supplier:id,name,phone,email,address',
            'creator:id,name',
            'items.inventoryItem:id,name',
            'goodsReceipts' => fn($q) => $q->latest('received_date')->limit(10),
        ]);

        $view = view('purchase-order.partials._detail', compact('purchaseOrder'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('purchase-order.show', compact('purchaseOrder'));
    }

    public function edit(Request $request, PurchaseOrder $purchaseOrder)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $purchaseOrder->store_id === (string) $current->store_id, 404);

        if ($purchaseOrder->status !== 'draft') {
            abort(403, 'Hanya PO draft yang bisa diedit.');
        }

        $purchaseOrder->load('items');

        $suppliers = Supplier::where('store_id', $current->store_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $items = InventoryItem::where('store_id', $current->store_id)
            ->orderBy('name')
            ->get(['id', 'name', 'cost_price']);

        $view = view('purchase-order.partials._form', compact('purchaseOrder', 'suppliers', 'items'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('purchase-order.form-page', compact('purchaseOrder', 'suppliers', 'items'));
    }

    public function update(StorePurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $purchaseOrder->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'purchase.order.update'), 403);

        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang bisa diedit.');
        }

        try {
            $this->service->update($purchaseOrder, $request->validated());

            return redirect()
                ->route('purchase-order.index')
                ->with('success', "PO {$purchaseOrder->po_number} berhasil diperbarui.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal memperbarui Purchase Order.')->withInput();
        }
    }

    public function markOrdered(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $purchaseOrder->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'purchase.order.update'), 403);

        try {
            $this->service->markOrdered($purchaseOrder);
            return back()->with('success', 'PO ditandai sudah dipesan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function cancel(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $purchaseOrder->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'purchase.order.update'), 403);

        try {
            $this->service->cancel($purchaseOrder);
            return back()->with('success', 'PO dibatalkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function destroy(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $purchaseOrder->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'purchase.order.delete'), 403);

        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang bisa dihapus. Gunakan Batalkan untuk PO yang sudah dipesan.');
        }

        try {
            $poNumber = $purchaseOrder->po_number;
            $purchaseOrder->items()->delete();
            $purchaseOrder->delete();

            return back()->with('success', "PO {$poNumber} berhasil dihapus.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menghapus Purchase Order.');
        }
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new PurchaseOrderExport($current->store_id, $request),
            'purchase-order-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
