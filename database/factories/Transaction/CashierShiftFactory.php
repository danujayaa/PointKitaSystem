<?php

namespace Database\Factories\Transaction;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\CashierShift;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CashierShiftFactory extends Factory
{
    protected $model = CashierShift::class;

    public function definition(): array
    {
        return [
            'id'              => (string) Str::uuid(),
            'store_id'        => Store::factory(),
            'store_member_id' => StoreMember::factory(),
            'starting_cash'   => 0,
            'expected_cash'   => 0,
            'closing_cash'    => 0,
            'difference'      => 0,
            'status'          => 'open',
            'opened_at'       => now(),
            'closed_at'       => null,
            'notes'           => null,
        ];
    }
}
