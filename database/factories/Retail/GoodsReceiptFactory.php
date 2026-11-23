<?php

namespace Database\Factories\Retail;

use App\Models\Core\Store;
use App\Models\Retail\GoodsReceipt;
use App\Models\Retail\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GoodsReceiptFactory extends Factory
{
    protected $model = GoodsReceipt::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'store_id'          => Store::factory(),
            'purchase_order_id' => null,
            'supplier_id'       => Supplier::factory(),
            'receipt_number'    => 'GR-' . now()->format('Ymd') . '-' . str_pad((string) $this->faker->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'received_date'     => now()->toDateString(),
            'notes'             => null,
            'received_by'       => null,
        ];
    }
}
