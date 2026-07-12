<?php

namespace Database\Seeders;

use App\Models\Store\ListPaymentMethod;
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
                'sort_order' => 1,
            ],

            [
                'name' => 'QRIS',
                'code' => 'qris',
                'sort_order' => 2,
            ],

            [
                'name' => 'Transfer Bank',
                'code' => 'bank_transfer',
                'sort_order' => 3,
            ],

            [
                'name' => 'Kartu Debit',
                'code' => 'debit_card',
                'sort_order' => 4,
            ],

            [
                'name' => 'Kartu Kredit',
                'code' => 'credit_card',
                'sort_order' => 5,
            ],

            [
                'name' => 'GoPay',
                'code' => 'gopay',
                'sort_order' => 6,
            ],

            [
                'name' => 'OVO',
                'code' => 'ovo',
                'sort_order' => 7,
            ],

            [
                'name' => 'DANA',
                'code' => 'dana',
                'sort_order' => 8,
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
