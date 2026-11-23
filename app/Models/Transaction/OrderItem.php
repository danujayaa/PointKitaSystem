<?php

namespace App\Models\Transaction;

use App\Models\Product\Product;
use App\Models\Product\ProductVariant;
use App\Models\Core\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_name',
        'product_sku',
        'product_price',
        'variant_price_adjustment',
        'cost_amount',
        'modifier_total',
        'discount_amount',
        'quantity',
        'subtotal',
        'status',
        'void_reason',
        'voided_by',
        'notes',
        'prepared_at',
        'is_active',
    ];

    protected $casts = [
        'product_price' => 'decimal:2',
        'variant_price_adjustment'  => 'decimal:2',
        'cost_amount' => 'decimal:2',
        'modifier_total' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'quantity' => 'integer',
        'subtotal' => 'decimal:2',
        'prepared_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function voidedBy()
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    public function modifiers()
    {
        return $this->hasMany(OrderItemModifier::class, 'order_item_id');
    }
}
