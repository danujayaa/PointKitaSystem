<?php

namespace App\Models;

use App\Models\Store\Store;
use App\Models\Store\StoreMember;
use Customer;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'cashier_id',
        'customer_id',
        'order_number',
        'status',
        'payment_method',
        'subtotal',
        'tax_amount',
        'service_amount',
        'discount_amount',
        'total',
        'cash_paid',
        'change_amount',
        'points_earned',
        'points_used',
        'notes',
    ];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'service_amount'  => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total'           => 'decimal:2',
        'cash_paid'       => 'decimal:2',
        'change_amount'   => 'decimal:2',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function cashier()
    {
        return $this->belongsTo(StoreMember::class, 'cashier_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }
    public function scopeHariIni($query)
    {
        return $query->whereDate('created_at', today());
    }
}
