<?php

return [
    /*
    |--------------------------------------------------------------------------
    | product_kind otomatis per business type slug
    |--------------------------------------------------------------------------
    | Setiap toko dengan business_type tertentu HANYA boleh membuat produk
    | dengan product_kind sesuai mapping ini. Server memaksa nilai ini,
    | bukan dari input form.
    */
    'product_kind_by_slug' => [
        'restoran' => 'menu',
        'cafe'     => 'menu',
        'retail'   => 'retail',
    ],

    'default_product_kind' => 'retail',

    /*
    |--------------------------------------------------------------------------
    | Label
    |--------------------------------------------------------------------------
    */
    'labels' => [
        'retail'  => 'Retail / Barang',
        'menu'    => 'Menu (F&B)',
        'service' => 'Jasa',
    ],
];
