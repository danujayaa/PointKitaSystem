<?php

namespace Database\Seeders;

use App\Models\Core\PageSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'name' => 'Utama',
                'sort_order' => 1,
            ],
            [
                'name' => 'Transaksi',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pengelolaan',
                'sort_order' => 3,
            ],
            [
                'name' => 'Marketing',
                'sort_order' => 4,
            ],
            [
                'name' => 'Lainnya',
                'sort_order' => 5,
            ],
            [
                'name' => 'Sistem',
                'sort_order' => 6,
            ],
        ];

        foreach ($sections as $section) {

            PageSection::updateOrCreate(
                [
                    'name' => $section['name'],
                ],
                [
                    'id' => (string) Str::uuid(),
                    'sort_order' => $section['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
