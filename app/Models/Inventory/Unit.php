<?php

namespace App\Models\Inventory;

use App\Models\Inventory\InventoryItem;
use App\Models\Store\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function store()
    {
        return $this->belongsTo(
            Store::class,
            'store_id'
        );
    }
}
