<?php

namespace App\Http\Controllers\Transaction;

use App\Exports\OrderExport;
use App\Http\Controllers\Controller;
use App\Models\Transaction\Order;
use App\Services\Transaction\OrderService;
use App\Support\StoragePath;
use App\Traits\HasCurrentStore;
use Illuminate\Http\JsonResponse;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        $data = $this->orderService->index(
            $store,
            $request
        );

        return view('order.index', $data);
    }

    public function show(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $order->store_id === (string) $current->store_id, 404);

        $order->load([
            'customer:id,name,phone',
            'user:id,name',
            'storePaymentMethod.paymentMethod:id,name,code',
            'items' => fn($q) => $q->where('is_active', true)->with([
                'product:id,image_url',
                'variant:id,name',
                'modifiers',
            ]),
            'paymentTransaction',
            'refunds',
            'diningTable:id,table_number',
        ]);

        $view = view('order.partials._detail', compact('order'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('order.show', compact('order'));
    }

    public function complete(Order $order)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        abort_unless(
            (string) $order->store_id === (string) $store->id,
            404
        );

        $result = $this->orderService->complete($order);

        return back()->with(
            $result['updated']
                ? 'success'
                : 'info',
            $result['message']
        );
    }

    public function verifyForm(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $order->store_id === (string) $current->store_id, 404);

        $view = view('order.partials._verify', compact('order'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('order.verify-page', compact('order'));
    }

    public function verify(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        abort_unless(
            (string) $order->store_id === (string) $store->id,
            404
        );

        $request->validate([
            'reference_number' => ['required', 'string', 'max:100'],
            'proof_image'      => ['nullable', 'image', 'max:2048'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($request, $order, $store) {
            $transaction = DB::table('payment_transactions')
                ->where('order_id', $order->id)
                ->where('payment_status', 'pending')
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                return back()->with('info', 'Tidak ada pembayaran pending untuk order ini.');
            }

            $proofPath = null;
            if ($request->hasFile('proof_image')) {
                $file = $request->file('proof_image');

                $proofPath = $file->storeAs(
                    StoragePath::category($store, 'payment-proofs'),
                    StoragePath::filename($order->order_number . '-proof', $file->extension()),
                    'public'
                );
            }

            DB::table('payment_transactions')
                ->where('id', $transaction->id)
                ->update([
                    'payment_status'   => 'verified',
                    'reference_number' => $request->input('reference_number'),
                    'proof_image_path' => $proofPath,
                    'verified_by'      => auth()->id(),
                    'verified_at'      => now(),
                    'notes'            => $request->input('notes'),
                    'updated_at'       => now(),
                ]);

            $hasMenuItems = $order->items()
                ->whereHas('product', fn($q) => $q->where('product_kind', 'menu'))
                ->exists();

            if ($hasMenuItems) {
                $nextStatus = $order->order_type === 'dine_in' ? 'preparing' : 'served';
                $order->update([
                    'payment_status' => 'paid',
                    'order_status'   => $nextStatus,
                    'completed_at'   => null,
                ]);
            } else {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status'   => 'completed',
                    'completed_at'   => now(),
                ]);
            }

            return back()->with('success', 'Pembayaran berhasil diverifikasi.');
        });
    }

    public function serve(Order $order)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        abort_unless(
            (string) $order->store_id === (string) $store->id,
            404
        );

        $result = $this->orderService->serve($order);

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function cancelForm(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();
        abort_unless((string) $order->store_id === (string) $current->store_id, 404);

        $view = view('order.partials._cancel', compact('order'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('order.cancel-page', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        abort_unless(
            (string) $order->store_id === (string) $store->id,
            404
        );

        $result = $this->orderService->cancel(
            $order,
            $request->input('reason')
        );

        return back()->with(
            $result['updated']
                ? 'success'
                : 'info',
            $result['message']
        );
    }

    public function completeRefund(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $order->store_id === (string) $current->store->id,
            404
        );

        $result = $this->orderService->completeRefund(
            $order,
            $request->input('refund_id'),
            $request->input('notes')
        );

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function rejectRefund(Request $request, Order $order)
    {
        $current = $this->currentStoreMember();

        abort_unless(
            (string) $order->store_id === (string) $current->store->id,
            404
        );

        $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $result = $this->orderService->rejectRefund(
            $request->input('refund_id'),
            $request->input('reason')
        );

        return back()->with(
            $result['updated'] ? 'success' : 'info',
            $result['message']
        );
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new OrderExport($current->store_id, $request),
            'pesanan-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
