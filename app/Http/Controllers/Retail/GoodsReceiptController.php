<?php

namespace App\Http\Controllers\Retail;

use App\Exports\GoodReceiptExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Retail\StoreGoodsReceiptRequest;
use App\Models\Inventory\InventoryItem;
use App\Models\Retail\GoodsReceipt;
use App\Models\Retail\PurchaseOrder;
use App\Models\Retail\Supplier;
use App\Services\Retail\GoodsReceiptService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class GoodsReceiptController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        private GoodsReceiptService $service,
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();

        $receipts = GoodsReceipt::where('store_id', $current->store_id)
            ->with(['supplier:id,name', 'purchaseOrder:id,po_number', 'receiver:id,name'])
            ->latest('received_date')
            ->paginate(20);

        return view('goods-receipt.index', [
            'receipts' => $receipts,
            'canManageReceipt' => $this->hasPermission($current, 'goods.receipt.create'),
        ]);
    }

    public function create(Request $request): View
    {
        $current = $this->currentStoreMember();

        $suppliers = Supplier::where('store_id', $current->store_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $items = InventoryItem::where('store_id', $current->store_id)
            ->orderBy('name')
            ->get(['id', 'name', 'unit_id']);

        $purchaseOrders = PurchaseOrder::where('store_id', $current->store_id)
            ->whereIn('status', ['ordered', 'partial'])
            ->orderByDesc('order_date')
            ->get(['id', 'po_number', 'supplier_id']);

        $view = view('goods-receipt.partials._form', compact('suppliers', 'items', 'purchaseOrders'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('goods-receipt.form-page', compact('suppliers', 'items', 'purchaseOrders'));
    }

    public function store(StoreGoodsReceiptRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless($this->hasPermission($current, 'inventory.stock.adjust'), 403);

        try {
            $receipt = $this->service->store(
                data: $request->validated(),
                storeId: $current->store_id,
                userId: auth()->id(),
            );

            return redirect()
                ->route('goods-receipt.show', $receipt->id)
                ->with('success', 'Penerimaan barang berhasil disimpan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menyimpan penerimaan barang.')->withInput();
        }
    }

    public function show(Request $request, GoodsReceipt $goodsReceipt)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $goodsReceipt->store_id === (string) $current->store_id, 404);

        $goodsReceipt->load([
            'supplier:id,name',
            'purchaseOrder:id,po_number',
            'receiver:id,name',
            'items.inventoryItem:id,name',
        ]);

        $view = view('goods-receipt.partials._detail', compact('goodsReceipt'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('goods-receipt.show', compact('goodsReceipt'));
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new GoodReceiptExport($current->store_id, $request),
            'penerimaan-barang-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
