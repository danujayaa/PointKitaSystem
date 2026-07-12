<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Store\StoreMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    /**
     * Tambah shift
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i',
        ]);

        $storeMember = StoreMember::where(
            'user_id',
            Auth::id()
        )->firstOrFail();

        Shift::create([
            'store_id'   => $storeMember->store_id,
            'name'       => $validated['name'],
            'start_time' => $validated['start_time'],
            'end_time'   => $validated['end_time'],
            'is_active'  => true,
        ]);

        return back()->with(
            'success',
            'Shift berhasil ditambahkan.'
        );
    }

    /**
     * Update shift
     */
    public function update(
        Request $request,
        Shift $shift
    ) {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i',
        ]);

        $shift->update($validated);

        return back()->with(
            'success',
            'Shift berhasil diperbarui.'
        );
    }

    /**
     * Aktif / Nonaktif shift
     */
    public function toggle(Shift $shift)
    {
        $shift->update([
            'is_active' => ! $shift->is_active,
        ]);

        return back()->with(
            'success',
            $shift->is_active
                ? 'Shift berhasil diaktifkan.'
                : 'Shift berhasil dinonaktifkan.'
        );
    }
}
