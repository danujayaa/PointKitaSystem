<?php

namespace App\Models\Transaction;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashMovement extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'cashier_shift_id',
        'store_member_id',
        'type',
        'amount',
        'reason_code',
        'notes',
        'approved_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function shift()
    {
        return $this->belongsTo(CashierShift::class, 'cashier_shift_id');
    }

    public function member()
    {
        return $this->belongsTo(StoreMember::class, 'store_member_id');
    }
}
