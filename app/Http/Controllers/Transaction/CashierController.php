<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cashier\CheckoutRequest;
use App\Http\Requests\Customer\CustomerRequest;
use App\Http\Requests\Customer\CustomerSearchRequest;
use App\Models\FnB\DiningArea;
use App\Models\FnB\DiningTable;
use App\Services\Transaction\CashierService;
use App\Services\Transaction\CashierShiftService;
use App\Services\Transaction\CheckoutService;
use App\Services\Transaction\CustomerService;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected CashierService $cashierService,
        protected CheckoutService $checkoutService,
        protected CustomerService $customerService
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        $activeShift = app(CashierShiftService::class)
            ->activeShift($store, $current);

        if (!$activeShift && $current->role === 'cashier') {
            return redirect()
                ->route('dashboard.index')
                ->with('info', 'Buka shift dulu sebelum mulai transaksi.');
        }

        $products       = $this->cashierService->products($store, $request);
        $categories     = $this->cashierService->categories($store);
        $paymentMethods = $this->cashierService->paymentMethods($store);
        $promotions     = $this->cashierService->promotions($store);

        // Inisialisasi default
        $areas  = collect();
        $tables = collect();

        if ($store->effectiveUsesTable()) {
            $areas = DiningArea::where('store_id', $store->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name']);

            $tables = DiningTable::with('area:id,name')
                ->where('store_id', $store->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'dining_area_id', 'table_number', 'capacity', 'status']);
        }

        return view('cashier.index', [
            'store'          => $store,
            'products'       => $products,
            'categories'     => $categories,
            'paymentMethods' => $paymentMethods,
            'promotions'     => $promotions,
            'tables'         => $tables,
            'areas'          => $areas,
            'usesTable'      => $store->effectiveUsesTable(),
            'usesKitchen'    => $store->effectiveUsesKitchen(),
            'usesModifier'   => $store->effectiveUsesModifier(),
            'usesVariant'    => $store->effectiveUsesVariant(),
        ]);
    }

    public function checkout(CheckoutRequest $request)
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $order = $this->checkoutService->checkout(
            $store,
            auth()->user(),
            $current,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan.',
            'data' => [
                'order_id'        => $order->id,
                'order_number'    => $order->order_number,
                'subtotal'        => (float) $order->subtotal,
                'tax_amount'      => (float) $order->tax_amount,
                'service_amount'  => (float) $order->service_amount,
                'discount_amount' => (float) $order->discount_amount,
                'total'           => (float) $order->total,
                'cash_paid'       => (float) $order->cash_paid,
                'change_amount'   => (float) $order->change_amount,
                'payment_method'  => $order->storePaymentMethod?->paymentMethod?->name,
            ],
        ]);
    }

    public function searchMember(CustomerSearchRequest $request)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        $phone = $request->validated('phone');

        $customer = $this->customerService->searchMember(
            $store,
            $phone
        );

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan.',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Member ditemukan.',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'points' => $customer->points,
            ],
        ]);
    }

    public function storeMember(CustomerRequest $request)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        $customer = $this->customerService->storeMember(
            $store,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil didaftarkan.',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'points' => $customer->points,
                'last_visit' => $customer->last_visit,
            ],
        ]);
    }
}
