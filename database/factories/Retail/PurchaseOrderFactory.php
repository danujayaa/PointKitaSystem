<?php

namespace Database\Factories\Retail;

use App\Models\Core\Store;
use App\Models\Retail\PurchaseOrder;
use App\Models\Retail\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PurchaseOrderFactory extends Factory
{
    protected $model = PurchaseOrder::class;

    public function definition(): array
    {
        return [
            'id'          => (string) Str::uuid(),
            'store_id'    => Store::factory(),
            'supplier_id' => Supplier::factory(),
            'po_number'   => 'PO-' . now()->format('Ymd') . '-' . str_pad((string) $this->faker->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'status'      => 'draft',
            'order_date'  => now()->toDateString(),
            'expected_delivery_date' => null,
            'subtotal'    => 0,
            'tax_amount'  => 0,
            'total_amount' => 0,
            'notes'       => null,
            'created_by'  => null,
        ];
    }
}
