<?php

namespace App\Models;

use App\Models\Store\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Customer extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'name',
        'phone',
        'email',
        'tier',
        'points',
        'total_spent',
        'visit_count',
        'last_visit',
        'is_active',
    ];

    protected $casts = [
        'total_spent' => 'decimal:2',
        'last_visit'  => 'datetime',
        'is_active'   => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function loyaltyLogs()
    {
        return $this->hasMany(LoyaltyLog::class);
    }
}
