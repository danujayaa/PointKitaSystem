<?php

namespace Database\Factories\Transaction;

use App\Models\Core\Store;
use App\Models\Transaction\ListPaymentMethod;
use App\Models\Transaction\StorePaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StorePaymentMethodFactory extends Factory
{
    protected $model = StorePaymentMethod::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'store_id'          => Store::factory(),
            'list_payment_method_id' => ListPaymentMethod::factory(),
            'is_active'         => true,
            'sort_order'        => 0,
        ];
    }
}
