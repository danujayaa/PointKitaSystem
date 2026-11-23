<?php

namespace App\Models\Inventory;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'parent_id',
        'code',
        'name',
        'type',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(
            Store::class,
            'store_id'
        );
    }

    public function parent()
    {
        return $this->belongsTo(
            InventoryCategory::class,
            'parent_id'
        );
    }

    public function children()
    {
        return $this->hasMany(
            InventoryCategory::class,
            'parent_id'
        )->orderBy('sort_order');
    }

    public function items()
    {
        return $this->hasMany(
            InventoryItem::class,
            'category_id'
        );
    }

    public const TYPE_LABELS = [
        'raw_material'   => 'Bahan Baku',
        'packaging'      => 'Kemasan',
        'finished_goods' => 'Barang Jadi',
        'consumable'     => 'Konsumsi',
    ];
}
