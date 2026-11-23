<?php

namespace App\Services\Transaction;

use App\Models\Transaction\CashierShift;
use App\Models\Transaction\CashMovement;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashierShiftService
{
    /**
     * Ambil shift aktif milik member di store.
     */
    public function activeShift(Store $store, StoreMember $member): ?CashierShift
    {
        return CashierShift::query()
            ->where('store_id', $store->id)
            ->where('store_member_id', $member->id)
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
    }

    /**
     * Buka shift baru.
     */
    public function open(Store $store, StoreMember $member, float $startingCash, ?string $notes = null): CashierShift
    {
        return DB::transaction(function () use ($store, $member, $startingCash, $notes) {

            // Cek apakah sudah ada shift aktif
            $active = $this->activeShift($store, $member);

            if ($active) {
                throw ValidationException::withMessages([
                    'shift' => 'Anda masih memiliki shift aktif. Tutup shift sebelumnya terlebih dahulu.',
                ]);
            }

            // Cek apakah ada shift lain di toko yang masih open (toko lain kasir)
            $otherOpen = CashierShift::query()
                ->where('store_id', $store->id)
                ->where('status', 'open')
                ->where('store_member_id', '!=', $member->id)
                ->exists();

            if ($otherOpen) {
                // Opsional: tolak kalau toko tidak izinkan multi-shift parallel
                // throw ValidationException::withMessages([
                //     'shift' => 'Masih ada kasir lain yang membuka shift. Tutup shift tersebut dulu.',
                // ]);
                // Untuk sekarang, izinkan multi-shift (setiap kasir bisa punya shift sendiri)
            }

            return CashierShift::create([
                'store_id'        => $store->id,
                'store_member_id' => $member->id,
                'starting_cash'   => $startingCash,
                'expected_cash'   => $startingCash,
                'closing_cash'    => 0,
                'difference'      => 0,
                'status'          => 'open',
                'opened_at'       => now(),
                'notes'           => $notes,
            ]);
        });
    }

    /**
     * Ringkasan kas shift — dipakai di modal tutup shift.
     */
    public function summary(CashierShift $shift): array
    {
        // Penjualan tunai di shift ini
        $cashSales = Order::query()
            ->where('cashier_shift_id', $shift->id)
            ->where('order_status', '!=', 'cancelled')
            ->whereHas('storePaymentMethod.paymentMethod', function ($q) {
                $q->whereIn('code', ['cash', 'tunai']);
            })
            ->sum('total');

        // Penjualan non-tunai
        $nonCashSales = Order::query()
            ->where('cashier_shift_id', $shift->id)
            ->where('order_status', '!=', 'cancelled')
            ->whereHas('storePaymentMethod.paymentMethod', function ($q) {
                $q->whereNotIn('code', ['cash', 'tunai']);
            })
            ->sum('total');

        // Jumlah transaksi (bukan cancelled)
        $transactionCount = Order::query()
            ->where('cashier_shift_id', $shift->id)
            ->where('order_status', '!=', 'cancelled')
            ->count();

        // Kas masuk/keluar
        $cashIn = CashMovement::query()
            ->where('cashier_shift_id', $shift->id)
            ->where('type', 'in')
            ->sum('amount');

        $cashOut = CashMovement::query()
            ->where('cashier_shift_id', $shift->id)
            ->where('type', 'out')
            ->sum('amount');

        // Kas yang seharusnya ada di laci
        $expectedCash = (float) $shift->starting_cash
            + (float) $cashSales
            + (float) $cashIn
            - (float) $cashOut;

        // Order yang belum selesai di shift ini (blocking kalau ada)
        $pendingOrders = Order::query()
            ->where('cashier_shift_id', $shift->id)
            ->whereIn('order_status', ['open', 'preparing', 'served'])
            ->count();

        return [
            'starting_cash'     => (float) $shift->starting_cash,
            'cash_sales'        => (float) $cashSales,
            'non_cash_sales'    => (float) $nonCashSales,
            'total_sales'       => (float) $cashSales + (float) $nonCashSales,
            'transaction_count' => (int) $transactionCount,
            'cash_in'           => (float) $cashIn,
            'cash_out'          => (float) $cashOut,
            'expected_cash'     => $expectedCash,
            'pending_orders'    => (int) $pendingOrders,
        ];
    }

    /**
     * Tutup shift.
     */
    public function close(CashierShift $shift, float $closingCash, ?string $notes = null): array
    {
        if (!$shift->isOpen()) {
            throw ValidationException::withMessages([
                'shift' => 'Shift sudah ditutup.',
            ]);
        }

        $summary = $this->summary($shift);

        // Cek order pending
        if ($summary['pending_orders'] > 0) {
            throw ValidationException::withMessages([
                'shift' => "Masih ada {$summary['pending_orders']} pesanan yang belum selesai. Selesaikan atau batalkan dulu sebelum tutup shift.",
            ]);
        }

        $difference = $closingCash - $summary['expected_cash'];

        $shift->update([
            'expected_cash' => $summary['expected_cash'],
            'closing_cash'  => $closingCash,
            'difference'    => $difference,
            'status'        => 'closed',
            'closed_at'     => now(),
            'notes'         => $notes ?? $shift->notes,
        ]);

        return [
            'shift'       => $shift->fresh(),
            'summary'     => $summary,
            'difference'  => $difference,
            'message'     => 'Shift berhasil ditutup.'
                . ($difference == 0
                    ? ' Kas sesuai.'
                    : ' Selisih: Rp ' . number_format($difference, 0, ',', '.')),
        ];
    }
}
