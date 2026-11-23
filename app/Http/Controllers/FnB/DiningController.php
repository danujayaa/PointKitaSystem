<?php

namespace App\Http\Controllers\FnB;

use App\Http\Controllers\Controller;
use App\Models\FnB\DiningArea;
use App\Models\FnB\DiningTable;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DiningController extends Controller
{
    use HasCurrentStore;

    /* ================================================================== */
    /* HALAMAN UTAMA                                                       */
    /* ================================================================== */

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        abort_unless($store->effectiveUsesTable(), 403, 'Fitur meja tidak aktif untuk toko ini.');

        $areas = DiningArea::where('store_id', $store->id)
            ->where('is_active', true)
            ->withCount(['tables' => fn($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $tables = DiningTable::with('area:id,name')
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->when($request->filled('area_id'), fn($q) => $q->where('dining_area_id', $request->input('area_id')))
            ->orderBy('sort_order')
            ->orderBy('table_number')
            ->get();

        return view('dining.index', [
            'store'  => $store,
            'areas'  => $areas,
            'tables' => $tables,
            'activeTab' => $request->input('tab', 'table'),
            'selectedAreaId' => $request->input('area_id'),
            'canManageTableArea' => $this->hasPermission($current, 'dining.manage'),
        ]);
    }

    /* ================================================================== */
    /* AREA                                                                */
    /* ================================================================== */

    public function areaForm(Request $request, ?DiningArea $dining_area = null)
    {
        $current = $this->currentStoreMember();
        abort_unless($current->store->effectiveUsesTable(), 403);

        if ($dining_area) {
            abort_unless((string) $dining_area->store_id === (string) $current->store_id, 404);
        }

        $data = ['area' => $dining_area];

        $view = view('dining.partials._area-form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('dining.area-page', $data);
    }

    public function areaStore(Request $request): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless($current->store->effectiveUsesTable(), 403);

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DiningArea::create([
            'store_id'   => $current->store_id,
            'name'       => $data['name'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active'  => true,
        ]);

        return redirect()
            ->route('dining.index', ['tab' => 'area'])
            ->with('success', 'Area berhasil ditambahkan.');
    }

    public function areaUpdate(Request $request, DiningArea $diningArea): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $diningArea->store_id === (string) $current->store_id, 404);

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $diningArea->update([
            'name'       => $data['name'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('dining.index', ['tab' => 'area'])
            ->with('success', 'Area berhasil diperbarui.');
    }

    public function areaDestroy(DiningArea $diningArea): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $diningArea->store_id === (string) $current->store_id, 404);

        // Cek apakah masih ada meja aktif
        $hasTables = $diningArea->tables()->where('is_active', true)->exists();

        if ($hasTables) {
            throw ValidationException::withMessages([
                'area' => 'Area masih punya meja aktif. Hapus atau pindahkan meja dulu.',
            ]);
        }

        $diningArea->update(['is_active' => false]);

        return redirect()
            ->route('dining.index', ['tab' => 'area'])
            ->with('success', 'Area berhasil dinonaktifkan.');
    }

    /* ================================================================== */
    /* MEJA                                                                */
    /* ================================================================== */

    public function tableForm(Request $request, ?DiningTable $dining_table = null)
    {
        $current = $this->currentStoreMember();
        abort_unless($current->store->effectiveUsesTable(), 403);

        if ($dining_table) {
            abort_unless((string) $dining_table->store_id === (string) $current->store_id, 404);
        }

        $data = [
            'table'    => $dining_table,
            'areas'    => $this->areas($current->store_id),
            'statuses' => $this->statusOptions(),
        ];

        $view = view('dining.partials._table-form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('dining.table-page', $data);
    }

    public function tableStore(Request $request): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless($current->store->effectiveUsesTable(), 403);

        $data = $request->validate([
            'dining_area_id' => [
                'required',
                'uuid',
                Rule::exists('dining_areas', 'id')->where('store_id', $current->store_id),
            ],
            'table_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('dining_tables', 'table_number')
                    ->where('store_id', $current->store_id),
            ],
            'capacity'   => ['required', 'integer', 'min:1', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DiningTable::create([
            'store_id'       => $current->store_id,
            'dining_area_id' => $data['dining_area_id'],
            'table_number'   => $data['table_number'],
            'capacity'       => (int) $data['capacity'],
            'status'         => 'available',
            'sort_order'     => (int) ($data['sort_order'] ?? 0),
            'is_active'      => true,
        ]);

        return redirect()
            ->route('dining.index', ['tab' => 'table'])
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function tableUpdate(Request $request, DiningTable $diningTable): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $diningTable->store_id === (string) $current->store_id, 404);

        $data = $request->validate([
            'dining_area_id' => [
                'required',
                'uuid',
                Rule::exists('dining_areas', 'id')->where('store_id', $current->store_id),
            ],
            'table_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('dining_tables', 'table_number')
                    ->where('store_id', $current->store_id)
                    ->ignore($diningTable->id),
            ],
            'capacity'   => ['required', 'integer', 'min:1', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $diningTable->update([
            'dining_area_id' => $data['dining_area_id'],
            'table_number'   => $data['table_number'],
            'capacity'       => (int) $data['capacity'],
            'sort_order'     => (int) ($data['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('dining.index', ['tab' => 'table'])
            ->with('success', 'Meja berhasil diperbarui.');
    }

    public function tableDestroy(DiningTable $diningTable): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $diningTable->store_id === (string) $current->store_id, 404);

        // Cek apakah sedang ada order aktif yang pakai meja ini
        $occupied = DB::table('order_tables')
            ->join('orders', 'orders.id', '=', 'order_tables.order_id')
            ->where('order_tables.dining_table_id', $diningTable->id)
            ->whereIn('orders.order_status', ['open', 'preparing', 'served'])
            ->exists();

        if ($occupied) {
            throw ValidationException::withMessages([
                'table' => 'Meja sedang dipakai order aktif. Selesaikan order dulu.',
            ]);
        }

        $diningTable->update(['is_active' => false]);

        return redirect()
            ->route('dining.index', ['tab' => 'table'])
            ->with('success', 'Meja berhasil dinonaktifkan.');
    }

    public function tableChangeStatus(Request $request, DiningTable $diningTable): RedirectResponse
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $diningTable->store_id === (string) $current->store_id, 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->statusOptions()))],
        ]);

        $diningTable->update(['status' => $data['status']]);

        return back()->with('success', 'Status meja diperbarui.');
    }

    /* ================================================================== */
    /* HELPERS                                                             */
    /* ================================================================== */

    private function areas(string $storeId): array
    {
        return DiningArea::where('store_id', $storeId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->toArray();
    }

    private function statusOptions(): array
    {
        return [
            'available' => 'Tersedia',
            'occupied'  => 'Dipakai',
            'reserved'  => 'Dipesan',
            'cleaning'  => 'Dibersihkan',
        ];
    }
}
