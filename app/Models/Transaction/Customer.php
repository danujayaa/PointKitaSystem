<?php

namespace App\Models\Transaction;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'name',
        'phone',
        'points',
        'last_visit',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'points' => 'integer',
        'is_active' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function pointLedgers()
    {
        return $this->hasMany(CustomerPointLedger::class);
    }

    public function latestPointLedger()
    {
        return $this->hasOne(CustomerPointLedger::class)->latestOfMany();
    }
}
