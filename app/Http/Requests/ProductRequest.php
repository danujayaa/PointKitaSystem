<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'uuid'],
            'description' => ['nullable', 'string', 'max:500'],
            'price'       => ['required', 'numeric', 'min:0'],
            'cost_price'  => ['nullable', 'numeric', 'min:0'],
            'emoji'       => ['nullable', 'string', 'max:10'],
            'unit'        => ['nullable', 'string', 'max:20'],
            'stock'       => ['required', 'integer', 'min:0'],
            'min_stock'   => ['required', 'integer', 'min:0'],
            'track_stock' => ['boolean'],
            'is_active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Nama produk wajib diisi.',
            'price.required'  => 'Harga jual wajib diisi.',
            'price.min'       => 'Harga tidak boleh negatif.',
            'stock.required'  => 'Stok wajib diisi.',
            'stock.min'       => 'Stok tidak boleh negatif.',
            'min_stock.required' => 'Minimum stok wajib diisi.',
        ];
    }
}
