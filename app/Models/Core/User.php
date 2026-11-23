<?php

namespace App\Models\Core;

use App\Models\Auth\EmailVerification;
use App\Models\Auth\Term;
use App\Models\Auth\UserTerm;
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
        'email_verified_at',
        'phone',
        'profile_url',
        'password',
        'is_active',
        'is_superadmin',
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
        'is_superadmin' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function member()
    {
        return $this->hasOne(StoreMember::class);
    }

    public function store()
    {
        return $this->hasOneThrough(
            Store::class,
            StoreMember::class,
            'user_id', // FK StoreMember → User
            'id',      // PK Store
            'id',      // PK User
            'store_id' // FK StoreMember → Store
        );
    }

    public function terms()
    {
        return $this->belongsToMany(
            Term::class,
            'user_terms'
        )->withPivot('accepted_at')
            ->withTimestamps();
    }

    public function userTerms()
    {
        return $this->hasMany(UserTerm::class);
    }

    public function emailVerifications()
    {
        return $this->hasMany(EmailVerification::class);
    }
}
