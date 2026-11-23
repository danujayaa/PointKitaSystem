<?php

namespace App\Http\Controllers\Inventory;

use App\Exports\InventoryExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\ChangeStockRequest;
use App\Http\Requests\Inventory\InventoryRequest;
use App\Models\Inventory\InventoryItem;
use App\Models\Retail\Supplier;
use App\Services\Inventory\InventoryService;
use App\Services\Inventory\InventoryStatisticService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class InventoryController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected InventoryService $inventoryService,
        protected InventoryStatisticService $statisticService
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $items      = $this->inventoryService->paginate($store, $request);
        $categories = $this->inventoryService->categories($store);
        $summary    = $this->statisticService->summary($store);

        return view('stock.index', [
            'store'              => $store,
            'items'              => $items,
            'categories'         => $categories,
            'totalItem'          => $summary['totalItem'],
            'stockAman'          => $summary['stockAman'],
            'stockMenipis'       => $summary['stockMenipis'],
            'stockHabis'         => $summary['stockHabis'],
            'canManageInventory' => $this->hasPermission($current, 'inventory.manage'),
            'canAdjustStock'     => $this->hasPermission($current, 'inventory.stock.adjust'),
        ]);
    }

    /**
     * Form create & edit — satu method.
     * Route: GET /inventory/create → $inventory = null
     *        GET /inventory/{inventory}/edit → $inventory = model
     */
    public function form(Request $request, ?InventoryItem $inventory = null)
    {
        $current = $this->currentStoreMember();
        $current->loadMissing('store.businessType');

        abort_unless($this->hasPermission($current, 'inventory.manage'), 403);

        if ($inventory) {
            abort_unless((string) $inventory->store_id === (string) $current->store_id, 404);
        }

        $data = [
            'inventory'    => $inventory,
            'categories'   => $this->inventoryService->categories($current->store),
            'units'        => $this->inventoryService->units($current->store),
            'suppliers'    => $this->suppliers($current->store),
            'cost_methods' => $this->costMethods(),
            'form_fields'  => $this->inventoryService->formFieldsForBusinessType(
                $current->store->businessType?->slug
            ),
        ];

        $view = view('stock.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('stock.form-page', $data);
    }

    /**
     * Form kelola stok — partial untuk modal.
     */
    public function stockForm(Request $request, InventoryItem $inventory)
    {
        $current = $this->currentStoreMember();

        abort_unless((string) $inventory->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'inventory.stock.adjust'), 403);

        $inventory->load('unit');

        $data = [
            'inventory' => $inventory,
        ];

        $view = view('stock.partials._stock', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('stock.stock-page', $data);
    }

    public function store(InventoryRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless($this->hasPermission($current, 'inventory.manage'), 403);

        try {
            $this->inventoryService->create($request->validated(), $current->store);

            return redirect()
                ->route('inventory.index')
                ->with('success', 'Barang berhasil ditambahkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menambahkan barang.');
        }
    }

    public function update(InventoryRequest $request, InventoryItem $inventory): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless((string) $inventory->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'inventory.manage'), 403);

        try {
            $result = $this->inventoryService->update(
                $current->store,
                $inventory,
                $request->validated()
            );

            return back()->with($result['updated'] ? 'success' : 'info', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui barang.');
        }
    }

    public function destroy(InventoryItem $inventory): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless((string) $inventory->store_id === (string) $current->store_id, 404);
        abort_unless($this->hasPermission($current, 'inventory.manage'), 403);

        try {
            $this->inventoryService->delete($inventory);

            return back()->with('success', 'Barang berhasil dihapus.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Terjadi kesalahan saat menghapus barang.');
        }
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new InventoryExport($current->store_id, $request),
            'inventory-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function changeStock(ChangeStockRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless($this->hasPermission($current, 'inventory.stock.adjust'), 403);

        try {
            $item = InventoryItem::where('store_id', $current->store_id)
                ->findOrFail($request->input('inventory_item_id'));

            $type = $request->input('type');

            $this->inventoryService->changeStock(
                item: $item,
                type: $type,
                quantity: $request->filled('quantity')
                    ? (float) $request->input('quantity')
                    : null,
                stockActual: $request->filled('stock_actual')
                    ? (float) $request->input('stock_actual')
                    : null,
                notes: $request->input('notes'),
                reasonCode: $type === 'in' ? 'manual_in' : 'manual_adjustment',
                movementDate: now(),
            );

            return back()->with(
                'success',
                $type === 'in'
                    ? 'Stok berhasil ditambahkan.'
                    : 'Stok berhasil disesuaikan.'
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Terjadi kesalahan saat mengubah stok.');
        }
    }

    /* ------------------------------------------------------------------ */

    private function suppliers($store)
    {
        return Supplier::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function costMethods(): array
    {
        return [
            'fifo'    => 'FIFO (First In First Out)',
            'average' => 'Average (Rata-rata)',
            'lifo'    => 'LIFO (Last In First Out)',
        ];
    }
}
