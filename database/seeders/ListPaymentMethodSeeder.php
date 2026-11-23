<?php

namespace Database\Seeders;

use App\Models\Transaction\ListPaymentMethod;
use Illuminate\Database\Seeder;

class ListPaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Tunai',
                'code' => 'cash',
                'is_cash' => true,
                'sort_order' => 1,
            ],

            [
                'name' => 'QRIS',
                'code' => 'qris',
                'is_cash' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($methods as $method) {
            ListPaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}
