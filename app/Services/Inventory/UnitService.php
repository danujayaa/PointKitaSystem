<?php

namespace App\Services\Inventory;

use App\Models\Inventory\InventoryItem;
use App\Models\Product\Unit;
use App\Models\Core\Store;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UnitService
{

    public function paginate($store, Request $request, string $pageName = 'page')
    {
        return Unit::query()
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = trim($request->input('q'));
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->with('baseUnit:id,name,code')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15, ['*'], $pageName)
            ->withQueryString();
    }

    public function allForSelect($store, ?string $excludeId = null)
    {
        return Unit::query()
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('name')
            ->get(['id', 'name', 'code']);
    }

    public function create(Store $store, array $data): Unit
    {
        // code wajib diisi (NOT NULL + unique per store)
        if (empty($data['code'])) {
            throw ValidationException::withMessages([
                'code' => 'Kode satuan wajib diisi.',
            ]);
        }

        $this->assertUniqueCode($data['code'], $store->id);
        $this->assertBaseUnitBelongsToStore($data['base_unit_id'] ?? null, $store->id);

        return $store->units()->create([
            'name'              => $data['name'],
            'code'              => $data['code'],
            'symbol'            => filled($data['symbol'] ?? null) ? $data['symbol'] : null,
            'decimal_precision' => (int) ($data['decimal_precision'] ?? 0),
            'base_unit_id'      => $data['base_unit_id'] ?? null,
            'conversion_factor' => (float) ($data['conversion_factor'] ?? 1),
            'sort_order'        => (int) ($data['sort_order'] ?? 0),
            'is_active'         => true,
        ]);
    }

    public function update(Unit $unit, array $data): array
    {
        if (array_key_exists('code', $data)) {
            if (empty($data['code'])) {
                throw ValidationException::withMessages([
                    'code' => 'Kode satuan wajib diisi.',
                ]);
            }

            $this->assertUniqueCode($data['code'], $unit->store_id, $unit->id);
        }

        $this->assertBaseUnitBelongsToStore($data['base_unit_id'] ?? null, $unit->store_id);
        $this->assertNoSelfReference($unit, $data['base_unit_id'] ?? null);

        if (array_key_exists('symbol', $data)) {
            $data['symbol'] = filled($data['symbol'] ?? null) ? $data['symbol'] : null;
        }

        $changes = [];

        foreach ($data as $field => $value) {
            if ($this->isChanged($unit, $field, $value)) {
                $changes[$field] = $value;
            }
        }

        if (empty($changes)) {
            return [
                'updated' => false,
                'message' => 'Tidak ada perubahan data.',
            ];
        }

        $unit->update($changes);

        return [
            'updated' => true,
            'message' => 'Satuan berhasil diperbarui.',
        ];
    }

    public function delete(Unit $unit): bool
    {
        $usedByProduct = $unit->products()->exists();

        $usedByInventory = InventoryItem::where('unit_id', $unit->id)
            ->where('is_active', true)
            ->exists();

        // Cek juga apakah masih menjadi base_unit untuk unit lain
        $usedAsBase = Unit::where('base_unit_id', $unit->id)
            ->where('is_active', true)
            ->exists();

        if ($usedByProduct || $usedByInventory || $usedAsBase) {
            throw ValidationException::withMessages([
                'unit' => 'Satuan masih dipakai oleh produk/barang/satuan lain yang aktif.',
            ]);
        }

        return $unit->update(['is_active' => false]);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION HELPERS
    |--------------------------------------------------------------------------
    */

    private function assertUniqueCode(string $code, $storeId, ?string $ignoreId = null): void
    {
        $exists = Unit::query()
            ->where('store_id', $storeId)
            ->where('code', $code)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'code' => 'Kode satuan sudah digunakan pada toko ini.',
            ]);
        }
    }

    private function assertBaseUnitBelongsToStore($baseUnitId, $storeId): void
    {
        if (empty($baseUnitId)) {
            return;
        }

        $exists = Unit::query()
            ->where('id', $baseUnitId)
            ->where('store_id', $storeId)
            ->exists();

        abort_unless($exists, 404, 'Satuan dasar tidak ditemukan pada toko ini.');
    }

    private function assertNoSelfReference(Unit $unit, $baseUnitId): void
    {
        if (! empty($baseUnitId) && (string) $unit->id === (string) $baseUnitId) {
            throw ValidationException::withMessages([
                'base_unit_id' => 'Satuan tidak boleh menjadi dasar dirinya sendiri.',
            ]);
        }
    }

    private function isChanged(Unit $model, string $field, $value): bool
    {
        $current = $model->getAttribute($field);

        if ($field === 'is_active') {
            return (bool) $current !== (bool) $value;
        }

        if (in_array($field, ['decimal_precision', 'sort_order'], true)) {
            return (int) $current !== (int) $value;
        }

        if ($field === 'conversion_factor') {
            return (float) $current !== (float) $value;
        }

        return (string) $current !== (string) $value;
    }
}
