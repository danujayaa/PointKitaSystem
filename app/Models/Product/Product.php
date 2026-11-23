<?php

namespace App\Models\Product;

use App\Models\Core\Store;
use App\Models\FnB\ModifierGroup;
use App\Models\Inventory\InventoryItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'unit_id',
        'product_kind',
        'name',
        'description',
        'price',
        'cost_price',
        'sku',
        'barcode',
        'image_url',
        'track_stock',
        'allow_negative_stock',
        'min_stock',
        'preparation_time',
        'is_sellable',
        'has_variants',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'track_stock' => 'boolean',
        'allow_negative_stock' => 'boolean',
        'min_stock' => 'integer',
        'preparation_time' => 'integer',
        'is_sellable' => 'boolean',
        'has_variants' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /* RELATIONS */

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * BOM — bahan baku untuk produk menu.
     * Pivot: product_inventory (singular).
     */
    public function bomItems()
    {
        return $this->belongsToMany(
            InventoryItem::class,
            'product_inventory',
            'product_id',
            'inventory_item_id'
        )
            ->withPivot(['quantity', 'yield_quantity', 'waste_percentage', 'is_optional', 'sort_order'])
            ->withTimestamps();
    }

    /**
     * Inventory item 1:1 — untuk produk retail.
     */
    public function inventoryItem()
    {
        return $this->hasOne(InventoryItem::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function modifierGroups()
    {
        return $this->belongsToMany(
            ModifierGroup::class,
            'product_modifier_groups',
            'product_id',
            'modifier_group_id'
        );
    }
}
