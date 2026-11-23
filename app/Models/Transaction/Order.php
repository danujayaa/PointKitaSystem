<?php

namespace App\Models\Transaction;

use App\Models\Core\Store;
use App\Models\Core\User;
use App\Models\FnB\DiningTable;
use App\Models\Inventory\StockMutation;
use App\Models\Marketing\Promotion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'user_id',
        'customer_id',
        'cashier_shift_id',
        'table_id',
        'order_number',
        'order_status',
        'payment_status',
        'order_type',
        'channel',
        'business_date',
        'customer_name',
        'cashier_name',
        'store_payment_method_id',
        'subtotal',
        'tax_amount',
        'service_amount',
        'promotion_id',
        'discount_amount',
        'total',
        'cash_paid',
        'change_amount',
        'points_earned',
        'points_used',
        'notes',
        'opened_at',
        'completed_at',
        'cancelled_at',
        'cancel_reason',
        'is_active',
    ];

    protected $casts = [
        'business_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'service_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'cash_paid' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'points_earned' => 'integer',
        'points_used' => 'integer',
        'opened_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function shift()
    {
        return $this->belongsTo(CashierShift::class, 'cashier_shift_id');
    }

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class, 'table_id');
    }

    public function storePaymentMethod()
    {
        return $this->belongsTo(StorePaymentMethod::class, 'store_payment_method_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function refunds()
    {
        return $this->hasMany(OrderRefund::class);
    }

    public function void()
    {
        return $this->hasOne(OrderVoid::class);
    }

    public function paymentTransaction()
    {
        return $this->hasOne(PaymentTransaction::class)
            ->latestOfMany();
    }

    public function stockMutations()
    {
        return $this->morphMany(
            StockMutation::class,
            'source',
            'source_type',
            'source_id'
        );
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}
