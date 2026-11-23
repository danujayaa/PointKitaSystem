<?php

namespace App\Services\Inventory;

use App\Models\Core\Store;
use App\Models\Inventory\InventoryCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InventoryCategoryService
{
    public const ALL_TYPES = ['raw_material', 'packaging', 'finished_goods', 'consumable'];

    /**
     * Tipe kategori yang relevan per business type slug.
     */
    public function typesForBusinessType(?string $businessSlug): array
    {
        return match ($businessSlug) {
            'restoran', 'cafe' => [
                'raw_material' => 'Bahan Baku',
                'packaging'    => 'Kemasan',
                'consumable'   => 'Konsumsi',
            ],
            'retail' => [
                'finished_goods' => 'Barang Jadi',
                'packaging'      => 'Kemasan',
                'consumable'     => 'Konsumsi',
            ],
            default => [
                'raw_material'   => 'Bahan Baku',
                'packaging'      => 'Kemasan',
                'finished_goods' => 'Barang Jadi',
                'consumable'     => 'Konsumsi',
            ],
        };
    }

    public function paginate($store, Request $request, string $pageName = 'page')
    {
        return InventoryCategory::query()
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = trim($request->input('q'));
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15, ['*'], $pageName)
            ->withQueryString();
    }

    public function allForSelect($store, ?string $excludeId = null)
    {
        return InventoryCategory::query()
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function create(Store $store, array $data): InventoryCategory
    {
        $store->loadMissing('businessType');
        $allowedTypes = array_keys($this->typesForBusinessType($store->businessType?->slug));

        $this->assertParentBelongsToStore($data['parent_id'] ?? null, $store->id);
        $this->assertValidType($data['type'] ?? 'raw_material', $allowedTypes);

        return $store->inventoryCategories()->create([
            'name'       => $data['name'],
            'parent_id'  => $data['parent_id'] ?? null,
            'code'       => filled($data['code'] ?? null) ? $data['code'] : null,
            'type'       => $data['type'] ?? ($allowedTypes[0] ?? 'raw_material'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active'  => true,
        ]);
    }

    public function update(InventoryCategory $category, array $data): array
    {
        $category->loadMissing('store.businessType');
        $allowedTypes = array_keys(
            $this->typesForBusinessType($category->store?->businessType?->slug)
        );

        $this->assertParentBelongsToStore($data['parent_id'] ?? null, $category->store_id);
        $this->assertNoCircularParent($category, $data['parent_id'] ?? null);
        $this->assertValidType($data['type'] ?? $category->type, $allowedTypes);

        if (array_key_exists('code', $data)) {
            $data['code'] = filled($data['code'] ?? null) ? $data['code'] : null;
        }

        $changes = [];

        foreach ($data as $field => $value) {
            if ($this->isChanged($category, $field, $value)) {
                $changes[$field] = $value;
            }
        }

        if (empty($changes)) {
            return [
                'updated' => false,
                'message' => 'Tidak ada perubahan data.',
            ];
        }

        $category->update($changes);

        return [
            'updated' => true,
            'message' => 'Kategori berhasil diperbarui.',
        ];
    }

    public function delete(InventoryCategory $category): bool
    {
        $stillUsed = $category->items()->where('is_active', true)->exists();

        if ($stillUsed) {
            throw ValidationException::withMessages([
                'category' => 'Kategori masih dipakai oleh barang aktif.',
            ]);
        }

        $hasActiveChildren = $category->children()->where('is_active', true)->exists();

        if ($hasActiveChildren) {
            throw ValidationException::withMessages([
                'category' => 'Kategori masih memiliki sub-kategori aktif.',
            ]);
        }

        return $category->update(['is_active' => false]);
    }

    /* ------------------------------------------------------------------ */
    /* HELPERS                                                            */
    /* ------------------------------------------------------------------ */

    private function assertParentBelongsToStore($parentId, $storeId): void
    {
        if (empty($parentId)) return;

        $exists = InventoryCategory::query()
            ->where('id', $parentId)
            ->where('store_id', $storeId)
            ->exists();

        abort_unless($exists, 404, 'Kategori induk tidak ditemukan pada toko ini.');
    }

    private function assertNoCircularParent(InventoryCategory $category, $parentId): void
    {
        if (empty($parentId)) return;

        if ((string) $category->id === (string) $parentId) {
            throw ValidationException::withMessages([
                'parent_id' => 'Kategori tidak boleh menjadi induk dirinya sendiri.',
            ]);
        }

        $currentId = $parentId;
        $guard = 0;

        while ($currentId && $guard++ < 50) {
            $parent = InventoryCategory::select('id', 'parent_id')->find($currentId);

            if (! $parent) break;

            if ((string) $parent->id === (string) $category->id) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Relasi induk menimbulkan siklus.',
                ]);
            }

            $currentId = $parent->parent_id;
        }
    }

    private function assertValidType(string $type, array $allowedTypes): void
    {
        if (! in_array($type, $allowedTypes, true)) {
            throw ValidationException::withMessages([
                'type' => 'Tipe kategori tidak sesuai dengan tipe bisnis toko. Pilih: ' . implode(', ', $allowedTypes),
            ]);
        }
    }

    private function isChanged(InventoryCategory $model, string $field, $value): bool
    {
        $current = $model->getAttribute($field);

        if ($field === 'is_active') {
            return (bool) $current !== (bool) $value;
        }

        if ($field === 'sort_order') {
            return (int) $current !== (int) $value;
        }

        return (string) $current !== (string) $value;
    }
}
