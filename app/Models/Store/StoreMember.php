<?php

namespace App\Models\Store;

use App\Models\Attendances;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class StoreMember extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'store_id',
        'user_id',
        'pin',
        'shift_id',
        'is_active',
    ];

    protected $hidden = ['pin'];  // jangan expose PIN

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['owner', 'superadmin']);
    }

    // Verifikasi PIN kasir
    public function verifyPin(string $pin): bool
    {
        return Hash::check($pin, $this->pin);
    }

    public function attendances()
    {
        return $this->hasMany(Attendances::class);
    }
}
