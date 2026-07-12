<?php

namespace Database\Seeders;

use App\Models\Store\BusinessType;
use Illuminate\Database\Seeder;

class BusinessTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $business = [

            [
                'name' => 'Restoran',
                'slug' => 'restoran',
                'description' => 'Meja, dapur, menu, & pesanan',
                'sort_order' => 1,
            ],
            [
                'name' => 'Cafe',
                'slug' => 'cafe',
                'description' => 'Menu minuman, add-on, & antrian',
                'sort_order' => 2,
            ],
            [
                'name' => 'Toko/Retail',
                'slug' => 'retail',
                'description' => 'Produk, stok, barcode, & kasir',
                'sort_order' => 3,
            ],
            [
                'name' => 'Laundry',
                'slug' => 'laundry',
                'description' => 'Berat, status, & notifikasi',
                'sort_order' => 4,
            ],
            [
                'name' => 'Bengkel',
                'slug' => 'bengkel',
                'description' => 'Servis, sparepart, & kendaraan',
                'sort_order' => 5,
            ],
            [
                'name' => 'Lainnya',
                'slug' => 'lainnya',
                'description' => 'Sesuaikan sendiri fitur POS',
                'sort_order' => 6,
            ],

        ];

        foreach ($business as $busines) {
            BusinessType::create($busines);
        }
    }
}
