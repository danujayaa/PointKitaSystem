<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ListPaymentMethod extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'code',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stores()
    {
        return $this->belongsToMany(
            Store::class,
            'store_payment_methods',
            'list_payment_method_id',
            'store_id'
        );
    }
}
