<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Unit;
use App\Models\Store\StoreMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitController extends Controller
{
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
     * STORE - tambah unit
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $this->getStore()
            ->units()
            ->create([
                'name' => $request->name,
                'is_active' => true,
            ]);

        return back()->with('success', 'Unit berhasil ditambahkan');
    }

    /**
     * UPDATE - edit unit
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $unit = Unit::where(
            'store_id',
            $this->getStore()->id
        )
            ->findOrFail($id);


        $unit->update([
            'name' => $request->name,
        ]);

        return back()->with('success', 'Unit berhasil diperbarui');
    }

    /**
     * DELETE - hapus unit
     */
    public function destroy($id)
    {
        $unit = Unit::where(
            'store_id',
            $this->getStore()->id
        )
            ->findOrFail($id);


        $unit->update([
            'is_active' => false,
        ]);

        return back()->with('success', 'Unit berhasil dihapus');
    }
}
