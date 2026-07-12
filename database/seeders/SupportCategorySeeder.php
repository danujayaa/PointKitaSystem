<?php

namespace Database\Seeders;

use App\Models\Help\SupportCategory;
use Illuminate\Database\Seeder;

class SupportCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bug Sistem',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Masalah Transaksi',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Produk & Stok',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Laporan & Data',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Pembayaran',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Akun & Keamanan',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Perangkat & Printer',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Permintaan Fitur',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Lainnya',
                'is_active' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($categories as $category) {
            SupportCategory::create($category);
        }
    }
}
