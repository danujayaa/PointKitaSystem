<?php

namespace App\Http\Requests\Retail;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id'                    => ['required', 'uuid', 'exists:suppliers,id'],
            'order_date'                     => ['required', 'date'],
            'expected_delivery_date'         => ['nullable', 'date', 'after_or_equal:order_date'],
            'tax_amount'                     => ['nullable', 'numeric', 'min:0'],
            'notes'                          => ['nullable', 'string', 'max:1000'],

            'items'                          => ['required', 'array', 'min:1'],
            'items.*.inventory_item_id'      => ['required', 'uuid', 'exists:inventory_items,id'],
            'items.*.ordered_quantity'       => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost'              => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'                     => 'Minimal satu item harus diisi.',
            'items.*.ordered_quantity.gt'        => 'Kuantitas harus lebih dari 0.',
            'items.*.unit_cost.min'              => 'Harga satuan tidak boleh negatif.',
            'expected_delivery_date.after_or_equal' => 'Tanggal kirim tidak boleh sebelum tanggal pesan.',
        ];
    }
}