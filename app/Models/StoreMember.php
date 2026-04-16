<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class StoreMember extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'store_id', 'user_id', 'role', 'pin', 'shift', 'status',
    ];

    protected $hidden = ['pin'];  // jangan expose PIN

    public function store()   { return $this->belongsTo(Store::class); }
    public function profile() { return $this->belongsTo(Profile::class, 'user_id'); }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['owner', 'admin']);
    }

    // Verifikasi PIN kasir
    public function verifyPin(string $pin): bool
    {
        return Hash::check($pin, $this->pin);
    }
}
