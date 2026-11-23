<?php

namespace App\Models\Inventory;

use App\Models\Core\Store;
use App\Models\Product\Product;
use App\Models\Product\ProductInventory;
use App\Models\Product\Unit;
use App\Models\Retail\Supplier;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'product_id',
        'category_id',
        'unit_id',
        'supplier_id',
        'name',
        'sku',
        'barcode',
        'stock',
        'min_stock',
        'reorder_point',
        'reorder_quantity',
        'cost_price',
        'cost_method',
        'expiry_tracking',
        'batch_tracking',
        'is_active',
    ];

    protected $casts = [
        'stock' => 'decimal:3',
        'min_stock' => 'decimal:3',
        'reorder_point' => 'decimal:3',
        'reorder_quantity' => 'decimal:3',
        'cost_price' => 'decimal:2',
        'expiry_tracking' => 'boolean',
        'batch_tracking' => 'boolean',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function productInventories()
    {
        return $this->hasMany(ProductInventory::class, 'inventory_item_id');
    }

    public function stockMutations()
    {
        return $this->hasMany(StockMutation::class, 'inventory_item_id');
    }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_inventories',
            'inventory_item_id',
            'product_id'
        )
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
