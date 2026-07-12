<?php

namespace App\Services;

use App\Models\Store\Store;

class StoreSetupService
{
    public function setup(Store $store): void
    {
        $type = $store->businessType?->slug;

        match ($type) {

            'restoran' => $this->setupRestoran($store),

            'retail' => $this->setupRetail($store),

            'cafe' => $this->setupCafe($store),

            'laundry' => $this->setupLaundry($store),

            'bengkel' => $this->setupBengkel($store),

            default => $this->setupLainnya($store),
        };
    }

    /* -------------------------------------------------
    | RESTORAN
    --------------------------------------------------*/
    private function setupRestoran(Store $store): void
    {
        $this->createUnits($store, [
            'Porsi',
            'Pcs',
            'Glass',
            'Bottle',
        ]);

        $this->createCategories($store, [
            'Makanan',
            'Minuman',
            'Dessert',
        ]);
    }

    /* -------------------------------------------------
    | RETAIL
    --------------------------------------------------*/
    private function setupRetail(Store $store): void
    {
        $this->createUnits($store, [
            'Pcs',
            'Box',
            'Pack',
            'Dus',
        ]);

        $this->createCategories($store, [
            'Produk',
            'Elektronik',
            'Pakaian',
        ]);
    }

    /* -------------------------------------------------
    | CAFE
    --------------------------------------------------*/
    private function setupCafe(Store $store): void
    {
        $this->createUnits($store, [
            'Cup',
            'Glass',
            'Bottle',
            'Pcs',
        ]);

        $this->createCategories($store, [
            'Coffee',
            'Non Coffee',
            'Food',
            'Snack',
        ]);
    }

    /* -------------------------------------------------
    | LAUNDRY
    --------------------------------------------------*/
    private function setupLaundry(Store $store): void
    {
        $this->createUnits($store, [
            'Kg',
            'Pcs',
            'Set',
        ]);

        $this->createCategories($store, [
            'Cuci Kering',
            'Cuci Setrika',
            'Express',
        ]);
    }

    /* -------------------------------------------------
    | BENGKEL
    --------------------------------------------------*/
    private function setupBengkel(Store $store): void
    {
        $this->createUnits($store, [
            'Pcs',
            'Set',
            'Liter',
            'Unit',
        ]);

        $this->createCategories($store, [
            'Sparepart',
            'Oli',
            'Service',
        ]);
    }

    /* -------------------------------------------------
    | DEFAULT / LAINNYA
    --------------------------------------------------*/
    private function setupLainnya(Store $store): void
    {
        $this->createUnits($store, [
            'Pcs',
            'Box',
            'Pack',
        ]);

        $this->createCategories($store, [
            'General',
        ]);
    }

    /* =================================================
    | HELPER
    =================================================*/
    private function createUnits(Store $store, array $units): void
    {
        foreach ($units as $i => $unit) {
            $store->units()->create([
                'name' => $unit,
                'code' => strtolower(substr($unit, 0, 3)),
                'symbol' => strtolower(substr($unit, 0, 3)),
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }

    private function createCategories(Store $store, array $categories): void
    {
        foreach ($categories as $i => $category) {
            $store->categories()->create([
                'name' => $category,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
