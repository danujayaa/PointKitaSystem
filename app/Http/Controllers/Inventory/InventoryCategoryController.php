<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\InventoryCategory;
use App\Models\Store\StoreMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryCategoryController extends Controller
{
    /**
     * Ambil store user login
     */
    private function getStore()
    {
        return StoreMember::where(
            'user_id',
            Auth::id()
        )
        ->firstOrFail()
        ->store;
    }


    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $this->getStore()
            ->inventoryCategories()
            ->create([
                'name' => $request->name,
                'is_active' => true,
            ]);

        return back()->with(
            'success',
            'Kategori berhasil ditambahkan.'
        );
    }


    /**
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $category = InventoryCategory::where(
            'store_id',
            $this->getStore()->id
        )
        ->findOrFail($id);


        $category->update([
            'name' => $request->name,
        ]);


        return back()->with(
            'success',
            'Kategori berhasil diperbarui.'
        );
    }


    /**
     * Hapus kategori (nonaktifkan)
     */
    public function destroy($id)
    {
        $category = InventoryCategory::where(
            'store_id',
            $this->getStore()->id
        )
        ->findOrFail($id);


        $category->update([
            'is_active' => false,
        ]);


        return back()->with(
            'success',
            'Kategori berhasil dinonaktifkan.'
        );
    }
}
