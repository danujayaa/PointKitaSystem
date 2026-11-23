<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;

class VariantOverviewController extends Controller
{
    use HasCurrentStore;

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        abort_unless($current->store->effectiveUsesVariant(), 403);

        $products = Product::with(['variants' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->where('store_id', $current->store_id)
            ->where('is_active', true)
            ->where('has_variants', true)
            ->orderBy('name')
            ->get();

        $view = view('product.partials._variant-manager', compact('products'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('product.variants-page', compact('products'));
    }
}
