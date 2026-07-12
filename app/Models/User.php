<?php

namespace App\Models;

use App\Models\Help\SupportTicket;
use App\Models\Store\Store;
use App\Models\Store\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    /**
     * Primary key menggunakan UUID
     */
    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_url',
        'role',
        'is_active',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function stores()
    {
        return $this->hasMany(Store::class, 'users_id');
    }

    public function members()
    {
        return $this->hasMany(StoreMember::class);
    }

    public function tickets()
    {
        return $this->hasMany(
            SupportTicket::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isCashier(): bool
    {
        return $this->role === 'kasir';
    }
}
