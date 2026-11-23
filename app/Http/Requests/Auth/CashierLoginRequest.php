<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class CashierLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'store_code' => strtoupper(
                trim((string) $this->store_code)
            ),
        ]);
    }

    public function rules(): array
    {
        return [
            'store_code' => [
                'required',
                'string',
                'max:20',
            ],
            'pin' => [
                'required',
                'digits:6',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'store_code.required' => 'Kode toko wajib diisi.',
            'pin.required' => 'PIN wajib diisi.',
            'pin.digits' => 'PIN harus terdiri dari 6 angka.',
        ];
    }
}
