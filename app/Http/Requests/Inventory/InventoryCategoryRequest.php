<?php

namespace App\Http\Requests\Inventory;

use App\Models\Inventory\InventoryCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InventoryCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Normalisasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'parent_id' => filled($this->parent_id) ? $this->parent_id : null,
            'code' => filled($this->code) ? $this->code : null,
            'type' => filled($this->type) ? $this->type : 'raw_material',
        ]);
    }

    public function rules(): array
    {
        $storeId = $this->currentStoreId();
        $category = $this->route('inventory_category'); // untuk update
        $ignoreId = $category?->id;

        return [
            'name' => ['required', 'string', 'max:100'],

            'type' => [
                'required',
                'string',
                Rule::in(array_keys(InventoryCategory::TYPE_LABELS)),
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
            ],

            'parent_id' => [
                'nullable',
                'uuid',
                Rule::exists('inventory_categories', 'id')
                    ->where('store_id', $storeId)
                    ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId)),
            ],

            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'type.required' => 'Tipe kategori wajib dipilih.',
            'type.in' => 'Tipe kategori tidak valid.',
            'parent_id.uuid' => 'Kategori induk tidak valid.',
            'parent_id.exists' => 'Kategori induk tidak ditemukan pada toko ini.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
            'sort_order.min' => 'Urutan tidak boleh negatif.',
        ];
    }

    protected function currentStoreId(): ?string
    {
        // Sesuaikan dengan cara Anda mengambil current store
        return $this->user()?->member?->store_id;
    }
}