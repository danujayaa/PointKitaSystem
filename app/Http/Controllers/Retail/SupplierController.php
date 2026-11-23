<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Http\Requests\Retail\SupplierRequest;
use App\Models\Retail\Supplier;
use App\Services\Retail\SupplierService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SupplierController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected SupplierService $supplierService
    ) {}

    public function index(Request $request): View
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $suppliers = $this->supplierService->paginate($store, $request);

        return view('supplier.index', [
            'store'          => $store,
            'suppliers'      => $suppliers,
            'totalSupplier'  => Supplier::where('store_id', $store->id)
                ->where('is_active', true)
                ->count(),
            'canManageSupplier' => $this->hasPermission($current, 'supplier.manage'),
        ]);
    }

    public function create(Request $request)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            $this->hasPermission($current, 'supplier.manage'),
            403,
            'Anda tidak berhak menambah supplier.'
        );

        $data = [
            'supplier' => null,
        ];

        $view = view('supplier.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('supplier.form-page', $data);
    }

    public function edit(Request $request, Supplier $supplier)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $supplier->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'supplier.manage'),
            403,
            'Anda tidak berhak mengubah supplier.'
        );

        $data = [
            'supplier' => $supplier,
        ];

        $view = view('supplier.partials._form', $data);

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('supplier.form-page', $data);
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            $this->hasPermission($current, 'supplier.manage'),
            403,
            'Anda tidak berhak menambah supplier.'
        );

        try {
            $this->supplierService->create($current->store, $request->validated());

            return redirect()
                ->route('supplier.index')
                ->with('success', 'Supplier berhasil ditambahkan.');
        } catch (ValidationException $e) {
            return redirect()
                ->route('supplier.index')
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $supplier->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'supplier.manage'),
            403,
            'Anda tidak berhak mengubah supplier.'
        );

        try {
            $result = $this->supplierService->update(
                $current->store,
                $supplier,
                $request->validated()
            );

            return redirect()
                ->route('supplier.index')
                ->with($result['updated'] ? 'success' : 'info', $result['message']);
        } catch (ValidationException $e) {
            return redirect()
                ->route('supplier.index')
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $supplier->store_id === (string) $current->store_id,
            404
        );

        abort_unless(
            $this->hasPermission($current, 'supplier.manage'),
            403,
            'Anda tidak berhak menonaktifkan supplier.'
        );

        try {
            $this->supplierService->delete($current->store, $supplier);

            return redirect()
                ->route('supplier.index')
                ->with('success', 'Supplier berhasil dinonaktifkan.');
        } catch (ValidationException $e) {
            return redirect()
                ->route('supplier.index')
                ->withErrors($e->errors());
        }
    }
}
