<?php

namespace App\Services\Transaction;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Models\FnB\DiningTable;
use App\Models\Inventory\InventoryItem;
use App\Models\Transaction\Customer;
use App\Models\Transaction\Order;
use App\Models\Transaction\OrderRefund;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function index(Store $store, Request $request): array
    {
        $storeId = $store->id;

        $request->validate([
            'customer_id' => ['nullable', 'uuid'],
            'user_id'     => ['nullable', 'uuid'],
        ]);

        $selectedCustomer = null;
        if ($request->filled('customer_id')) {
            $selectedCustomer = Customer::where('store_id', $storeId)
                ->whereKey($request->input('customer_id'))
                ->firstOrFail();
        }

        $selectedUser = null;
        if ($request->filled('user_id')) {
            $selectedUser = User::whereKey($request->input('user_id'))->firstOrFail();

            // Pastikan user ini anggota toko yang sama
            abort_unless(
                StoreMember::where('store_id', $storeId)
                    ->where('user_id', $selectedUser->id)
                    ->exists(),
                404
            );
        }

        $today     = Carbon::today();
        $tomorrow  = $today->copy()->addDay();
        $yesterday = $today->copy()->subDay();

        $query = Order::where('store_id', $storeId)
            ->where('is_active', true)
            ->with([
                'customer:id,name,phone',
                'user:id,name',
                'storePaymentMethod.paymentMethod:id,name,code',
                'items' => fn($q) => $q->where('is_active', true)->with(
                    'product:id,image_url',
                    'variant:id,name',
                    'modifiers:id,order_item_id,modifier_group_name,modifier_option_name,unit_price,quantity,subtotal',
                ),
                'paymentTransaction',
                'refunds',
                'void',
            ]);

        if ($selectedCustomer) {
            $query->where('customer_id', $selectedCustomer->id);
        }

        if ($selectedUser) {
            $query->where('user_id', $selectedUser->id);
        }

        $query->when($request->filled('q'), function ($q) use ($request) {
            $q->where('order_number', 'like', '%' . trim($request->input('q')) . '%');
        });

        // Support filter lama "process" → map ke 'open' + 'preparing'
        $query->when($request->filled('status'), function ($q) use ($request) {
            $status = $request->input('status');

            if ($status === 'process') {
                $q->whereIn('order_status', ['open', 'preparing']);
            } else {
                $q->where('order_status', $status);
            }
        });

        // Support filter payment_status
        $query->when($request->filled('payment_status'), function ($q) use ($request) {
            $q->where('payment_status', $request->input('payment_status'));
        });

        if ($request->filled('date')) {
            $date = Carbon::createFromFormat('Y-m-d', $request->input('date'));
            $query->where('created_at', '>=', $date->copy()->startOfDay())
                ->where('created_at', '<', $date->copy()->addDay()->startOfDay());
        }

        // METRICS
        $metrics = Order::where('store_id', $storeId)->selectRaw('
            COUNT(*) AS total_order,
            COALESCE(SUM(CASE WHEN order_status = ? AND created_at >= ? AND created_at < ? THEN 1 ELSE 0 END),0) AS today_completed,
            COALESCE(SUM(CASE WHEN order_status = ? AND created_at >= ? AND created_at < ? THEN 1 ELSE 0 END),0) AS yesterday_completed,
            COALESCE(SUM(CASE WHEN order_status IN (?,?,?) AND created_at >= ? AND created_at < ? THEN 1 ELSE 0 END),0) AS today_process,
            COALESCE(SUM(CASE WHEN created_at >= ? AND created_at < ? THEN total ELSE 0 END),0) AS income_today,
            COALESCE(SUM(CASE WHEN created_at >= ? AND created_at < ? THEN total ELSE 0 END),0) AS income_yesterday
        ', [
            'completed',
            $today,
            $tomorrow,
            'completed',
            $yesterday,
            $today,
            'open',
            'preparing',
            'served',
            $today,
            $tomorrow,
            $today,
            $tomorrow,
            $yesterday,
            $today,
        ])->first();

        $todayCompleted     = (int) $metrics->today_completed;
        $yesterdayCompleted = (int) $metrics->yesterday_completed;
        $todayProcess       = (int) $metrics->today_process;
        $totalOrder         = (int) $metrics->total_order;
        $incomeToday        = (float) $metrics->income_today;
        $incomeYesterday    = (float) $metrics->income_yesterday;

        $newOrderDifference = $todayCompleted - $yesterdayCompleted;
        $incomeGrowth = $incomeYesterday > 0
            ? round((($incomeToday - $incomeYesterday) / $incomeYesterday) * 100, 1)
            : 0;

        $orders = $query->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return compact(
            'todayCompleted',
            'todayProcess',
            'totalOrder',
            'incomeToday',
            'orders',
            'newOrderDifference',
            'incomeGrowth',
            'selectedCustomer',
            'selectedUser',
        );
    }

    public function complete(Order $order): array
    {
        if ($order->order_status === 'completed') {
            return ['updated' => false, 'message' => 'Pesanan sudah selesai.'];
        }

        if (!in_array($order->order_status, ['preparing', 'served', 'open'], true)) {
            return ['updated' => false, 'message' => 'Pesanan tidak dapat diselesaikan.'];
        }

        return DB::transaction(function () use ($order) {
            $order->update([
                'order_status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->releaseTables($order);

            return ['updated' => true, 'message' => 'Pesanan sudah selesai diantar.'];
        });
    }

    public function serve(Order $order): array
    {
        if ($order->order_type !== 'dine_in') {
            return [
                'updated' => false,
                'message' => 'Hanya pesanan dine-in yang dapat ditandai disajikan.',
            ];
        }

        if (!in_array($order->order_status, ['preparing', 'open'], true)) {
            return [
                'updated' => false,
                'message' => 'Pesanan tidak dapat disajikan pada status ini.',
            ];
        }

        $order->update(['order_status' => 'served']);

        return [
            'updated' => true,
            'message' => 'Pesanan ditandai sudah disajikan.',
        ];
    }

    /**
     * Cancel order + reversal stok + reversal poin.
     *
     * Diperbolehkan hanya kalau belum dibatalkan.
     * Kalau sudah completed → harus lewat refund (bukan cancel), tapi untuk
     * kesederhanaan, kita izinkan cancel dan reversal semua.
     */
    public function cancel(Order $order, ?string $reason = null): array
    {
        if ($order->order_status === 'cancelled') {
            return ['updated' => false, 'message' => 'Pesanan sudah dibatalkan.'];
        }

        return DB::transaction(function () use ($order, $reason) {

            /* -----------------------------------------------------------------
            * 1. Reversal stok
            * ----------------------------------------------------------------- */
            $mutations = $order->stockMutations()->where('type', 'out')->get();

            foreach ($mutations as $mutation) {
                $inventory = InventoryItem::where('id', $mutation->inventory_item_id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) continue;

                $returned = abs((float) $mutation->quantity);
                $before   = (float) $inventory->stock;
                $after    = $before + $returned;

                $inventory->update(['stock' => $after]);

                $order->stockMutations()->create([
                    'store_id'             => $mutation->store_id,
                    'inventory_item_id'    => $inventory->id,
                    'type'                 => 'return',
                    'movement_date'        => now(),
                    'quantity'             => $returned,
                    'unit_cost'            => $mutation->unit_cost,
                    'total_cost'           => (float) $mutation->unit_cost * $returned,
                    'stock_before'         => $before,
                    'stock_after'          => $after,
                    'source_type'          => Order::class,
                    'source_id'            => $order->id,
                    'reason_code'          => 'order_cancel',
                    'notes'                => "Reversal cancel order {$order->order_number}",
                    'created_by'           => auth()->id(),
                    'reversed_mutation_id' => $mutation->id,
                ]);
            }

            /* -----------------------------------------------------------------
            * 2. Reversal poin
            * ----------------------------------------------------------------- */
            if ($order->points_earned > 0 && $order->customer_id) {
                $customer = Customer::where('id', $order->customer_id)
                    ->lockForUpdate()
                    ->first();

                if ($customer) {
                    $customer->decrement('points', $order->points_earned);

                    $customer->pointLedgers()->create([
                        'order_id' => $order->id,
                        'type'     => 'adjustment',
                        'points'   => -$order->points_earned,
                        'notes'    => "Reversal cancel order {$order->order_number}",
                    ]);
                }
            }

            /* -----------------------------------------------------------------
            * 3. Cek apakah pembayaran sudah verified (dana masuk)
            * ----------------------------------------------------------------- */
            $verifiedTransaction = DB::table('payment_transactions')
                ->where('order_id', $order->id)
                ->where('payment_status', 'verified')
                ->lockForUpdate()
                ->first();

            $hasVerifiedPayment = $verifiedTransaction !== null;
            $refundableAmount   = $hasVerifiedPayment
                ? (float) $verifiedTransaction->amount_paid
                : 0;

            /* -----------------------------------------------------------------
            * 4. Buat order_voids — catat pembatalan
            * ----------------------------------------------------------------- */
            DB::table('order_voids')->insert([
                'id'              => (string) Str::uuid(),
                'order_id'        => $order->id,
                'voided_by'       => auth()->id(),
                'reason'          => $reason ?? 'Dibatalkan',
                'refunded_amount' => $refundableAmount,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            /* -----------------------------------------------------------------
            * 5. Buat order_refunds — per item, hanya kalau ada pembayaran verified
            * ----------------------------------------------------------------- */
            if ($hasVerifiedPayment && $refundableAmount > 0) {
                $items = $order->items()->where('is_active', true)->get();

                foreach ($items as $item) {
                    DB::table('order_refunds')->insert([
                        'id'             => (string) Str::uuid(),
                        'order_id'       => $order->id,
                        'order_item_id'  => $item->id,
                        'amount'         => (float) $item->subtotal,
                        'method_code'    => $order->storePaymentMethod?->paymentMethod?->code,
                        'status'         => 'pending',   // menunggu proses refund
                        'approved_by'    => auth()->id(),
                        'notes'          => "Refund otomatis dari pembatalan order {$order->order_number}",
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }

                /* -----------------------------------------------------------------
                * 6. Update payment_transactions — status refunded
                * ----------------------------------------------------------------- */
                DB::table('payment_transactions')
                    ->where('id', $verifiedTransaction->id)
                    ->update([
                        'payment_status' => 'refunded',
                        'updated_at'     => now(),
                    ]);
            }

            /* -----------------------------------------------------------------
            * 7. Update order
            * ----------------------------------------------------------------- */
            $order->update([
                'order_status'   => 'cancelled',
                'payment_status' => $order->payment_status === 'paid' ? 'refunded' : 'unpaid',
                'cancelled_at'   => now(),
                'cancel_reason'  => $reason,
            ]);

            $this->releaseTables($order);

            return [
                'updated' => true,
                'message' => $hasVerifiedPayment
                    ? 'Pesanan dibatalkan. Refund menunggu proses.'
                    : 'Pesanan dibatalkan dan stok dikembalikan.',
            ];
        });
    }

    public function completeRefund(Order $order, string $refundId, ?string $notes = null): array
    {
        $refund = OrderRefund::where('id', $refundId)
            ->where('order_id', $order->id)
            ->lockForUpdate()
            ->first();

        if (!$refund) {
            return ['updated' => false, 'message' => 'Data refund tidak ditemukan.'];
        }

        if ($refund->status !== 'pending') {
            return ['updated' => false, 'message' => 'Refund sudah diproses sebelumnya.'];
        }

        DB::table('order_refunds')
            ->where('id', $refundId)
            ->update([
                'status'      => 'completed',
                'approved_by' => auth()->id(),
                'notes'       => $notes ?? $refund->notes,
                'updated_at'  => now(),
            ]);

        return ['updated' => true, 'message' => 'Refund berhasil diselesaikan.'];
    }

    public function rejectRefund(string $refundId, string $reason): array
    {
        if (empty(trim($reason))) {
            return ['updated' => false, 'message' => 'Alasan penolakan wajib diisi.'];
        }

        $refund = DB::table('order_refunds')
            ->where('id', $refundId)
            ->lockForUpdate()
            ->first();

        if (!$refund) {
            return ['updated' => false, 'message' => 'Data refund tidak ditemukan.'];
        }

        if ($refund->status !== 'pending') {
            return ['updated' => false, 'message' => 'Refund sudah diproses sebelumnya.'];
        }

        DB::table('order_refunds')
            ->where('id', $refundId)
            ->update([
                'status'      => 'failed',
                'approved_by' => auth()->id(),
                'notes'       => $reason,
                'updated_at'  => now(),
            ]);

        return ['updated' => true, 'message' => 'Refund ditolak.'];
    }

    private function releaseTables(Order $order): void
    {
        $tableIds = DB::table('order_tables')
            ->where('order_id', $order->id)
            ->pluck('dining_table_id')
            ->all();

        if (!empty($tableIds)) {
            DiningTable::whereIn('id', $tableIds)
                ->update(['status' => 'available']);
        }
    }
}
