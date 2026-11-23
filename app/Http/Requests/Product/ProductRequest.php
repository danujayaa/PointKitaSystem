<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'category_id'  => ['nullable', 'uuid'],
            'unit_id'      => ['nullable', 'uuid'],
            'price'        => ['required', 'string'],
            'cost_price'   => ['nullable', 'numeric', 'min:0'],
            'sku'          => ['nullable', 'string', 'max:100'],
            'barcode'      => ['nullable', 'string', 'max:100'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'image_url'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'track_stock'  => ['nullable', 'boolean'],
            'allow_negative_stock' => ['nullable', 'boolean'],
            'min_stock'    => ['nullable', 'numeric', 'min:0'],
            'preparation_time' => ['nullable', 'integer', 'min:0'],
            'is_sellable'  => ['nullable', 'boolean'],
            'has_variants' => ['nullable', 'boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],

            'inventory_items'                      => ['array'],
            'inventory_items.*.inventory_item_id'  => ['uuid', 'exists:inventory_items,id'],
            'inventory_items.*.quantity'           => ['numeric', 'min:0.001'],
            'inventory_items.*.yield_quantity'     => ['nullable', 'numeric', 'min:0.001'],
            'inventory_items.*.waste_percentage'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'inventory_items.*.is_optional'        => ['nullable', 'boolean'],
            'inventory_items.*.sort_order'         => ['nullable', 'integer'],

            // === VARIAN ===
            'variants'                       => ['nullable', 'array'],
            'variants.*.id'                  => ['nullable', 'uuid'],
            'variants.*.name'                => ['nullable', 'string', 'max:100'],
            'variants.*.sku'                 => ['nullable', 'string', 'max:100'],
            'variants.*.price_adjustment'    => ['nullable', 'numeric', 'min:0'],
            'variants.*.is_active'           => ['nullable', 'boolean'],

            // === MODIFIER GROUPS ===
            'modifier_group_ids'             => ['nullable', 'array'],
            'modifier_group_ids.*'           => ['uuid', 'exists:modifier_groups,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
        ];
    }
}
