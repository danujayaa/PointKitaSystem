<?php

namespace App\Services\Product;

use App\Models\Product\Category;
use App\Models\Core\Store;

class CategoryService
{
    public function create(Store $store, array $data)
    {
        return $store->categories()->create([
            'name' => $data['name'],
            'is_active' => true,
        ]);
    }

    public function update(
        Category $category,
        array $data
    )
    {
        $changes = [];

        foreach ($data as $field => $value) {
            if ($category->{$field} != $value) {
                $changes[$field] = $value;
            }
        }

        if (!empty($changes)) {
            $category->update($changes);

            return [
                'updated' => true,
                'message' => 'Kategori berhasil diperbarui.',
            ];
        }

        return [
            'updated' => false,
            'message' => 'Tidak ada perubahan data.',
        ];
    }

    public function delete(Category $category)
    {
        $category->update([
            'is_active' => false,
        ]);
    }
}
