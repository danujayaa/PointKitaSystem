<?php

namespace App\Models\Store;

use App\Models\Store\ListPaymentMethod;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StorePaymentMethod extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'list_payment_method_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(
            ListPaymentMethod::class,
            'list_payment_method_id'
        );
    }
}
