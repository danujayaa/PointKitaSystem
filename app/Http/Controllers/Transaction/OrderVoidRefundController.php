<?php

namespace App\Http\Controllers\Transaction;

use App\Exports\RefundExport;
use App\Exports\VoidExport;
use App\Http\Controllers\Controller;
use App\Models\Transaction\OrderRefund;
use App\Models\Transaction\OrderVoid;
use App\Traits\HasCurrentStore;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class OrderVoidRefundController extends Controller
{
    use HasCurrentStore;

    /**
     * Daftar void (order yang dibatalkan).
     */
    public function voids(Request $request): View
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $query = OrderVoid::query()
            ->whereHas('order', fn($q) => $q->where('store_id', $store->id))
            ->with([
                'order:id,order_number,total,payment_status,order_status,created_at',
                'voidedBy:id,name',
            ]);

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->whereHas('order', fn($q) => $q->where('order_number', 'like', "%{$search}%"));
        }

        if ($request->filled('date')) {
            $date = \Carbon\Carbon::parse($request->input('date'));
            $query->whereDate('created_at', $date);
        }

        $voids = $query->latest('created_at')->paginate(10)->withQueryString();

        return view('order.voids.index', [
            'voids'       => $voids,
        ]);
    }

    /**
     * Daftar refund.
     */
    public function refunds(Request $request): View
    {
        $current = $this->currentStoreMember();
        $store   = $current->store;

        $query = OrderRefund::query()
            ->whereHas('order', fn($q) => $q->where('store_id', $store->id))
            ->with([
                'order:id,order_number,total,payment_status,order_status,created_at',
                'orderItem:id,product_name,quantity,subtotal',
                'approvedBy:id,name',
            ]);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->whereHas('order', fn($q) => $q->where('order_number', 'like', "%{$search}%"));
        }

        if ($request->filled('date')) {
            $date = \Carbon\Carbon::parse($request->input('date'));
            $query->whereDate('created_at', $date);
        }

        // Statistik
        $summaryQuery = OrderRefund::whereHas('order', fn($q) => $q->where('store_id', $store->id));

        $summary = [
            'pending'   => (clone $summaryQuery)->where('status', 'pending')->count(),
            'completed' => (clone $summaryQuery)->where('status', 'completed')->count(),
            'failed'    => (clone $summaryQuery)->where('status', 'failed')->count(),
            'total_pending_amount' => (float) (clone $summaryQuery)->where('status', 'pending')->sum('amount'),
        ];

        $refunds = $query->latest('created_at')->paginate(10)->withQueryString();

        return view('order.refunds.index', [
            'refunds'   => $refunds,
            'summary'   => $summary,
        ]);
    }

    public function exportVoids(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new VoidExport($current->store_id, $request),
            'void-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function exportRefunds(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new RefundExport($current->store_id, $request),
            'refund-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
