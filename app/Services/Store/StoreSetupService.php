<?php

namespace App\Services\Store;

use App\Models\Core\Page;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Services\Inventory\InventoryCategoryService;
use Illuminate\Support\Facades\Log;

class StoreSetupService
{
    public function setup(Store $store): void
    {
        $store->loadMissing('businessType');

        $type = $store->businessType?->slug;

        match ($type) {
            'cafe'      => $this->setupCafe($store),
            'restoran'  => $this->setupRestoran($store),
            'retail'    => $this->setupRetail($store),
            default     => $this->setupGeneric($store, $type),
        };

        $this->addAllPageOwner($store);
    }

    /**
     * Setup fallback untuk jenis usaha yang belum punya preset khusus.
     * Tidak throw agar toko tetap bisa dibuat.
     */
    private function setupGeneric(Store $store, ?string $type): void
    {
        Log::warning('StoreSetupService: jenis usaha belum punya preset, memakai generic.', [
            'store_id' => $store->id,
            'type' => $type,
        ]);

        $this->setupRetail($store);
    }

    private function setupCafe(Store $store): void
    {
        $this->createUnits($store, [
            ['name' => 'Cup', 'code' => 'CUP', 'symbol' => 'cup'],
            ['name' => 'Glass', 'code' => 'GLA', 'symbol' => 'glass'],
            ['name' => 'Bottle', 'code' => 'BOT', 'symbol' => 'btl'],
            ['name' => 'Pcs', 'code' => 'PCS', 'symbol' => 'pcs'],
        ]);

        $this->createProductCategories($store, [
            'Coffee',
            'Non Coffee',
            'Food',
            'Snack',
            'Dessert',
        ], 'menu');

        $this->createInventoryCategories($store, [
            ['name' => 'Bahan Baku', 'type' => 'raw_material'],
            ['name' => 'Kemasan',    'type' => 'packaging'],
            ['name' => 'Konsumsi',   'type' => 'consumable'],
        ]);

        if ($store->effectiveUsesKitchen()) {
            $this->createKitchenStation($store, 'Dapur Utama');
        }
    }

    private function setupRestoran(Store $store): void
    {
        $this->createUnits($store, [
            ['name' => 'Porsi', 'code' => 'POR', 'symbol' => 'porsi'],
            ['name' => 'Pcs', 'code' => 'PCS', 'symbol' => 'pcs'],
            ['name' => 'Glass', 'code' => 'GLA', 'symbol' => 'glass'],
            ['name' => 'Bottle', 'code' => 'BOT', 'symbol' => 'btl'],
        ]);

        $this->createProductCategories($store, [
            'Makanan',
            'Minuman',
            'Dessert',
            'Snack',
        ], 'menu');

        $this->createInventoryCategories($store, [
            ['name' => 'Bahan Baku', 'type' => 'raw_material'],
            ['name' => 'Kemasan',    'type' => 'packaging'],
            ['name' => 'Konsumsi',   'type' => 'consumable'],
        ]);

        if ($store->effectiveUsesKitchen()) {
            $this->createKitchenStation($store, 'Dapur Utama');
        }
    }

    private function setupRetail(Store $store): void
    {
        $this->createUnits($store, [
            ['name' => 'Pcs', 'code' => 'PCS', 'symbol' => 'pcs'],
            ['name' => 'Box', 'code' => 'BOX', 'symbol' => 'box'],
            ['name' => 'Pack', 'code' => 'PACK', 'symbol' => 'pack'],
            ['name' => 'Dus', 'code' => 'DUS', 'symbol' => 'dus'],
        ]);

        $this->createProductCategories($store, [
            'Produk Umum',
            'Makanan & Minuman',
            'Elektronik',
            'Pakaian',
            'Perlengkapan Rumah',
        ], 'retail');

        $this->createInventoryCategories($store, [
            ['name' => 'Barang Jadi', 'type' => 'finished_goods'],
            ['name' => 'Kemasan',     'type' => 'packaging'],
            ['name' => 'Konsumsi',    'type' => 'consumable'],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    private function createUnits(Store $store, array $units): void
    {
        foreach ($units as $index => $unit) {
            $store->units()->firstOrCreate(
                ['code' => $unit['code']],
                [
                    'name' => $unit['name'],
                    'symbol' => $unit['symbol'],
                    'decimal_precision' => 0,
                    'conversion_factor' => 1,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * Kategori produk (tabel `categories`).
     */
    private function createProductCategories(
        Store $store,
        array $categories,
        string $scope
    ): void {
        // Cek apakah kolom 'scope' ada di tabel categories
        $hasScope = \Illuminate\Support\Facades\Schema::hasColumn('categories', 'scope');

        foreach ($categories as $index => $category) {
            $attributes = ['name' => $category];
            if ($hasScope) {
                $attributes['scope'] = $scope;
            }

            $store->categories()->firstOrCreate(
                $attributes,
                [
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * Kategori inventory (tabel `inventory_categories`).
     * Wajib karena InventoryService query tabel ini.
     */
    private function createInventoryCategories(Store $store, array $categories): void
    {
        $store->loadMissing('businessType');

        $allowedTypes = app(InventoryCategoryService::class)
            ->typesForBusinessType($store->businessType?->slug);

        foreach ($categories as $index => $item) {
            $type = $item['type'] ?? 'raw_material';

            // Skip kalau tipe tidak diizinkan untuk business type ini
            if (! array_key_exists($type, $allowedTypes)) {
                continue;
            }

            $store->inventoryCategories()->firstOrCreate(
                ['name' => $item['name']],
                [
                    'type'       => $type,
                    'sort_order' => $index + 1,
                    'is_active'  => true,
                ]
            );
        }
    }

    private function createKitchenStation(Store $store, string $name): void
    {
        $store->kitchenStations()->firstOrCreate(
            ['name' => $name],
            ['is_active' => true]
        );
    }

    private function addAllPageOwner(Store $store): void
    {
        $owner = StoreMember::query()
            ->where('store_id', $store->id)
            ->where('user_id', $store->owner_id)
            ->first();

        if (! $owner) {
            throw new \RuntimeException('Data anggota pemilik toko tidak ditemukan.');
        }

        $store->loadMissing('businessType');

        $capabilities = [
            'uses_table'          => $store->effectiveUsesTable(),
            'uses_kitchen'        => $store->effectiveUsesKitchen(),
            'uses_modifier'       => $store->effectiveUsesModifier(),
            'uses_variant'        => $store->effectiveUsesVariant(),
            'uses_purchase_order' => $store->effectiveUsesPurchaseOrder(),
        ];

        $pageIds = Page::query()
            ->where('panel', 'user')
            ->where('is_active', true)
            ->where('is_ready', true)
            ->get()
            ->filter(function ($page) use ($capabilities) {
                if (empty($page->requires_capability)) {
                    return true;
                }
                return (bool) ($capabilities[$page->requires_capability] ?? false);
            })
            ->pluck('id')
            ->all();

        if (empty($pageIds)) {
            Log::warning('StoreSetupService: tidak ada page aktif untuk owner.', [
                'store_id' => $store->id,
            ]);
            return;
        }

        $owner->pages()->syncWithoutDetaching($pageIds);
    }
}
