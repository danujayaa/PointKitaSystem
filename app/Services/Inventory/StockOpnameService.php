<?php

namespace App\Services\Inventory;

use App\Models\Inventory\InventoryItem;
use App\Models\Retail\StockOpname;
use App\Services\Inventory\InventoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOpnameService
{
    public function __construct(
        private InventoryService $inventoryService,
    ) {}

    /**
     * Buat opname draft (belum mengubah stok).
     */
    public function store(array $data, string $storeId, ?string $userId): StockOpname
    {
        return DB::transaction(function () use ($data, $storeId, $userId) {
            $opname = StockOpname::create([
                'store_id'      => $storeId,
                'opname_number' => $this->generateNumber($storeId),
                'opname_date'   => $data['opname_date'],
                'status'        => 'draft',
                'notes'         => $data['notes'] ?? null,
                'created_by'    => $userId,
            ]);

            foreach ($data['items'] as $row) {
                $item = InventoryItem::where('store_id', $storeId)
                    ->findOrFail($row['inventory_item_id']);

                $system   = (float) $item->stock;
                $physical = (float) $row['physical_stock'];

                $opname->items()->create([
                    'inventory_item_id' => $item->id,
                    'system_stock'      => $system,
                    'physical_stock'    => $physical,
                    'difference'        => $physical - $system,
                    'notes'             => $row['notes'] ?? null,
                ]);
            }

            return $opname;
        });
    }

    /**
     * Approve opname → update stok via InventoryService.
     * Hanya boleh dilakukan oleh owner/manager.
     */
    public function approve(StockOpname $opname, string $approverId): StockOpname
    {
        if ($opname->status === 'completed') {
            throw ValidationException::withMessages([
                'status' => 'Opname sudah diselesaikan.',
            ]);
        }

        if ($opname->status === 'cancelled') {
            throw ValidationException::withMessages([
                'status' => 'Opname sudah dibatalkan.',
            ]);
        }

        return DB::transaction(function () use ($opname, $approverId) {
            $opname->load('items.inventoryItem');

            foreach ($opname->items as $item) {
                if (abs((float) $item->difference) < 0.0001) {
                    continue;
                }

                $this->inventoryService->changeStock(
                    item: $item->inventoryItem,
                    type: 'adjustment',
                    stockActual: (float) $item->physical_stock,
                    notes: "Penyesuaian dari Stock Opname {$opname->opname_number}"
                        . ($item->notes ? " — {$item->notes}" : ''),
                    reasonCode: 'stock_opname',
                    movementDate: $opname->opname_date,
                );
            }

            $opname->update([
                'status'      => 'completed',
                'approved_by' => $approverId,
            ]);

            return $opname->fresh();
        });
    }

    /**
     * Cancel opname (tidak mengubah stok).
     */
    public function cancel(StockOpname $opname): StockOpname
    {
        if ($opname->status === 'completed') {
            throw ValidationException::withMessages([
                'status' => 'Opname yang sudah selesai tidak bisa dibatalkan.',
            ]);
        }

        $opname->update(['status' => 'cancelled']);

        return $opname->fresh();
    }

    private function generateNumber(string $storeId): string
    {
        $date  = now()->format('Ymd');
        $count = StockOpname::where('store_id', $storeId)
            ->whereDate('created_at', now()->toDateString())
            ->lockForUpdate()
            ->count() + 1;

        return sprintf('OPN-%s-%04d', $date, $count);
    }
}
