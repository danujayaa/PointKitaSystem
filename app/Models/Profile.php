<?php
namespace App\Models;

use App\Models\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasUuids;

    protected $fillable = ['id', 'full_name', 'phone', 'avatar_url'];

    public function stores()  { return $this->hasMany(Store::class, 'owner_id'); }
    public function memberships() { return $this->hasMany(StoreMember::class, 'user_id'); }

    // Ambil toko yang bisa diakses user ini (sebagai owner atau member)
    public function accessibleStores()
    {
        $ownedIds = $this->stores()->pluck('id');
        $memberIds = $this->memberships()->pluck('store_id');

        return Store::whereIn('id', $ownedIds->merge($memberIds))
            ->where('is_active', true)
            ->get();
    }
}
