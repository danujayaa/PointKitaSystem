<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockOpnameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'opname_date'                       => ['required', 'date'],
            'notes'                             => ['nullable', 'string', 'max:1000'],

            'items'                             => ['required', 'array', 'min:1'],
            'items.*.inventory_item_id'         => ['required', 'uuid', 'exists:inventory_items,id'],
            'items.*.physical_stock'            => ['required', 'numeric', 'min:0'],
            'items.*.notes'                     => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'              => 'Minimal satu item harus dihitung.',
            'items.*.physical_stock.min'  => 'Stok fisik tidak boleh negatif.',
        ];
    }
}
