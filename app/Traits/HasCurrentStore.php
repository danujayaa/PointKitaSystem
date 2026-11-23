<?php

namespace App\Traits;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;

trait HasCurrentStore
{
    /**
     * Cache per-request agar tidak query berulang.
     */
    protected ?StoreMember $resolvedCurrentMember = null;
    protected bool $currentMemberResolved = false;

    /**
     * Ambil StoreMember aktif milik user yang login.
     */
    protected function currentStoreMember(): StoreMember
    {
        if ($this->currentMemberResolved) {
            return $this->resolvedCurrentMember;
        }

        $user = Auth::user();

        if (!$user || !$user->is_active) {
            throw new AuthorizationException(
                'Akun tidak aktif atau tidak memiliki akses.'
            );
        }

        if ($user->is_superadmin) {
            throw new AuthorizationException(
                'Superadmin tidak memiliki konteks toko operasional.'
            );
        }

        $storeMember = StoreMember::query()
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->whereHas('store', function ($query) {
                $query->where('is_active', true);
            })
            ->with('store')
            ->orderBy('created_at')   // deterministik: toko pertama
            ->first();

        if (!$storeMember || !$storeMember->store) {
            throw new AuthorizationException(
                'Tidak ditemukan keanggotaan toko yang aktif.'
            );
        }

        $this->resolvedCurrentMember  = $storeMember;
        $this->currentMemberResolved  = true;

        return $storeMember;
    }

    /**
     * Ambil Store aktif. Tetap dipertahankan agar kode lama tidak pecah.
     */
    // protected function currentStore(): Store
    // {
    //     return $this->currentStoreMember()->store;
    // }

    protected function hasPermission(StoreMember $member, string $action): bool
    {
        if (in_array($member->role, ['owner', 'manager'], true)) {
            return true;
        }

        return $member->permissions()
            ->where('action_name', $action)
            ->exists();
    }
}
