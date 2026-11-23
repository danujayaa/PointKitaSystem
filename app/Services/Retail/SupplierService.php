<?php

namespace App\Services\Retail;

use App\Models\Retail\Supplier;
use App\Models\Core\Store;
use App\Models\Inventory\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplierService
{
    public function paginate(Store $store, Request $request)
    {
        $query = Supplier::where('store_id', $store->id)
            ->where('is_active', true);

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('contact_person', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        return $query->withCount([
                'inventoryItems as active_items_count' => fn ($q) => $q->where('is_active', true),
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function findForStore(Store $store, Supplier $supplier): Supplier
    {
        abort_unless(
            (string) $supplier->store_id === (string) $store->id,
            404
        );

        return $supplier;
    }

    public function create(Store $store, array $data): Supplier
    {
        return DB::transaction(function () use ($store, $data) {
            $this->assertUniqueName($data['name'], $store->id);

            return $store->suppliers()->create([
                'name'           => trim($data['name']),
                'contact_person' => filled($data['contact_person'] ?? null) ? trim($data['contact_person']) : null,
                'phone'          => filled($data['phone'] ?? null) ? trim($data['phone']) : null,
                'email'          => filled($data['email'] ?? null) ? strtolower(trim($data['email'])) : null,
                'address'        => filled($data['address'] ?? null) ? trim($data['address']) : null,
                'is_active'      => true,
            ]);
        });
    }

    public function update(Store $store, Supplier $supplier, array $data): array
    {
        $this->findForStore($store, $supplier);

        return DB::transaction(function () use ($store, $supplier, $data) {
            if (isset($data['name'])) {
                $this->assertUniqueName($data['name'], $store->id, $supplier->id);
            }

            // Normalisasi nullable string
            foreach (['contact_person', 'phone', 'address'] as $field) {
                if (array_key_exists($field, $data)) {
                    $data[$field] = filled($data[$field]) ? trim($data[$field]) : null;
                }
            }

            if (array_key_exists('email', $data)) {
                $data['email'] = filled($data['email'])
                    ? strtolower(trim($data['email']))
                    : null;
            }

            if (array_key_exists('name', $data)) {
                $data['name'] = trim($data['name']);
            }

            $changes = [];

            foreach ($data as $field => $value) {
                if ($this->isChanged($supplier, $field, $value)) {
                    $changes[$field] = $value;
                }
            }

            if (empty($changes)) {
                return [
                    'updated' => false,
                    'message' => 'Tidak ada perubahan data.',
                ];
            }

            $supplier->update($changes);

            return [
                'updated' => true,
                'message' => 'Supplier berhasil diperbarui.',
            ];
        });
    }

    public function delete(Store $store, Supplier $supplier): bool
    {
        $this->findForStore($store, $supplier);

        // Cegah nonaktif jika masih dipakai item aktif
        $usedByItem = InventoryItem::where('supplier_id', $supplier->id)
            ->where('is_active', true)
            ->exists();

        if ($usedByItem) {
            throw ValidationException::withMessages([
                'supplier' => 'Supplier masih dipakai oleh barang aktif dan tidak bisa dinonaktifkan.',
            ]);
        }

        return $supplier->update(['is_active' => false]);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION HELPERS
    |--------------------------------------------------------------------------
    */

    private function assertUniqueName(string $name, $storeId, ?string $ignoreId = null): void
    {
        $exists = Supplier::query()
            ->where('store_id', $storeId)
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($name))])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'name' => 'Nama supplier sudah digunakan pada toko ini.',
            ]);
        }
    }

    private function isChanged(Supplier $model, string $field, $value): bool
    {
        $current = $model->getAttribute($field);

        if ($field === 'is_active') {
            return (bool) $current !== (bool) $value;
        }

        return (string) $current !== (string) $value;
    }
}
