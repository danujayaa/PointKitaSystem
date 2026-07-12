<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    // Ambil store_id dari session (set saat login)
    private function storeId(): string
    {
        $storeId = session('active_store_id');

        if (!$storeId) {
            abort(403, 'Store tidak ditemukan. Silakan login ulang.');
        }

        return $storeId;
    }

    // ── INDEX: Daftar semua produk ──────────────────────────
    // GET /produk
    public function index(Request $request): View
    {
        $query = Product::with('category')
            ->where('store_id', $this->storeId())
            ->search($request->q)
            ->byCategory($request->category_id)
            ->orderBy('sort_order')
            ->orderBy('name');

        // Filter status
        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::where('store_id', $this->storeId())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $totalProduk   = Product::where('store_id', $this->storeId())->count();
        $produkAktif   = Product::where('store_id', $this->storeId())->where('is_active', true)->count();
        $stokMenipis   = Product::where('store_id', $this->storeId())
            ->where('track_stock', true)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        return view('produk', compact(
            'products',
            'categories',
            'totalProduk',
            'produkAktif',
            'stokMenipis'
        ));
    }

    // ── CREATE: Form tambah produk ──────────────────────────
    // GET /produk/create
    public function create(): View
    {
        $categories = Category::where('store_id', $this->storeId())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('produk.create', compact('categories'));
    }

    // ── STORE: Simpan produk baru ───────────────────────────
    // POST /produk
    public function store(ProductRequest $request): RedirectResponse
    {
        Product::create([
            ...$request->validated(),
            'store_id'    => $this->storeId(),
            'track_stock' => $request->boolean('track_stock', true),
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('produk.index')
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Produk Ditambahkan',
                'message' => '"' . $request->name . '" berhasil disimpan.',
            ]);
    }

    // ── EDIT: Form edit produk ──────────────────────────────
    // GET /produk/{id}/edit
    public function edit(Product $product): View
    {
        // Pastikan produk milik toko ini
        abort_if($product->store_id !== $this->storeId(), 403);

        $categories = Category::where('store_id', $this->storeId())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('produk.edit', compact('product', 'categories'));
    }

    // ── UPDATE: Simpan perubahan ────────────────────────────
    // PUT /produk/{id}
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        abort_if($product->store_id !== $this->storeId(), 403);

        $product->update([
            ...$request->validated(),
            'track_stock' => $request->boolean('track_stock'),
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('produk.index')
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Produk Diperbarui',
                'message' => '"' . $product->name . '" berhasil diperbarui.',
            ]);
    }

    // ── DESTROY: Hapus produk ───────────────────────────────
    // DELETE /produk/{id}
    public function destroy(Product $product): RedirectResponse
    {
        abort_if($product->store_id !== $this->storeId(), 403);

        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('produk.index')
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Produk Dihapus',
                'message' => '"' . $name . '" telah dihapus.',
            ]);
    }

    // ── TOGGLE AKTIF/NONAKTIF (via AJAX) ───────────────────
    // PATCH /produk/{id}/toggle
    public function toggle(Product $product)
    {
        abort_if($product->store_id !== $this->storeId(), 403);

        $product->update(['is_active' => ! $product->is_active]);

        return response()->json([
            'is_active' => $product->is_active,
            'message'   => $product->is_active ? 'Produk diaktifkan.' : 'Produk dinonaktifkan.',
        ]);
    }
}
