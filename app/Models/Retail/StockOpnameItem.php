<?php

namespace App\Models\Retail;

use App\Models\Inventory\InventoryItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpnameItem extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'stock_opname_id',
        'inventory_item_id',
        'system_stock',
        'physical_stock',
        'difference',
        'notes',
    ];

    protected $casts = [
        'system_stock' => 'decimal:3',
        'physical_stock' => 'decimal:3',
        'difference' => 'decimal:3',
    ];

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
