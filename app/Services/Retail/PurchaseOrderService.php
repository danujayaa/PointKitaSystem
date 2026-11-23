<?php

namespace App\Services\Retail;

use App\Models\Inventory\InventoryItem;
use App\Models\Retail\PurchaseOrder;
use App\Models\Retail\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrderService
{
    public function __construct() {}

    public function store(array $data, string $storeId, ?string $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($data, $storeId, $userId) {
            // Validasi supplier milik store
            $supplier = Supplier::where('store_id', $storeId)
                ->where('is_active', true)
                ->findOrFail($data['supplier_id']);

            $po = PurchaseOrder::create([
                'store_id'               => $storeId,
                'supplier_id'            => $supplier->id,
                'po_number'              => $this->generateNumber($storeId),
                'status'                 => 'draft',
                'order_date'             => $data['order_date'],
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'tax_amount'             => $data['tax_amount'] ?? 0,
                'notes'                  => $data['notes'] ?? null,
                'created_by'             => $userId,
            ]);

            $subtotal = 0;

            foreach ($data['items'] as $row) {
                $item = InventoryItem::where('store_id', $storeId)
                    ->findOrFail($row['inventory_item_id']);

                $qty    = (float) $row['ordered_quantity'];
                $cost   = (float) $row['unit_cost'];
                $lineTotal = $qty * $cost;

                $po->items()->create([
                    'inventory_item_id' => $item->id,
                    'ordered_quantity'  => $qty,
                    'received_quantity' => 0,
                    'unit_cost'         => $cost,
                    'subtotal'          => $lineTotal,
                ]);

                $subtotal += $lineTotal;
            }

            $po->update([
                'subtotal'     => $subtotal,
                'total_amount' => $subtotal + (float) ($data['tax_amount'] ?? 0),
            ]);

            return $po->fresh('items');
        });
    }

    public function update(PurchaseOrder $po, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $data) {
            // Hapus item lama, buat ulang (paling sederhana)
            $po->items()->delete();

            $subtotal = 0;

            foreach ($data['items'] as $row) {
                $qty  = (float) $row['ordered_quantity'];
                $cost = (float) $row['unit_cost'];
                $lineTotal = $qty * $cost;

                $po->items()->create([
                    'inventory_item_id' => $row['inventory_item_id'],
                    'ordered_quantity'  => $qty,
                    'received_quantity' => 0,
                    'unit_cost'         => $cost,
                    'subtotal'          => $lineTotal,
                ]);

                $subtotal += $lineTotal;
            }

            $po->update([
                'supplier_id'            => $data['supplier_id'],
                'order_date'             => $data['order_date'],
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'tax_amount'             => $data['tax_amount'] ?? 0,
                'notes'                  => $data['notes'] ?? null,
                'subtotal'               => $subtotal,
                'total_amount'           => $subtotal + (float) ($data['tax_amount'] ?? 0),
            ]);

            return $po->fresh('items');
        });
    }

    /**
     * Ubah status draft → ordered (dikirim ke supplier).
     */
    public function markOrdered(PurchaseOrder $po): PurchaseOrder
    {
        if ($po->status !== 'draft') {
            throw ValidationException::withMessages([
                'status' => 'Hanya PO draft yang bisa ditandai dipesan.',
            ]);
        }

        $po->update(['status' => 'ordered']);

        return $po->fresh();
    }

    /**
     * Batalkan PO (hanya kalau belum ada penerimaan).
     */
    public function cancel(PurchaseOrder $po): PurchaseOrder
    {
        if (in_array($po->status, ['received', 'cancelled'], true)) {
            throw ValidationException::withMessages([
                'status' => 'PO yang sudah selesai/dibatalkan tidak bisa dibatalkan.',
            ]);
        }

        $hasReceipt = $po->goodsReceipts()->exists();
        if ($hasReceipt) {
            throw ValidationException::withMessages([
                'status' => 'PO sudah memiliki penerimaan barang, tidak bisa dibatalkan.',
            ]);
        }

        $po->update(['status' => 'cancelled']);

        return $po->fresh();
    }

    private function generateNumber(string $storeId): string
    {
        $date  = now()->format('Ymd');
        $count = PurchaseOrder::where('store_id', $storeId)
            ->whereDate('created_at', now()->toDateString())
            ->lockForUpdate()
            ->count() + 1;

        return sprintf('PO-%s-%04d', $date, $count);
    }
}
