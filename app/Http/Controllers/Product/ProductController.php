<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Models\Core\Store;
use App\Models\FnB\ModifierGroup;
use App\Models\Inventory\InventoryItem;
use App\Models\Product\Category;
use App\Models\Product\Product;
use App\Models\Product\Unit;
use App\Services\Product\ProductService;
use App\Services\Product\ProductStatisticService;
use App\Services\Product\ProductStockService;
use App\Support\StoragePath;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected ProductService $productService,
        protected ProductStatisticService $statisticService,
        protected ProductStockService $stockService
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $products   = $this->productService->paginate($store, $request);
        $statistics = $this->statisticService->summary($store);

        return view('product.index', array_merge(
            [
                'products'         => $products,
                'categories'       => $this->categories($current->store),
                'units'            => $this->units($current->store),
                'canManageProduct' => $this->hasPermission($current, 'product.manage'),
                'canManageVariant' => $this->hasPermission($current, 'product.variant.manage'),
                'canManageModifier' => $this->hasPermission($current, 'product.modifier.manage'),
                'usesVariant'      => $store->effectiveUsesVariant(),
                'usesModifier'     => $store->effectiveUsesModifier(),
            ],
            $statistics
        ));
    }

    public function create(Request $request)
    {
        $current = $this->currentStoreMember();

        if (! $this->hasPermission($current, 'product.manage')) {
            return $this->denyAccess($request, 'Anda tidak memiliki izin untuk menambah produk.');
        }

        $store     = $current->store;
        $fixedKind = $this->resolveProductKind($store);

        $data = [
            'product'         => null,
            'categories'      => $this->categories($store),
            'units'           => $this->units($store),
            'inventory_items' => $this->inventoryItems($store),
            'fixed_kind'      => $fixedKind,
            'kind_label'      => $this->kindLabel($fixedKind),
            'uses_variant'    => $store->effectiveUsesVariant(),
            'uses_modifier'   => $store->effectiveUsesModifier(),
            'variants'        => collect(),
            'modifier_groups' => $this->modifierGroupsForForm($store),
            'assigned_modifier_group_ids' => [],
        ];

        $view = view('product.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('product.form-page', $data);
    }

    public function edit(Request $request, Product $product)
    {
        $current = $this->currentStoreMember();

        if ((string) $product->store_id !== (string) $current->store_id) {
            return $this->denyAccess($request, 'Produk tidak ditemukan di toko Anda.', 404);
        }

        if (! $this->hasPermission($current, 'product.manage')) {
            return $this->denyAccess($request, 'Anda tidak memiliki izin untuk mengubah produk.');
        }

        $product->load([
            'category',
            'unit',
            'inventoryItem',
            'bomItems.unit',
            'variants',
            'modifierGroups',
        ]);

        $store     = $current->store;
        $fixedKind = $this->resolveProductKind($store);

        $data = [
            'product'         => $product,
            'categories'      => $this->categories($store),
            'units'           => $this->units($store),
            'inventory_items' => $this->inventoryItems($store),
            'fixed_kind'      => $fixedKind,
            'kind_label'      => $this->kindLabel($fixedKind),
            'uses_variant'    => $store->effectiveUsesVariant(),
            'uses_modifier'   => $store->effectiveUsesModifier(),
            'variants'        => $product->variants,
            'modifier_groups' => $this->modifierGroupsForForm($store),
            'assigned_modifier_group_ids' => $product->modifierGroups->pluck('id')->all(),
        ];

        $view = view('product.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('product.form-page', $data);
    }

    public function show(Request $request, Product $product)
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        if ((string) $product->store_id !== (string) $store->id) {
            return $this->denyAccess($request, 'Produk tidak ditemukan di toko Anda.', 404);
        }

        $product->load([
            'category',
            'unit',
            'inventoryItem.unit',
            'bomItems.unit',
            'variants' => fn($q) => $q->where('is_active', true)->orderBy('sort_order'),
            'modifierGroups' => fn($q) => $q->where('is_active', true),
            'modifierGroups.options' => fn($q) => $q->where('is_active', true)->orderBy('sort_order'),
        ]);

        $data = [
            'product'          => $product,
            'calculatedStock'  => $this->stockService->calculate($product),
            'usesVariant'      => $store->effectiveUsesVariant(),
            'usesModifier'     => $store->effectiveUsesModifier(),
            'canManageProduct' => $this->hasPermission($current, 'product.manage'),
        ];

        $view = view('product.partials._detail', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('product.show', $data);
    }

    public function store(ProductRequest $request)
    {
        $current = $this->currentStoreMember();

        if (! $this->hasPermission($current, 'product.manage')) {
            return $this->denyAccess($request, 'Anda tidak memiliki izin untuk menambah produk.');
        }

        $data = $request->validated();
        $data['product_kind'] = $this->resolveProductKind($current->store);

        if ($request->hasFile('image_url')) {
            try {
                $data['image_url'] = $this->storeImage(
                    $request->file('image_url'),
                    $data['name'],
                    $current->store
                );
            } catch (Throwable $e) {
                Log::error('Gagal upload gambar produk', ['error' => $e->getMessage()]);

                return back()
                    ->withInput()
                    ->with('toast', $this->toast(
                        'error',
                        'Gagal mengunggah gambar',
                        'Terjadi kesalahan saat menyimpan gambar produk. Silakan coba lagi.'
                    ));
            }
        }

        try {
            $this->productService->create($current->store, $data);
        } catch (Throwable $e) {
            // Hapus gambar yang sudah terlanjur di-upload bila create gagal
            if (! empty($data['image_url'])) {
                Storage::disk('public')->delete($data['image_url']);
            }

            Log::error('Gagal membuat produk', [
                'store_id' => $current->store_id,
                'error'    => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'error',
                    'Produk gagal ditambahkan',
                    'Terjadi kesalahan saat menyimpan produk. Silakan coba lagi.'
                ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Produk berhasil ditambahkan',
            'Silakan verifikasi email Anda terlebih dahulu.'
        ));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $current = $this->currentStoreMember();

        if ((string) $product->store_id !== (string) $current->store_id) {
            return $this->denyAccess($request, 'Produk tidak ditemukan di toko Anda.', 404);
        }

        if (! $this->hasPermission($current, 'product.manage')) {
            return $this->denyAccess($request, 'Anda tidak memiliki izin untuk mengubah produk.');
        }

        $data = $request->validated();
        $data['product_kind'] = $this->resolveProductKind($current->store);

        $oldImage = $product->image_url;
        $newImage = null;

        if ($request->hasFile('image_url')) {
            try {
                $newImage = $this->storeImage(
                    $request->file('image_url'),
                    $data['name'] ?? $product->name,
                    $current->store
                );
                $data['image_url'] = $newImage;
            } catch (Throwable $e) {
                Log::error('Gagal upload gambar produk (update)', ['error' => $e->getMessage()]);

                return back()
                    ->withInput()
                    ->with('toast', $this->toast(
                        'error',
                        'Gagal mengunggah gambar',
                        'Terjadi kesalahan saat menyimpan gambar produk. Silakan coba lagi.'
                    ));
            }
        }

        try {
            $result = $this->productService->update($current->store, $product, $data);
        } catch (Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            Log::error('Gagal update produk', [
                'product_id' => $product->id,
                'error'      => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('toast', $this->toast(
                    'error',
                    'Produk gagal diperbarui',
                    'Terjadi kesalahan saat menyimpan perubahan. Silakan coba lagi.'
                ));
        }

        // Hapus gambar lama hanya jika update benar-benar terjadi & gambar diganti
        if (($result['updated'] ?? false) && $newImage && $oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        // Jika service menyatakan tidak ada perubahan → warning
        if (! ($result['updated'] ?? false)) {
            return back()->with('toast', $this->toast(
                'warning',
                'Tidak ada perubahan',
                $result['message'] ?? 'Data produk tidak berubah karena tidak ada field yang diperbarui.'
            ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Produk berhasil diperbarui',
            $result['message'] ?? 'Perubahan produk telah disimpan.'
        ));
    }

    public function destroy(Product $product)
    {
        $current = $this->currentStoreMember();

        if ((string) $product->store_id !== (string) $current->store_id) {
            return $this->denyAccess(request(), 'Produk tidak ditemukan di toko Anda.', 404);
        }

        if (! $this->hasPermission($current, 'product.manage')) {
            return $this->denyAccess(request(), 'Anda tidak memiliki izin untuk menghapus produk.');
        }

        try {
            $this->productService->delete($product);
        } catch (Throwable $e) {
            Log::error('Gagal hapus produk', [
                'product_id' => $product->id,
                'error'      => $e->getMessage(),
            ]);

            return back()->with('toast', $this->toast(
                'error',
                'Produk gagal dihapus',
                'Produk mungkin masih digunakan pada transaksi atau resep. Silakan coba lagi.'
            ));
        }

        return back()->with('toast', $this->toast(
            'success',
            'Produk berhasil dihapus',
            'Produk telah dihapus dari daftar.'
        ));
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    private function toast(string $type, string $title, string $message = ''): array
    {
        return [
            'type'    => $type, // success | warning | error | info
            'title'   => $title,
            'message' => $message,
        ];
    }

    /**
     * Kirim response untuk kasus akses ditolak / data tidak ditemukan.
     * Bisa JSON (AJAX) atau redirect dengan toast.
     */
    private function denyAccess(Request $request, string $message, int $status = 403)
    {
        $type  = $status === 404 ? 'warning' : 'error';
        $title = $status === 404 ? 'Data tidak ditemukan' : 'Akses ditolak';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'toast' => $this->toast($type, $title, $message),
            ], $status);
        }

        return back()->with('toast', $this->toast($type, $title, $message));
    }

    private function productPayload(Product $product): array
    {
        return [
            'id'               => $product->id,
            'product_kind'     => $product->product_kind,
            'name'             => $product->name,
            'description'      => $product->description,
            'price'            => (float) $product->price,
            'cost_price'       => (float) $product->cost_price,
            'sku'              => $product->sku,
            'barcode'          => $product->barcode,
            'image_url'        => $product->image_url,
            'category_id'      => $product->category_id,
            'unit_id'          => $product->unit_id,
            'track_stock'      => (bool) $product->track_stock,
            'allow_negative_stock' => (bool) $product->allow_negative_stock,
            'min_stock'        => (float) $product->min_stock,
            'preparation_time' => (int) $product->preparation_time,
            'is_sellable'      => (bool) $product->is_sellable,
            'has_variants'     => (bool) $product->has_variants,
            'is_active'        => (bool) $product->is_active,
            'sort_order'       => (int) $product->sort_order,
            'category'         => $product->category ? ['id' => $product->category->id, 'name' => $product->category->name] : null,
            'unit'             => $product->unit ? ['id' => $product->unit->id, 'name' => $product->unit->name] : null,
            'bom' => $product->bomItems->map(fn($item) => [
                'inventory_item_id' => $item->id,
                'name'              => $item->name,
                'unit_name'         => $item->unit?->name,
                'quantity'          => (float) $item->pivot->quantity,
                'yield_quantity'    => (float) $item->pivot->yield_quantity,
                'waste_percentage'  => (float) $item->pivot->waste_percentage,
                'is_optional'       => (bool) $item->pivot->is_optional,
            ])->values(),
        ];
    }

    private function storeImage($file, string $name, Store $store): string
    {
        return $file->storeAs(
            StoragePath::category($store, 'products', false),
            StoragePath::filename($name, $file->extension(), 60),
            'public'
        );
    }

    private function categories($store)
    {
        return Category::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);
    }

    private function units($store)
    {
        return Unit::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);
    }

    private function inventoryItems($store)
    {
        return InventoryItem::where('store_id', $store->id)
            ->where('is_active', true)
            ->with('unit:id,name')
            ->orderBy('name')
            ->get(['id', 'name', 'unit_id'])
            ->map(fn($i) => [
                'id'        => $i->id,
                'name'      => $i->name,
                'unit_id'   => $i->unit_id,
                'unit_name' => $i->unit?->name,
            ]);
    }

    private function resolveProductKind(Store $store): string
    {
        $slug = $store->businessType?->slug;

        if (! $slug) {
            return config('business_types.default_product_kind', 'retail');
        }

        return config("business_types.product_kind_by_slug.{$slug}")
            ?? config('business_types.default_product_kind', 'retail');
    }

    private function kindLabel(string $kind): string
    {
        return config("business_types.labels.{$kind}", ucfirst($kind));
    }

    private function modifierGroupsForForm($store): array
    {
        return ModifierGroup::where('store_id', $store->id)
            ->where('is_active', true)
            ->with(['options' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('name')
            ->get()
            ->map(fn($group) => [
                'id'            => $group->id,
                'name'          => $group->name,
                'is_required'   => (bool) $group->is_required,
                'min_selection' => (int) $group->min_selection,
                'max_selection' => (int) $group->max_selection,
                'options'       => $group->options->map(fn($opt) => [
                    'id'    => $opt->id,
                    'name'  => $opt->name,
                    'price' => (float) $opt->price,
                ])->values(),
            ])
            ->values()
            ->all();
    }
}
