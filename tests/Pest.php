<?php

use App\Models\Core\BusinessType;
use App\Models\Core\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class)->in('Unit');

function makeStoreWithBusiness(string $slug): Store
{
    $configurations = [
        'restoran' => [
            'uses_table' => true,
            'uses_kitchen' => true,
            'uses_modifier' => true,
            'uses_variant' => false,
            'uses_purchase_order' => false,
        ],

        'cafe' => [
            'uses_table' => true,
            'uses_kitchen' => true,
            'uses_modifier' => true,
            'uses_variant' => true,
            'uses_purchase_order' => false,
        ],

        'retail' => [
            'uses_table' => false,
            'uses_kitchen' => false,
            'uses_modifier' => false,
            'uses_variant' => true,
            'uses_purchase_order' => true,
        ],
    ];

    if (!isset($configurations[$slug])) {
        throw new InvalidArgumentException(
            "Business type tidak dikenal: {$slug}"
        );
    }

    $businessType = BusinessType::updateOrCreate(
        ['slug' => $slug],
        array_merge([
            'name' => ucfirst($slug),
            'is_active' => true,
        ], $configurations[$slug])
    );

    return Store::factory()->create([
        'business_type_id' => $businessType->id,

        // Mengikuti konfigurasi BusinessType.
        'uses_table' => null,
        'uses_kitchen' => null,
        'uses_modifier' => null,
        'uses_variant' => null,
        'uses_purchase_order' => null,
    ]);
}

function restoranStore(): Store
{
    return makeStoreWithBusiness('restoran');
}

function cafeStore(): Store
{
    return makeStoreWithBusiness('cafe');
}

function retailStore(): Store
{
    return makeStoreWithBusiness('retail');
}
