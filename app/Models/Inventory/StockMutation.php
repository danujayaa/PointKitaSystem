<?php

namespace App\Models\Inventory;

use App\Models\Core\Store;
use App\Models\Core\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'inventory_item_id',
        'type',
        'movement_date',
        'quantity',
        'unit_cost',
        'total_cost',
        'stock_before',
        'stock_after',
        'source_type',
        'source_id',
        'reason_code',
        'notes',
        'created_by',
        'approved_by',
        'reversed_mutation_id',
    ];

    protected $casts = [
        'movement_date' => 'datetime',
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'stock_before' => 'decimal:3',
        'stock_after' => 'decimal:3',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(
            InventoryItem::class,
            'inventory_item_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    public function reversedMutation(): BelongsTo
    {
        return $this->belongsTo(
            StockMutation::class,
            'reversed_mutation_id'
        );
    }

    /**
     * Polymorphic relation (menggunakan kolom source_type dan source_id)
     */
    public function source()
    {
        return $this->morphTo(__FUNCTION__, 'source_type', 'source_id');
    }
}
