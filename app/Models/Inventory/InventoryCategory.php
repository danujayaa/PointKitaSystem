<?php

namespace App\Models\Inventory;

use App\Models\Store\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'name',
        'sort_order',
        'is_active',
    ];


    public function items()
    {
        return $this->hasMany(
            InventoryItem::class,
            'category_id'
        );
    }

    public function store()
    {
        return $this->belongsTo(
            Store::class,
            'store_id'
        );
    }
}
