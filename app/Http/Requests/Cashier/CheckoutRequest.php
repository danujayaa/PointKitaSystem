<?php

namespace App\Http\Requests\Cashier;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'uuid',
            ],

            'items.*.product_variant_id' => [
                'nullable',
                'uuid',
            ],

            'items.*.modifier_option_ids' => [
                'nullable',
                'array',
            ],

            'items.*.modifier_option_ids.*' => [
                'uuid',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.notes' => [
                'nullable',
                'string',
            ],

            'store_payment_method_id' => [
                'required',
                'uuid',
            ],

            'cash_paid' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'customer_id' => [
                'nullable',
                'uuid',
            ],

            // === TAMBAH INI ===
            'order_type' => [
                'nullable',
                'string',
                Rule::in(['dine_in', 'takeaway', 'delivery', 'retail']),
            ],

            'table_id' => [
                'nullable',
                'uuid',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'promotion_code' => ['nullable', 'string', 'max:50'],
            'promotion_id'   => ['nullable', 'uuid', 'exists:promotions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'  => 'Keranjang masih kosong.',
            'items.min'       => 'Keranjang masih kosong.',
            'order_type.in'   => 'Tipe pesanan tidak valid.',
        ];
    }
}
