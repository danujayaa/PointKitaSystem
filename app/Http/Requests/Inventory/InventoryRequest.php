<?php

namespace App\Http\Requests\Inventory;

use App\Services\Inventory\InventoryService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InventoryRequest extends FormRequest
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
            'sku' => filled($this->sku) ? $this->sku : null,
            'barcode' => filled($this->barcode) ? $this->barcode : null,
            'supplier_id' => filled($this->supplier_id) ? $this->supplier_id : null,
            'cost_method' => filled($this->cost_method) ? $this->cost_method : 'fifo',
            'expiry_tracking' => $this->boolean('expiry_tracking'),
            'batch_tracking' => $this->boolean('batch_tracking'),
        ]);

        // Normalisasi cost_price: "Rp 15.000" → "15000"
        if ($this->has('cost_price')) {
            $normalized = preg_replace('/[^\d]/', '', (string) $this->cost_price);
            $this->merge(['cost_price' => $normalized ?: '0']);
        }
    }

    public function rules(): array
    {
        $storeId = $this->currentStoreId();
        $item = $this->route('inventory'); // untuk update
        $ignoreId = $item?->id;
        $isUpdate = $item !== null;

        return [
            'name' => ['required', 'string', 'max:255'],

            'category_id' => [
                'required', 'uuid',
                Rule::exists('inventory_categories', 'id')->where('store_id', $storeId),
            ],

            'unit_id' => [
                'required', 'uuid',
                Rule::exists('units', 'id')->where('store_id', $storeId),
            ],

            'sku' => [
                'nullable', 'string', 'max:100',
                Rule::unique('inventory_items', 'sku')
                    ->where('store_id', $storeId)
                    ->ignore($ignoreId),
            ],

            'barcode' => [
                'nullable', 'string', 'max:100',
                Rule::unique('inventory_items', 'barcode')
                    ->where('store_id', $storeId)
                    ->ignore($ignoreId),
            ],

            'supplier_id' => [
                'nullable', 'uuid',
                Rule::exists('suppliers', 'id')
                    ->where('store_id', $storeId)
                    ->where('is_active', true),
            ],

            // stock hanya wajib saat create
            'stock' => [
                $isUpdate ? 'nullable' : 'required',
                'numeric', 'min:0',
            ],

            'min_stock' => ['nullable', 'numeric', 'min:0'],
            'reorder_point' => ['nullable', 'numeric', 'min:0'],
            'reorder_quantity' => ['nullable', 'numeric', 'min:0'],

            'cost_price' => ['nullable', 'numeric', 'min:0'],

            'cost_method' => [
                'required', 'string',
                Rule::in(InventoryService::COST_METHODS),
            ],

            'expiry_tracking' => ['boolean'],
            'batch_tracking' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama item wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan pada toko ini.',
            'unit_id.required' => 'Satuan wajib dipilih.',
            'unit_id.exists' => 'Satuan tidak ditemukan pada toko ini.',
            'sku.unique' => 'SKU sudah digunakan pada toko ini.',
            'barcode.unique' => 'Barcode sudah digunakan pada toko ini.',
            'supplier_id.exists' => 'Supplier tidak ditemukan atau tidak aktif.',
            'stock.required' => 'Stok awal wajib diisi.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'min_stock.min' => 'Minimum stok tidak boleh negatif.',
            'cost_price.numeric' => 'Harga beli harus berupa angka.',
            'cost_method.in' => 'Metode biaya tidak valid.',
        ];
    }

    protected function currentStoreId(): ?string
    {
        return $this->user()?->member?->store_id;
    }
}