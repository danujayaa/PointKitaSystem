<?php

namespace App\Services\Transaction;

use App\Models\Core\Store;
use App\Models\Marketing\Promotion;
use App\Models\Transaction\StorePaymentMethod;
use App\Models\Transaction\StoreQrisSetting;
use App\Models\Product\Category;
use App\Models\Product\Product;
use App\Services\Product\ProductStockService;
use Illuminate\Http\Request;

class CashierService
{
    public function __construct(
        protected ProductStockService $productStockService
    ) {}

    public function products(Store $store, Request $request)
    {
        $store->loadMissing('businessType');

        // Filter product_kind per business type
        $allowedKinds = array_values(array_filter([
            ($store->effectiveUsesTable() || $store->effectiveUsesKitchen()) ? 'menu' : null,
            $store->effectiveUsesPurchaseOrder() ? 'retail' : null,
            'service',
        ]));

        $usesVariant  = $store->effectiveUsesVariant();
        $usesModifier = $store->effectiveUsesModifier();

        $query = Product::with([
            'category',
            'unit',
            'inventoryItem.unit',
            'bomItems.unit',
            ...($usesVariant ? [
                'variants' => fn($q) => $q->where('is_active', true)->orderBy('sort_order'),
            ] : []),
            ...($usesModifier ? [
                'modifierGroups' => fn($q) => $q->where('is_active', true),
                'modifierGroups.options' => fn($q) => $q->where('is_active', true)->orderBy('sort_order'),
            ] : []),
        ])
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->where('is_sellable', true)
            ->when(!empty($allowedKinds), fn($q) => $q->whereIn('product_kind', $allowedKinds));

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('sort_order')->orderBy('name')->get()->map(function ($product) use ($usesVariant, $usesModifier) {
            return [
                'id'            => $product->id,
                'name'          => $product->name,
                'product_kind'  => $product->product_kind,
                'price'         => (float) $product->price,
                'cost_price'    => (float) $product->cost_price,
                'category_id'   => $product->category_id,
                'category_name' => $product->category?->name,
                'unit_id'       => $product->unit_id,
                'unit_name'     => $product->unit?->name,
                'image_url'     => $product->image_url,
                'track_stock'   => (bool) $product->track_stock,
                'min_stock'     => (float) $product->min_stock,
                'stock'         => $this->productStockService->calculate($product),

                'has_variants' => $usesVariant && $product->variants->isNotEmpty(),
                'variants'     => $usesVariant
                    ? $product->variants->map(fn($v) => [
                        'id'               => $v->id,
                        'name'             => $v->name,
                        'sku'              => $v->sku,
                        'price_adjustment' => (float) $v->price_adjustment,
                    ])->values()
                    : [],
                'has_modifiers'   => $usesModifier && $product->modifierGroups->isNotEmpty(),
                'modifier_groups' => $usesModifier
                    ? $product->modifierGroups->map(fn($g) => [
                        'id'            => $g->id,
                        'name'          => $g->name,
                        'is_required'   => (bool) $g->is_required,
                        'min_selection' => (int) $g->min_selection,
                        'max_selection' => (int) $g->max_selection,
                        'options'       => $g->options->map(fn($o) => [
                            'id'    => $o->id,
                            'name'  => $o->name,
                            'price' => (float) $o->price,
                        ])->values(),
                    ])->values()
                    : [],
            ];
        });
    }

    public function categories(Store $store)
    {
        return Category::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function paymentMethods(Store $store): array
    {
        $methods = StorePaymentMethod::with('paymentMethod')
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->whereHas('paymentMethod', fn($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->get();

        $qris = StoreQrisSetting::where('store_id', $store->id)->first();

        return [
            'methods' => $methods,
            'qris'    => [
                'is_active' => (bool) ($qris?->is_active ?? false),
                'image_url' => $qris?->image_path,
                'payload'   => $qris?->qris_payload,
            ],
        ];
    }

    public function promotions(Store $store)
    {
        return Promotion::where('store_id', $store->id)
            ->where('is_active', true)
            ->where(
                fn($q) => $q
                    ->whereNull('start_date')->orWhere('start_date', '<=', now())
            )
            ->where(
                fn($q) => $q
                    ->whereNull('end_date')->orWhere('end_date', '>=', now())
            )
            ->where(
                fn($q) => $q
                    ->whereNull('usage_limit')->orWhereColumn('usage_count', '<', 'usage_limit')
            )
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'type', 'value', 'min_purchase', 'max_discount']);
    }
}
