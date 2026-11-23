<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->input('type');

        return [
            'inventory_item_id' => ['required', 'uuid', 'exists:inventory_items,id'],
            'type'              => ['required', Rule::in(['in', 'adjustment'])],
            'quantity'          => [
                Rule::requiredIf($type === 'in'),
                'nullable', 'numeric', 'gt:0',
            ],
            'stock_actual'      => [
                Rule::requiredIf($type === 'adjustment'),
                'nullable', 'numeric', 'min:0',
            ],
            'notes'             => [
                'nullable', 'string', 'max:500',
                Rule::requiredIf(fn () => in_array($type, ['in', 'adjustment'], true)),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required'        => 'Catatan wajib diisi untuk mencatat alasan perubahan stok.',
            'quantity.required'     => 'Jumlah masuk wajib diisi.',
            'quantity.gt'           => 'Jumlah masuk harus lebih dari 0.',
            'stock_actual.required' => 'Stok fisik wajib diisi.',
        ];
    }
}