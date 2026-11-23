<?php

namespace App\Services\Inventory;

use App\Models\Inventory\InventoryItem;
use App\Models\Core\Store;

class InventoryStatisticService
{
    /**
     * Base query untuk inventory toko.
     */
    private function query(Store|string $store)
    {
        $storeId = $store instanceof Store ? $store->id : $store;

        return InventoryItem::where('store_id', $storeId)
            ->where('is_active', true);
    }

    public function sidebarStatistics(Store|string $store): array
    {
        $statistics = $this->query($store)
            ->selectRaw('
                COUNT(CASE WHEN stock <= min_stock THEN 1 END) AS stock_alert,
                COUNT(CASE WHEN stock <= 0 THEN 1 END) AS stock_empty,
                COUNT(CASE WHEN stock > 0 AND stock <= min_stock THEN 1 END) AS stock_low
            ')
            ->first();

        return [
            'stockAlert' => (int) ($statistics->stock_alert ?? 0),
            'stockEmpty' => (int) ($statistics->stock_empty ?? 0),
            'stockLow'   => (int) ($statistics->stock_low ?? 0),
        ];
    }

    public function getStockAlertCount(Store|string $store): int
    {
        return $this->query($store)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
    }

    public function getEmptyStockCount(Store|string $store): int
    {
        return $this->query($store)
            ->where('stock', '<=', 0)
            ->count();
    }

    public function getLowStockCount(Store|string $store): int
    {
        return $this->query($store)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
    }

    public function summary(Store $store): array
    {
        return [
            'totalItem'    => $this->query($store)->count(),
            'stockAman'    => $this->query($store)->whereColumn('stock', '>', 'min_stock')->count(),
            'stockMenipis' => $this->getLowStockCount($store),
            'stockHabis'   => $this->getEmptyStockCount($store),
        ];
    }
}
