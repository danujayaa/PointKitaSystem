<?php

namespace Database\Factories\Transaction;

use App\Models\Transaction\ListPaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListPaymentMethodFactory extends Factory
{
    protected $model = ListPaymentMethod::class;

    public function definition(): array
    {
        return [
            'id'        => (string) Str::uuid(),
            'name'      => $this->faker->word(),
            'code'      => 'pm_' . Str::lower(Str::random(10)),
            'is_active' => true,
        ];
    }

    public function cash(): static
    {
        return $this->state(fn () => ['name' => 'Tunai', 'code' => 'cash']);
    }

    public function qris(): static
    {
        return $this->state(fn () => ['name' => 'QRIS', 'code' => 'qris']);
    }

    public function transfer(): static
    {
        return $this->state(fn () => ['name' => 'Transfer', 'code' => 'transfer']);
    }
}
