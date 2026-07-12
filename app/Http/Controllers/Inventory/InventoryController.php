<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\Unit;
use App\Models\Store\StoreMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    private function getStore()
    {
        return StoreMember::where('user_id', Auth::id())
            ->firstOrFail()
            ->store;
    }

    public function index(Request $request)
    {
        $store = $this->getStore();

        $query = InventoryItem::query()
            ->where('store_id', $store->id)
            ->where('is_active', true);

        // Search
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik
        $totalItem = InventoryItem::where('store_id', $store->id)->count();

        $stockAman = InventoryItem::where('store_id', $store->id)
            ->whereColumn('stock', '>', 'min_stock')
            ->count();

        $stockMenipis = InventoryItem::where('store_id', $store->id)
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('stock', '>', 0)
            ->count();

        $stockHabis = InventoryItem::where('store_id', $store->id)
            ->where('stock', 0)
            ->count();

        $categories = InventoryCategory::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $unitsInventory = Unit::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('stock.index', compact(
            'items',
            'totalItem',
            'stockAman',
            'stockMenipis',
            'stockHabis',
            'categories',
            'unitsInventory'
        ));
    }

    public function store(Request $request)
    {
        $store = $this->getStore();

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'category_id'   => 'required|exists:inventory_categories,id',
            'unit_id'       => 'required|exists:units,id',
            'stock'     => 'required|numeric|min:0',
            'min_stock'  => 'required|numeric|min:0',
            'cost_price'    => 'required',
            'supplier'      => 'nullable|string|max:100',
        ]);

        $validated['store_id'] = $store->id;

        $validated['cost_price'] = preg_replace('/[^\d]/', '', $validated['cost_price']);

        InventoryItem::create($validated);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    public function update(
        Request $request,
        InventoryItem $inventory
    ) {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:inventory_categories,id',
            'unit_id'     => 'required|exists:units,id',
            'stock'       => 'required|numeric|min:0',
            'min_stock'   => 'required|numeric|min:0',
            'cost_price'  => 'required',
            'supplier'    => 'nullable|string|max:255',
        ]);

        $validated['cost_price'] = preg_replace('/[^\d]/', '', $validated['cost_price']);

        $changes = [];

        foreach ($validated as $field => $value) {
            if ($inventory->{$field} != $value) {
                $changes[$field] = $value;
            }
        }

        if (!empty($changes)) {
            $inventory->update($changes);

            return back()->with(
                'success',
                'Barang berhasil diperbarui.'
            );
        }

        return back()->with(
            'info',
            'Tidak ada perubahan data.'
        );
    }

    public function destroy($id)
    {
        $inventory = InventoryItem::where(
            'store_id',
            $this->getStore()->id
        )
        ->findOrFail($id);


        $inventory->update([
            'is_active' => false,
        ]);


        return back()->with(
            'success',
            'Barang berhasil dihapus.'
        );
    }
}
