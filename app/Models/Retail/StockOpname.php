<?php

namespace App\Models\Retail;

use App\Models\Core\Store;
use App\Models\Core\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'opname_number',
        'opname_date',
        'status', // draft, in_progress, completed, cancelled
        'notes',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'opname_date' => 'date',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function items()
    {
        return $this->hasMany(StockOpnameItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
