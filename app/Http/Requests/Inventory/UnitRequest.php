<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Normalisasi input sebelum validasi.
     * - base_unit_id '' → null
     * - symbol '' → null
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'base_unit_id' => filled($this->base_unit_id) ? $this->base_unit_id : null,
            'symbol' => filled($this->symbol) ? $this->symbol : null,
        ]);
    }

    public function rules(): array
    {
        $storeId = $this->currentStoreId();
        $unit = $this->route('inventory_unit'); // untuk update
        $ignoreId = $unit?->id;

        return [
            'name' => ['required', 'string', 'max:100'],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('units', 'code')
                    ->where('store_id', $storeId)
                    ->ignore($ignoreId),
            ],

            'symbol' => ['nullable', 'string', 'max:10'],

            'decimal_precision' => ['nullable', 'integer', 'min:0', 'max:6'],

            'base_unit_id' => [
                'nullable',
                'uuid',
                Rule::exists('units', 'id')->where('store_id', $storeId),
            ],

            'conversion_factor' => ['nullable', 'numeric', 'min:0.0001'],

            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode satuan wajib diisi.',
            'code.unique' => 'Kode satuan sudah digunakan pada toko ini.',
            'code.max' => 'Kode satuan maksimal 20 karakter.',
            'base_unit_id.exists' => 'Satuan dasar tidak ditemukan pada toko ini.',
            'base_unit_id.uuid' => 'Satuan dasar tidak valid.',
            'conversion_factor.min' => 'Faktor konversi minimal 0.0001.',
            'decimal_precision.max' => 'Presisi desimal maksimal 6.',
        ];
    }

    /**
     * Ambil store_id dari toko aktif.
     */
    protected function currentStoreId(): ?string
    {
        // Sesuaikan dengan cara Anda mengambil current store
        // Misalnya: session, route param, atau helper
        return $this->user()?->member?->store_id;
    }
}