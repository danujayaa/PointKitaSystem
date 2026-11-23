<?php

namespace App\Services\Product;

use App\Models\Core\Store;
use App\Models\FnB\ModifierGroup;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Product\Category;
use App\Models\Product\Product;
use App\Models\Product\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public function paginate(Store $store, Request $request)
    {
        return Product::query()
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->when(
                $request->filled('q'),
                fn($q) =>
                $q->where('name', 'like', '%' . trim($request->input('q')) . '%')
            )
            ->when(
                $request->filled('category_id'),
                fn($q) =>
                $q->where('category_id', $request->input('category_id'))
            )
            ->when(
                $request->filled('product_kind'),
                fn($q) =>
                $q->where('product_kind', $request->input('product_kind'))
            )
            ->with(['category', 'unit', 'inventoryItem'])
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();
    }

    public function create(Store $store, array $data): Product
    {
        return DB::transaction(function () use ($store, $data) {

            $data['store_id']    = $store->id;
            $data['price']       = (int) preg_replace('/[^\d]/', '', $data['price'] ?? 0);
            $data['track_stock'] = ! empty($data['track_stock']);

            // Ambil data relasi terpisah
            $bom             = $data['inventory_items'] ?? [];
            $variants        = $data['variants'] ?? [];
            $modifierGroupIds = $data['modifier_group_ids'] ?? [];

            unset($data['inventory_items'], $data['variants'], $data['modifier_group_ids']);

            // Validasi
            $this->assertBelongsToStore(Category::class, $data['category_id'] ?? null, $store);
            $this->assertBelongsToStore(Unit::class, $data['unit_id'] ?? null, $store);

            if ($data['product_kind'] === 'menu' && $data['track_stock']) {
                $this->assertInventoryOwned($store, $bom);
            }

            $product = Product::create($data);

            if ($data['product_kind'] === 'menu' && $data['track_stock']) {
                $this->syncBom($product, $bom);
            }

            if ($data['product_kind'] === 'retail' && $data['track_stock']) {
                $this->ensureRetailInventoryItem($store, $product);
            }

            // Varian & modifier
            if ($store->effectiveUsesVariant()) {
                $this->syncVariants($product, $variants);
            }

            if ($store->effectiveUsesModifier()) {
                $this->syncModifierGroups($product, $modifierGroupIds);
            }

            return $product;
        });
    }

    public function update(Store $store, Product $product, array $data): array
    {
        return DB::transaction(function () use ($store, $product, $data) {

            abort_unless((string) $product->store_id === (string) $store->id, 404);

            $data['price']       = (int) preg_replace('/[^\d]/', '', $data['price'] ?? '0');
            $data['track_stock'] = ! empty($data['track_stock']);

            // Ambil data relasi terpisah
            $bom              = $data['inventory_items'] ?? [];
            $variants         = $data['variants'] ?? null;
            $modifierGroupIds = $data['modifier_group_ids'] ?? null;

            unset($data['inventory_items'], $data['variants'], $data['modifier_group_ids']);

            // === DETEKSI PERUBAHAN FIELD ===
            $changes = [];

            $fillable = [
                'category_id',
                'unit_id',
                'product_kind',
                'name',
                'description',
                'price',
                'cost_price',
                'sku',
                'barcode',
                'image_url',
                'track_stock',
                'allow_negative_stock',
                'min_stock',
                'preparation_time',
                'is_sellable',
                'has_variants',
                'is_active',
                'sort_order',
            ];

            foreach ($fillable as $field) {
                if (array_key_exists($field, $data) && (string) $product->{$field} !== (string) $data[$field]) {
                    $changes[$field] = $data[$field];
                }
            }

            if (! empty($changes)) {
                $product->update($changes);
            }

            // BOM
            $inventoryChanged = false;
            if (($data['product_kind'] ?? $product->product_kind) === 'menu') {
                $inventoryChanged = $this->syncBom($product, $data['track_stock'] ? $bom : []);
            }

            if (($data['product_kind'] ?? $product->product_kind) === 'retail' && $data['track_stock']) {
                $this->ensureRetailInventoryItem($store, $product);
            }

            // Varian & modifier
            $variantChanged  = false;
            $modifierChanged = false;

            if ($variants !== null && $store->effectiveUsesVariant()) {
                $this->syncVariants($product, $variants);
                $variantChanged = true;
            }

            if ($modifierGroupIds !== null && $store->effectiveUsesModifier()) {
                $this->syncModifierGroups($product, $modifierGroupIds);
                $modifierChanged = true;
            }

            return [
                'updated' => ! empty($changes) || $inventoryChanged || $variantChanged || $modifierChanged,
                'message' => (! empty($changes) || $inventoryChanged || $variantChanged || $modifierChanged)
                    ? 'Produk berhasil diperbarui.'
                    : 'Tidak ada perubahan data.',
            ];
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            $product->update(['is_active' => false]);
            $product->bomItems()->detach();
            $product->inventoryItem?->update(['is_active' => false]);
        });
    }

    private function assertBelongsToStore(string $modelClass, ?string $id, Store $store): void
    {
        if (empty($id)) return;
        abort_unless(
            $modelClass::where('id', $id)->where('store_id', $store->id)->exists(),
            404
        );
    }

    private function assertInventoryOwned(Store $store, array $items): void
    {
        $ids = collect($items)->pluck('inventory_item_id')->filter()->unique()->values();
        if ($ids->isEmpty()) return;

        $owned = InventoryItem::where('store_id', $store->id)->whereIn('id', $ids)->count();
        abort_unless($owned === $ids->count(), 404);
    }

    private function syncBom(Product $product, array $items): bool
    {
        $new = [];
        foreach ($items as $item) {
            if (empty($item['inventory_item_id']) || empty($item['quantity'])) continue;

            $new[$item['inventory_item_id']] = [
                'quantity'         => (float) $item['quantity'],
                'yield_quantity'   => (float) ($item['yield_quantity'] ?? 1),
                'waste_percentage' => (float) ($item['waste_percentage'] ?? 0),
                'is_optional'      => ! empty($item['is_optional']),
                'sort_order'       => (int) ($item['sort_order'] ?? 0),
            ];
        }

        $old = $product->bomItems()
            ->get()
            ->mapWithKeys(fn($i) => [
                $i->id => [
                    'quantity'         => (float) $i->pivot->quantity,
                    'yield_quantity'   => (float) $i->pivot->yield_quantity,
                    'waste_percentage' => (float) $i->pivot->waste_percentage,
                    'is_optional'      => (bool) $i->pivot->is_optional,
                    'sort_order'       => (int) $i->pivot->sort_order,
                ],
            ])
            ->toArray();

        $changed = $old != $new;
        $product->bomItems()->sync($new);
        return $changed;
    }

    private function ensureRetailInventoryItem(Store $store, Product $product): void
    {
        if ($product->inventoryItem) return;

        $category = InventoryCategory::where('store_id', $store->id)
            ->where('is_active', true)
            ->first();

        if (! $category) {
            throw ValidationException::withMessages([
                'product_kind' => 'Buat kategori inventori terlebih dahulu untuk produk retail.',
            ]);
        }

        InventoryItem::create([
            'store_id'    => $store->id,
            'product_id'  => $product->id,
            'category_id' => $category->id,
            'unit_id'     => $product->unit_id,
            'name'        => $product->name,
            'sku'         => $product->sku,
            'barcode'     => $product->barcode,
            'stock'       => 0,
            'min_stock'   => $product->min_stock,
            'is_active'   => true,
        ]);
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $existingIds = [];

        foreach ($variants as $i => $v) {
            if (empty($v['name'])) continue;

            $data = [
                'name'             => $v['name'],
                'sku'              => !empty($v['sku']) ? $v['sku'] : null,
                'price_adjustment' => (float) ($v['price_adjustment'] ?? 0),
                'sort_order'       => $i,
                'is_active'        => true,
            ];

            if (!empty($v['id'])) {
                $variant = $product->variants()->find($v['id']);
                if ($variant) {
                    $variant->update($data);
                    $existingIds[] = $variant->id;
                }
            } else {
                $variant = $product->variants()->create($data);
                $existingIds[] = $variant->id;
            }
        }

        // Nonaktifkan varian yang tidak dikirim (jangan hapus — biar histori aman)
        $product->variants()
            ->whereNotIn('id', $existingIds)
            ->update(['is_active' => false]);

        // Update has_variants
        $product->update([
            'has_variants' => $product->variants()->where('is_active', true)->exists(),
        ]);
    }

    private function syncModifierGroups(Product $product, array $groupIds): void
    {
        $validIds = ModifierGroup::where('store_id', $product->store_id)
            ->whereIn('id', $groupIds)
            ->pluck('id')
            ->all();

        $product->modifierGroups()->sync($validIds);
    }
}
