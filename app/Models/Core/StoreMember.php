<?php

namespace App\Models\Core;

use App\Models\Transaction\Order;
use App\Models\Core\Page;
use App\Models\Core\PageStoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreMember extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'user_id',
        'role',
        'employee_code',
        'job_title',
        'pin',
        'is_active',
        'can_login_pos',
        'joined_at',
    ];

    /**
     * Hidden attributes agar PIN tidak terekspos ke response API/JSON
     */
    protected $hidden = [
        'pin',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'pin' => 'hashed', // Mengamankan PIN dengan hashing otomatis (opsional/disarankan)
        'is_active' => 'boolean',
        'can_login_pos' => 'boolean',
        'joined_at' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(
            Order::class,
            'user_id',
            'user_id'
        );
    }

    public function pages()
    {
        return $this->belongsToMany(
            Page::class,
            'page_store_members'
        )
            ->using(PageStoreMember::class)
            ->withTimestamps();
    }

    public function getAccessiblePageIdsAttribute(): array
    {
        return $this->pages()->pluck('pages.id')->toArray();
    }

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'store_member_permissions',   // nama tabel pivot
            'store_member_id',            // FK ke store_members
            'permission_id'               // FK ke permissions
        )->withTimestamps();
    }
}
