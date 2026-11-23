<?php

namespace Database\Seeders;

use App\Models\Core\BusinessType;
use Illuminate\Database\Seeder;

class BusinessTypeSeeder extends Seeder
{
    public function run(): void
    {
        $business = [
            [
                'name'                => 'Restoran',
                'slug'                => 'restoran',
                'description'         => 'Meja, dapur, menu, & pesanan',

                // Capability
                'uses_table'          => true,
                'uses_kitchen'        => true,
                'uses_modifier'       => true,
                'uses_variant'        => true,
                'uses_purchase_order' => true,

                'sort_order'          => 1,
            ],
            [
                'name'                => 'Cafe',
                'slug'                => 'cafe',
                'description'         => 'Menu minuman, add-on, & antrian',

                // Capability
                'uses_table'          => true,
                'uses_kitchen'        => true,
                'uses_modifier'       => true,
                'uses_variant'        => true,    // ukuran cup S/M/L
                'uses_purchase_order' => true,

                'sort_order'          => 2,
            ],
            [
                'name'                => 'Retail',
                'slug'                => 'retail',
                'description'         => 'Produk, stok, barcode, & kasir',

                // Capability
                'uses_table'          => false,
                'uses_kitchen'        => false,
                'uses_modifier'       => false,
                'uses_variant'        => true,    // ukuran/warna produk
                'uses_purchase_order' => true,

                'sort_order'          => 3,
            ],
        ];

        foreach ($business as $busines) {
            BusinessType::updateOrCreate(
                ['slug' => $busines['slug']],   // kunci unik
                $busines
            );
        }
    }
}
