<?php

namespace App\Http\Controllers\Inventory;

use App\Exports\StockOpnameExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreStockOpnameRequest;
use App\Models\Inventory\InventoryItem;
use App\Models\Retail\StockOpname;
use App\Services\Inventory\StockOpnameService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class StockOpnameController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        private StockOpnameService $service,
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();

        $opnames = StockOpname::where('store_id', $current->store_id)
            ->with(['creator:id,name', 'approver:id,name'])
            ->latest('opname_date')
            ->paginate(20);

        return view('stock-opname.index', [
            'opnames'      => $opnames,
            'canCreate'    => $this->hasPermission($current, 'stock.opname.create'),
        ]);
    }

    public function create(Request $request)
    {
        $current = $this->currentStoreMember();

        $items = InventoryItem::where('store_id', $current->store_id)
            ->orderBy('name')
            ->get(['id', 'name', 'stock']);

        $view = view('stock-opname.partials._form', compact('items'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('stock-opname.form-page', compact('items'));
    }

    public function store(StoreStockOpnameRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless($this->hasPermission($current, 'inventory.stock.adjust'), 403);

        try {
            $opname = $this->service->store(
                data: $request->validated(),
                storeId: $current->store_id,
                userId: auth()->id(),
            );

            return redirect()
                ->route('stock-opname.show', $opname->id)
                ->with('success', 'Stock opname berhasil dibuat (draft).');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal membuat stock opname.')->withInput();
        }
    }

    public function show(Request $request, StockOpname $stockOpname)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $stockOpname->store_id === (string) $current->store_id, 404);

        $stockOpname->load([
            'creator:id,name',
            'approver:id,name',
            'items.inventoryItem:id,name,stock',
        ]);

        $view = view('stock-opname.show', [
            'stockOpname'      => $stockOpname,
            'canApprove'   => $this->hasPermission($current, 'stock.opname.approve'),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('stock-opname.show', [
            'stockOpname'      => $stockOpname,
            'canApprove'   => $this->hasPermission($current, 'stock.opname.approve'),
        ]);
    }

    public function approve(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $stockOpname->store_id === (string) $current->store_id, 404);

        // Approval hanya owner/manager
        abort_unless($this->hasPermission($current, 'stock.opname.approve'), 403);

        try {
            $this->service->approve($stockOpname, auth()->id());

            return back()->with('success', 'Stock opname disetujui. Stok telah disesuaikan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal menyetujui stock opname.');
        }
    }

    public function cancel(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $stockOpname->store_id === (string) $current->store_id, 404);

        try {
            $this->service->cancel($stockOpname);
            return back()->with('success', 'Stock opname dibatalkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal membatalkan stock opname.');
        }
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new StockOpnameExport($current->store_id, $request),
            'stock-opname-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
