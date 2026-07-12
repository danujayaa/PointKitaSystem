<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Store\StoreMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreMemberController extends Controller
{
    /**
     * Daftar karyawan
     */
    public function index()
    {
        $storeMember = StoreMember::where('user_id', Auth::id())
            ->firstOrFail();

        $shifts = Shift::where(
            'store_id',
            $storeMember->store_id
        )
            ->orderBy('start_time')
            ->get();

        $storeId = $storeMember->store_id;

        $members = StoreMember::with('user')
            ->where('store_id', $storeMember->store_id)
            ->paginate(10);

        $activeEmployees = StoreMember::where('store_id', $storeId)
            ->where('is_active', true)
            ->count();

        return view(
            'employee.index',
            [
                'members'            => $members,
                'activeEmployees'    => $activeEmployees,
                'shifts'             => $shifts,
            ]
        );
    }

    /**
     * Tambah karyawan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'pin' => 'nullable|digits:6',
            'shift' => 'required|in:pagi,siang,malam,fleksibel',
        ]);

        $owner = StoreMember::where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($validated, $owner) {

            $user = User::findOrFail($validated['user_id']);

            // Aktifkan akun
            $user->update([
                'is_active' => true,
            ]);

            StoreMember::updateOrCreate(
                [
                    'store_id' => $owner->store_id,
                    'user_id'  => $user->id,
                ],
                [
                    'pin'       => $validated['pin'],
                    'shift'     => $validated['shift'],
                    'is_active' => true,
                ]
            );
        });

        return back()->with(
            'success',
            'Karyawan berhasil ditambahkan.'
        );
    }

    /**
     * Update data karyawan
     */
    public function update(Request $request, StoreMember $member)
    {
        $validated = $request->validate([
            'pin' => 'nullable|digits:6',
            'shift' => 'required|in:pagi,siang,malam,fleksibel',
        ]);

        $member->update($validated);

        return back()->with(
            'success',
            'Data karyawan berhasil diperbarui.'
        );
    }

    /**
     * Nonaktifkan karyawan
     */
    public function destroy(StoreMember $member)
    {
        DB::transaction(function () use ($member) {

            $member->user()->update([
                'is_active' => false,
            ]);

            $member->update([
                'is_active' => false,
            ]);
        });

        return back()->with(
            'success',
            'Karyawan berhasil dinonaktifkan.'
        );
    }

    /**
     * Aktifkan kembali karyawan
     */
    public function activate(StoreMember $member)
    {
        DB::transaction(function () use ($member) {

            $member->user()->update([
                'is_active' => true,
            ]);

            $member->update([
                'is_active' => true,
            ]);
        });

        return back()->with(
            'success',
            'Karyawan berhasil diaktifkan kembali.'
        );
    }
}
