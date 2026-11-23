<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CategoryRequest;
use App\Models\Product\Category;
use App\Services\Product\CategoryService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected CategoryService $service
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        abort_unless($this->hasPermission($current, 'product.manage'), 403);

        $categories = Category::where('store_id', $current->store_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);

        $view = view('product.partials._category-manager', compact('categories'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('product.category-page', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        $this->service->create(
            $this->currentStoreMember()->store,
            $request->validated()
        );

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(
        CategoryRequest $request,
        Category $category
    ) {
        abort_unless(
            $category->store_id === $this->currentStoreMember()->store->id,
            404
        );

        $result = $this->service->update(
            $category,
            $request->validated()
        );

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function destroy(
        Category $category
    ) {
        abort_unless(
            $category->store_id === $this->currentStoreMember()->store->id,
            404
        );

        $this->service->delete($category);

        return back()->with(
            'success',
            'Kategori berhasil dinonaktifkan.'
        );
    }
}
