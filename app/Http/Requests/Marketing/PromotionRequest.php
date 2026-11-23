<?php

namespace App\Http\Requests\Marketing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'min_purchase' => $this->filled('min_purchase')
                ? (float) str_replace(['.', ','], ['', '.'], $this->input('min_purchase'))
                : 0,
            'max_discount' => $this->filled('max_discount')
                ? (float) str_replace(['.', ','], ['', '.'], $this->input('max_discount'))
                : 0,
            'value' => $this->filled('value')
                ? (float) str_replace(['.', ','], ['', '.'], $this->input('value'))
                : 0,
        ]);
    }

    public function rules(): array
    {
        $type = $this->input('type');

        return [
            'name'         => ['required', 'string', 'max:100'],
            'code'         => ['nullable', 'string', 'max:50', 'alpha_dash'],
            'type'         => ['required', Rule::in(['percentage', 'fixed_amount', 'bundle'])],
            'value'        => [
                'required', 'numeric', 'min:0',
                $type === 'percentage' ? 'max:100' : 'max:999999999',
            ],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'start_date'   => ['nullable', 'date'],
            'end_date'     => ['nullable', 'date', 'after_or_equal:start_date'],
            'usage_limit'  => ['nullable', 'integer', 'min:1'],
            'is_active'    => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'value.max' => 'Nilai persentase tidak boleh lebih dari 100.',
            'end_date.after_or_equal' => 'Tanggal berakhir harus setelah tanggal mulai.',
        ];
    }
}