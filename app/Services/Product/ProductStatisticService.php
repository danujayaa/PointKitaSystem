<?php

namespace App\Services\Product;

use App\Models\Core\Store;
use App\Models\Product\Product;

class ProductStatisticService
{
    private function query(string $storeId)
    {
        return Product::where('store_id', $storeId);
    }

    public function summary(Store $store): array
    {
        return [
            'totalProduct'  => $this->query($store->id)->count(),
            'activeProduct' => $this->query($store->id)->where('is_active', true)->count(),
            'totalBarang' => $this->query($store->id)->where('is_active', true)->whereIn('product_kind', ['retail', 'menu'])->count(),
            'totalJasa'   => $this->query($store->id)->where('is_active', true)->where('product_kind', 'service')->count(),
        ];
    }
}
