<?php

namespace App\Services;

use App\Models\Inventory\InventoryItem;

class InventoryService
{
    public function getStockAlertCount(string $storeId): int
    {
        return InventoryItem::where('store_id', $storeId)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
    }

    public function getEmptyStockCount(string $storeId): int
    {
        return InventoryItem::where('store_id', $storeId)
            ->where('stock', '<=', 0)
            ->count();
    }

    public function getLowStockCount(string $storeId): int
    {
        return InventoryItem::where('store_id', $storeId)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
    }
}
