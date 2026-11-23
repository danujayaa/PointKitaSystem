<?php

namespace App\Models\Product;

use App\Models\Inventory\InventoryItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductInventory extends Pivot
{
    use HasUuids, HasFactory;

    protected $table = 'product_inventories';

    protected $fillable = [
        'product_id',
        'inventory_item_id',
        'quantity', // Jumlah pemakaian bahan baku per 1 porsi produk
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
