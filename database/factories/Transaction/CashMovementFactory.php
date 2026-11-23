<?php

namespace Database\Factories\Transaction;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\CashierShift;
use App\Models\Transaction\CashMovement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CashMovementFactory extends Factory
{
    protected $model = CashMovement::class;

    public function definition(): array
    {
        return [
            'id'               => (string) Str::uuid(),
            'store_id'         => Store::factory(),
            'cashier_shift_id' => CashierShift::factory(),
            'store_member_id'  => StoreMember::factory(),
            'type'             => 'in',
            'amount'           => 0,
            'notes'            => null,
        ];
    }
}
