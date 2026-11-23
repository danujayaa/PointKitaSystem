<?php

namespace App\Services\Inventory;

use App\Models\Core\Store;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Product\Unit;
use Illuminate\Http\Request;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class InventoryService
{
    public const MUTATION_TYPES = ['in', 'out', 'adjustment', 'initial'];
    public const COST_METHODS   = ['fifo', 'lifo', 'average'];

    /**
     * Field form yang relevan per business type.
     *
     * - expiry_tracking: cafe/resto/retail (retail jual makanan kemasan)
     * - batch_tracking: cafe/resto (bahan baku)
     */
    public function formFieldsForBusinessType(?string $businessSlug): array
    {
        return match ($businessSlug) {
            'restoran', 'cafe' => [
                'expiry_tracking' => true,
                'batch_tracking'  => true,
                'supplier'        => true,
                'reorder'         => true,
            ],
            'retail' => [
                'expiry_tracking' => true,
                'batch_tracking'  => false,
                'supplier'        => true,
                'reorder'         => true,
            ],
            default => [
                'expiry_tracking' => false,
                'batch_tracking'  => false,
                'supplier'        => false,
                'reorder'         => false,
            ],
        };
    }

    public function paginate(Store $store, Request $request)
    {
        $query = InventoryItem::where('store_id', $store->id)
            ->where('is_active', true);

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhere('barcode', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        return $query->with(['category', 'unit', 'supplier'])
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function categories(Store $store)
    {
        return InventoryCategory::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function units(Store $store)
    {
        return Unit::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function create(array $data, Store $store): InventoryItem
    {
        return DB::transaction(function () use ($store, $data) {
            $data['store_id'] = $store->id;

            $data['sku']         = filled($data['sku'] ?? null) ? $data['sku'] : null;
            $data['barcode']     = filled($data['barcode'] ?? null) ? $data['barcode'] : null;
            $data['supplier_id'] = filled($data['supplier_id'] ?? null) ? $data['supplier_id'] : null;

            $this->assertCategoryBelongsToStore($data['category_id'], $store->id);
            $this->assertUnitBelongsToStore($data['unit_id'], $store->id);
            $this->assertSupplierBelongsToStore($data['supplier_id'], $store->id);

            $this->assertUniqueSku($data['sku'], $store->id);
            $this->assertUniqueBarcode($data['barcode'], $store->id);

            $this->assertValidCostMethod($data['cost_method'] ?? 'fifo');

            $stock = (float) ($data['stock'] ?? 0);
            $data['stock']              = $stock;
            $data['cost_price']         = $this->normalizeMoney($data['cost_price'] ?? 0);
            $data['min_stock']          = (float) ($data['min_stock'] ?? 0);
            $data['reorder_point']      = (float) ($data['reorder_point'] ?? 0);
            $data['reorder_quantity']   = (float) ($data['reorder_quantity'] ?? 0);
            $data['cost_method']        = $data['cost_method'] ?? 'fifo';
            $data['expiry_tracking']    = (bool) ($data['expiry_tracking'] ?? false);
            $data['batch_tracking']     = (bool) ($data['batch_tracking'] ?? false);

            $item = InventoryItem::create($data);

            if ($stock > 0) {
                StockMutation::create([
                    'store_id'          => $store->id,
                    'inventory_item_id' => $item->id,
                    'type'              => 'initial',
                    'movement_date'     => now(),
                    'quantity'          => $stock,
                    'stock_before'      => 0,
                    'stock_after'       => $stock,
                    'reason_code'       => 'initial_stock',
                    'notes'             => 'Stok awal inventory',
                    'created_by'        => auth()->id(),
                ]);
            }

            return $item;
        });
    }

    public function update(Store $store, InventoryItem $inventory, array $data): array
    {
        return DB::transaction(function () use ($store, $inventory, $data) {
            abort_unless(
                (string) $inventory->store_id === (string) $store->id,
                404
            );

            $data['sku']         = filled($data['sku'] ?? null) ? $data['sku'] : null;
            $data['barcode']     = filled($data['barcode'] ?? null) ? $data['barcode'] : null;
            $data['supplier_id'] = filled($data['supplier_id'] ?? null) ? $data['supplier_id'] : null;

            $this->assertCategoryBelongsToStore($data['category_id'], $store->id);
            $this->assertUnitBelongsToStore($data['unit_id'], $store->id);
            $this->assertSupplierBelongsToStore($data['supplier_id'], $store->id);

            $this->assertUniqueSku($data['sku'], $store->id, $inventory->id);
            $this->assertUniqueBarcode($data['barcode'], $store->id, $inventory->id);

            $this->assertValidCostMethod($data['cost_method'] ?? 'fifo');

            // Stok tidak boleh diubah lewat update biasa — gunakan changeStock()
            unset($data['stock']);

            $data['cost_price']       = $this->normalizeMoney($data['cost_price'] ?? 0);
            $data['min_stock']        = (float) ($data['min_stock'] ?? 0);
            $data['reorder_point']    = (float) ($data['reorder_point'] ?? 0);
            $data['reorder_quantity'] = (float) ($data['reorder_quantity'] ?? 0);
            $data['cost_method']      = $data['cost_method'] ?? 'fifo';
            $data['expiry_tracking']  = (bool) ($data['expiry_tracking'] ?? false);
            $data['batch_tracking']   = (bool) ($data['batch_tracking'] ?? false);

            $changes = [];

            foreach ($data as $field => $value) {
                if ($this->isChanged($inventory, $field, $value)) {
                    $changes[$field] = $value;
                }
            }

            if (empty($changes)) {
                return [
                    'updated' => false,
                    'message' => 'Tidak ada perubahan data.',
                ];
            }

            $inventory->update($changes);

            return [
                'updated' => true,
                'message' => 'Barang berhasil diperbarui.',
            ];
        });
    }

    public function delete(InventoryItem $inventory): bool
    {
        $linkedToActiveProduct = DB::table('product_inventory')
            ->join('products', 'products.id', '=', 'product_inventory.product_id')
            ->where('product_inventory.inventory_item_id', $inventory->id)
            ->where('products.is_active', true)
            ->exists();

        if ($linkedToActiveProduct) {
            throw ValidationException::withMessages([
                'inventory' => 'Barang masih dipakai oleh produk aktif dan tidak bisa dinonaktifkan.',
            ]);
        }

        // Kalau retail: cek juga apakah inventory item terhubung ke produk retail
        if ($inventory->product_id) {
            $productActive = \App\Models\Product\Product::where('id', $inventory->product_id)
                ->where('is_active', true)
                ->exists();

            if ($productActive) {
                throw ValidationException::withMessages([
                    'inventory' => 'Barang terhubung dengan produk retail aktif dan tidak bisa dinonaktifkan.',
                ]);
            }
        }

        return $inventory->update(['is_active' => false]);
    }

    public function changeStock(
        InventoryItem $item,
        string $type,
        ?float $quantity = null,
        ?float $stockActual = null,
        ?string $notes = null,
        string $reasonCode = 'manual_adjustment',
        ?CarbonInterface $movementDate = null,
    ): StockMutation {
        if (! in_array($type, ['in', 'out', 'adjustment'], true)) {
            throw new InvalidArgumentException("Tipe mutasi tidak valid: {$type}");
        }

        // Notes wajib untuk perubahan manual (tanpa dokumen sumber)
        $isManual = in_array($reasonCode, ['manual_in', 'manual_adjustment', 'damaged', 'expired'], true);
        if ($isManual && blank($notes)) {
            throw ValidationException::withMessages([
                'notes' => 'Catatan wajib diisi untuk penyesuaian stok manual.',
            ]);
        }

        return DB::transaction(function () use (
            $item,
            $type,
            $quantity,
            $stockActual,
            $notes,
            $reasonCode,
            $movementDate
        ) {
            // Lock row supaya aman dari race condition
            $locked = InventoryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $before = (float) $locked->stock;

            if ($type === 'in') {
                $change = (float) ($quantity ?? 0);

                if ($change <= 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Jumlah stok masuk harus lebih dari 0.',
                    ]);
                }

                $after = $before + $change;
            } elseif ($type === 'out') {
                $change = (float) ($quantity ?? 0);

                if ($change <= 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Jumlah stok keluar harus lebih dari 0.',
                    ]);
                }

                $after = $before - $change;

                if ($after < 0 && ! $locked->allow_negative_stock) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok tidak mencukupi. Stok saat ini: {$before}.",
                    ]);
                }
            } else { // adjustment
                if ($stockActual === null) {
                    throw ValidationException::withMessages([
                        'stock_actual' => 'Stok fisik wajib diisi.',
                    ]);
                }

                if ($stockActual < 0) {
                    throw ValidationException::withMessages([
                        'stock_actual' => 'Stok fisik tidak boleh negatif.',
                    ]);
                }

                $after  = (float) $stockActual;
                $change = $after - $before;

                if (abs($change) < 0.0001) {
                    throw ValidationException::withMessages([
                        'stock_actual' => 'Stok fisik sama dengan stok sistem.',
                    ]);
                }
            }

            $locked->update(['stock' => $after]);

            return StockMutation::create([
                'store_id'          => $locked->store_id,
                'inventory_item_id' => $locked->id,
                'type'              => $type,
                'movement_date'     => $movementDate ?? now(),
                'quantity'          => $change,
                'stock_before'      => $before,
                'stock_after'       => $after,
                'reason_code'       => $reasonCode,
                'notes'             => $notes,
                'created_by'        => auth()->id(),
            ]);
        });
    }

    /* ------------------------------------------------------------------ */
    /* VALIDATION HELPERS                                                 */
    /* ------------------------------------------------------------------ */

    private function assertCategoryBelongsToStore($categoryId, $storeId): void
    {
        $exists = InventoryCategory::query()
            ->where('id', $categoryId)
            ->where('store_id', $storeId)
            ->exists();

        abort_unless($exists, 404, 'Kategori tidak ditemukan pada toko ini.');
    }

    private function assertUnitBelongsToStore($unitId, $storeId): void
    {
        $exists = Unit::query()
            ->where('id', $unitId)
            ->where('store_id', $storeId)
            ->exists();

        abort_unless($exists, 404, 'Satuan tidak ditemukan pada toko ini.');
    }

    private function assertSupplierBelongsToStore($supplierId, $storeId): void
    {
        if (empty($supplierId)) return;

        $exists = DB::table('suppliers')
            ->where('id', $supplierId)
            ->where('store_id', $storeId)
            ->where('is_active', true)
            ->exists();

        abort_unless($exists, 404, 'Supplier tidak ditemukan pada toko ini.');
    }

    private function assertUniqueSku(?string $sku, $storeId, ?string $ignoreId = null): void
    {
        if (empty($sku)) return;

        $exists = InventoryItem::query()
            ->where('store_id', $storeId)
            ->where('sku', $sku)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'sku' => 'SKU sudah digunakan pada toko ini.',
            ]);
        }
    }

    private function assertUniqueBarcode(?string $barcode, $storeId, ?string $ignoreId = null): void
    {
        if (empty($barcode)) return;

        $exists = InventoryItem::query()
            ->where('store_id', $storeId)
            ->where('barcode', $barcode)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'barcode' => 'Barcode sudah digunakan pada toko ini.',
            ]);
        }
    }

    private function assertValidCostMethod(string $method): void
    {
        if (! in_array($method, self::COST_METHODS, true)) {
            throw ValidationException::withMessages([
                'cost_method' => 'Metode biaya tidak valid. Pilih: ' . implode(', ', self::COST_METHODS) . '.',
            ]);
        }
    }

    private function normalizeMoney($value): string
    {
        return preg_replace('/[^\d]/', '', (string) $value) ?: '0';
    }

    private function isChanged(InventoryItem $model, string $field, $value): bool
    {
        $current = $model->getAttribute($field);

        if (in_array($field, ['expiry_tracking', 'batch_tracking'], true)) {
            return (bool) $current !== (bool) $value;
        }

        if (in_array($field, ['stock', 'min_stock', 'reorder_point', 'reorder_quantity'], true)) {
            return abs((float) $current - (float) $value) > 0.0001;
        }

        if ($field === 'cost_price') {
            return (float) $current !== (float) $value;
        }

        return (string) $current !== (string) $value;
    }
}
