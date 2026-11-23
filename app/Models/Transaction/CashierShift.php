<?php

namespace App\Models\Transaction;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\Order;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'store_member_id',
        'starting_cash',
        'expected_cash',
        'closing_cash',
        'difference',
        'status',
        'opened_at',
        'closed_at',
        'notes',
    ];

    protected $casts = [
        'starting_cash' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'closing_cash'  => 'decimal:2',
        'difference'    => 'decimal:2',
        'opened_at'     => 'datetime',
        'closed_at'     => 'datetime',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function member()
    {
        return $this->belongsTo(StoreMember::class, 'store_member_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'cashier_shift_id');
    }

    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class, 'cashier_shift_id');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
