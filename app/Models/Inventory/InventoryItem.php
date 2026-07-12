<?php

namespace App\Models\Inventory;

use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\StockMutation;
use App\Models\Store\Store;
use App\Models\Inventory\Unit;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'name',
        'category_id',
        'unit_id',
        'stock',
        'min_stock',
        'cost_price',
        'supplier',
        'is_active',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(Store::class,'store_id');
    }

    public function mutations()
    {
        return $this->hasMany(
            StockMutation::class,
            'item_id'
        );
    }

    public function category()
    {
        return $this->belongsTo(
            InventoryCategory::class,
            'category_id'
        );
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Attribute
    |--------------------------------------------------------------------------
    */

    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return [
                'type' => 'danger',
                'label' => 'Habis',
            ];
        }

        if ($this->stock <= $this->min_stock) {
            return [
                'type' => 'warning',
                'label' => 'Menipis',
            ];
        }

        return [
            'type' => 'success',
            'label' => 'Aman',
        ];
    }
}
