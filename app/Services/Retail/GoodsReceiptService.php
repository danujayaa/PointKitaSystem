<?php

namespace App\Services\Retail;

use App\Models\Inventory\InventoryItem;
use App\Models\Retail\GoodsReceipt;
use App\Models\Retail\PurchaseOrder;
use App\Services\Inventory\InventoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodsReceiptService
{
    public function __construct(
        private InventoryService $inventoryService,
    ) {}

    /**
     * Simpan Goods Receipt + update stok inventory.
     */
    public function store(array $data, string $storeId, ?string $userId): GoodsReceipt
    {
        return DB::transaction(function () use ($data, $storeId, $userId) {
            // Validasi: PO (kalau ada) harus milik store yang sama
            $purchaseOrder = null;
            if (! empty($data['purchase_order_id'])) {
                $purchaseOrder = PurchaseOrder::where('store_id', $storeId)
                    ->findOrFail($data['purchase_order_id']);

                if ((string) $purchaseOrder->supplier_id !== (string) $data['supplier_id']) {
                    throw ValidationException::withMessages([
                        'supplier_id' => 'Supplier tidak sesuai dengan Purchase Order.',
                    ]);
                }
            }

            $receipt = GoodsReceipt::create([
                'store_id'          => $storeId,
                'purchase_order_id' => $data['purchase_order_id'] ?? null,
                'supplier_id'       => $data['supplier_id'],
                'receipt_number'    => $data['receipt_number'],
                'received_date'     => $data['received_date'],
                'notes'             => $data['notes'] ?? null,
                'received_by'       => $userId,
            ]);

            foreach ($data['items'] as $row) {
                $inventoryItem = InventoryItem::where('store_id', $storeId)
                    ->findOrFail($row['inventory_item_id']);

                $receipt->items()->create([
                    'inventory_item_id' => $inventoryItem->id,
                    'quantity'          => $row['quantity'],
                    'unit_cost'         => $row['unit_cost'],
                ]);

                $this->inventoryService->changeStock(
                    item: $inventoryItem,
                    type: 'in',
                    quantity: (float) $row['quantity'],
                    notes: "Penerimaan dari {$receipt->receipt_number}"
                        . ($purchaseOrder ? " ({$purchaseOrder->po_number})" : ''),
                    reasonCode: 'goods_receipt',
                    movementDate: $receipt->received_date,
                );

                // Opsional: update cost_price inventory item (last cost)
                $inventoryItem->update(['cost_price' => $row['unit_cost']]);
            }

            // Update status PO kalau ada
            if ($purchaseOrder) {
                $this->syncPurchaseOrderStatus($purchaseOrder);
            }

            return $receipt;
        });
    }

    /**
     * Hitung total diterima vs dipesan → set status PO.
     */
    private function syncPurchaseOrderStatus(PurchaseOrder $po): void
    {
        $po->load('items');

        $allReceived = true;
        $anyReceived = false;

        foreach ($po->items as $poItem) {
            $received = (float) DB::table('goods_receipt_items as gri')
                ->join('goods_receipts as gr', 'gr.id', '=', 'gri.goods_receipt_id')
                ->where('gr.purchase_order_id', $po->id)
                ->where('gri.inventory_item_id', $poItem->inventory_item_id)
                ->sum('gri.quantity');

            $ordered = (float) $poItem->ordered_quantity;

            if ($received > 0) {
                $anyReceived = true;
            }
            if ($received < $ordered) {
                $allReceived = false;
            }

            $poItem->update(['received_quantity' => min($received, $ordered)]);
        }

        $status = $po->status;
        if ($allReceived) {
            $status = 'received';
        } elseif ($anyReceived) {
            $status = 'partial';
        }

        $po->update(['status' => $status]);
    }
}
