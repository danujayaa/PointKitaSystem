<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\InventoryCategoryRequest;
use App\Http\Requests\Inventory\UnitRequest;
use App\Models\Inventory\InventoryCategory;
use App\Models\Product\Unit;
use App\Services\Inventory\InventoryCategoryService;
use App\Services\Inventory\UnitService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventorySettingsController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected InventoryCategoryService $categoryService,
        protected UnitService $unitService
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();
        $current->loadMissing('store.businessType');

        $store = $current->store;

        $categories = $this->categoryService->paginate($store, $request, 'category_page');
        $units      = $this->unitService->paginate($store, $request, 'unit_page');

        return view('inventory-settings.index', [
            'categories'        => $categories,
            'units'             => $units,
            'activeTab'         => $request->input('tab', 'category'),
            'categoryTypes'     => $this->categoryService->typesForBusinessType(
                $store->businessType?->slug
            ),
            'canManageCategory' => $this->hasPermission($current, 'inventory.category.manage'),
            'canManageUnit'     => $this->hasPermission($current, 'inventory.unit.manage'),
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Kategori                                                            */
    /* ------------------------------------------------------------------ */

    public function categoryForm(Request $request, ?InventoryCategory $inventory_category = null)
    {
        $current = $this->currentStoreMember();
        $current->loadMissing('store.businessType');

        abort_unless($this->hasPermission($current, 'inventory.category.manage'), 403);

        if ($inventory_category) {
            abort_unless((string) $inventory_category->store_id === (string) $current->store_id, 404);
        }

        $data = [
            'category'   => $inventory_category,
            'categories' => $this->categoryService->allForSelect(
                $current->store,
                excludeId: $inventory_category?->id
            ),
            'types' => $this->categoryService->typesForBusinessType(
                $current->store->businessType?->slug
            ),
        ];

        $view = view('inventory-settings.partials._category-form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('inventory-settings.category-page', $data);
    }

    public function categoryStore(InventoryCategoryRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            $this->hasPermission($current, 'inventory.category.manage'),
            403
        );

        try {
            $this->categoryService->create($current->store, $request->validated());

            return redirect()
                ->route('inventory-settings.index', ['tab' => 'category'])
                ->with('success', 'Kategori berhasil ditambahkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function categoryUpdate(
        InventoryCategoryRequest $request,
        InventoryCategory $inventory_category
    ): RedirectResponse {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $inventory_category->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'inventory.category.manage'),
            403
        );

        try {
            $result = $this->categoryService->update($inventory_category, $request->validated());

            return redirect()
                ->route('inventory-settings.index', ['tab' => 'category'])
                ->with($result['updated'] ? 'success' : 'info', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function categoryDestroy(InventoryCategory $inventory_category): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $inventory_category->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'inventory.category.manage'),
            403
        );

        try {
            $this->categoryService->delete($inventory_category);

            return redirect()
                ->route('inventory-settings.index', ['tab' => 'category'])
                ->with('success', 'Kategori berhasil dinonaktifkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    /* ------------------------------------------------------------------ */
    /* Satuan                                                              */
    /* ------------------------------------------------------------------ */

    public function unitForm(Request $request, ?Unit $inventory_unit = null)
    {
        $current = $this->currentStoreMember();

        abort_unless($this->hasPermission($current, 'inventory.unit.manage'), 403);

        if ($inventory_unit) {
            abort_unless((string) $inventory_unit->store_id === (string) $current->store_id, 404);
        }

        $data = [
            'unit'  => $inventory_unit,
            'units' => $this->unitService->allForSelect(
                $current->store,
                excludeId: $inventory_unit?->id
            ),
        ];

        $view = view('inventory-settings.partials._unit-form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('inventory-settings.unit-page', $data);
    }

    public function unitStore(UnitRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            $this->hasPermission($current, 'inventory.unit.manage'),
            403
        );

        try {
            $this->unitService->create($current->store, $request->validated());

            return redirect()
                ->route('inventory-settings.index', ['tab' => 'unit'])
                ->with('success', 'Satuan berhasil ditambahkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function unitUpdate(UnitRequest $request, Unit $inventory_unit): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $inventory_unit->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'inventory.unit.manage'),
            403
        );

        try {
            $result = $this->unitService->update($inventory_unit, $request->validated());

            return redirect()
                ->route('inventory-settings.index', ['tab' => 'unit'])
                ->with($result['updated'] ? 'success' : 'info', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function unitDestroy(Unit $inventory_unit): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $inventory_unit->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'inventory.unit.manage'),
            403
        );

        try {
            $this->unitService->delete($inventory_unit);

            return redirect()
                ->route('inventory-settings.index', ['tab' => 'unit'])
                ->with('success', 'Satuan berhasil dinonaktifkan.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }
}
