<?php

namespace App\Services\Product;

use App\Models\Inventory\InventoryItem;
use App\Models\Product\Product;

class ProductStockService
{
    public function calculate(Product $product): float
    {
        if (! $product->track_stock || $product->product_kind === 'service') {
            return 0;
        }

        // RETAIL — stok dari inventory item yang terhubung
        if ($product->product_kind === 'retail') {
            $product->loadMissing('inventoryItem');
            return (float) ($product->inventoryItem?->stock ?? 0);
        }

        // MENU — hitung dari BOM
        $product->loadMissing('bomItems');

        if ($product->bomItems->isEmpty()) {
            return 0;
        }

        $possibleStocks = [];

        foreach ($product->bomItems as $bom) {
            $inventory = $bom;

            if (!$inventory || !$inventory->exists) continue;

            $need  = (float) $bom->pivot->quantity;
            $waste = (float) ($bom->pivot->waste_percentage ?? 0);
            $yield = (float) ($bom->pivot->yield_quantity ?? 1);

            if ($need <= 0) {
                continue;
            }

            $effectiveNeed = $need * (1 + $waste / 100);
            $portions = ((float) $inventory->stock / $effectiveNeed) * $yield;

            $possibleStocks[] = floor($portions);
        }

        return empty($possibleStocks) ? 0 : (float) min($possibleStocks);
    }
}
