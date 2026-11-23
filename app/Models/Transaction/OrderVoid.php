<?php

namespace App\Models\Transaction;

use App\Models\Core\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderVoid extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'order_voids';

    protected $fillable = [
        'order_id', 'voided_by', 'reason', 'refunded_amount',
    ];

    protected $casts = [
        'refunded_amount' => 'float',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function voidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'voided_by');
    }
}
