<?php

namespace App\Http\Requests\Retail;

use Illuminate\Foundation\Http\FormRequest;

class StoreGoodsReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purchase_order_id'                 => ['nullable', 'uuid', 'exists:purchase_orders,id'],
            'supplier_id'                       => ['required', 'uuid', 'exists:suppliers,id'],
            'receipt_number'                    => ['required', 'string', 'max:100', 'unique:goods_receipts,receipt_number'],
            'received_date'                     => ['required', 'date'],
            'notes'                             => ['nullable', 'string', 'max:1000'],

            'items'                             => ['required', 'array', 'min:1'],
            'items.*.inventory_item_id'         => ['required', 'uuid', 'exists:inventory_items,id'],
            'items.*.quantity'                  => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost'                 => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'                     => 'Minimal satu item harus diisi.',
            'items.*.quantity.gt'                => 'Kuantitas harus lebih dari 0.',
            'items.*.unit_cost.min'              => 'Harga satuan tidak boleh negatif.',
        ];
    }
}
