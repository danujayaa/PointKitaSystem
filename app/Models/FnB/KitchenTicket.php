<?php

namespace App\Models\FnB;

use App\Models\Core\Store;
use App\Models\Transaction\Order;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitchenTicket extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'order_id',
        'kitchen_station_id',
        'ticket_number',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function station()
    {
        return $this->belongsTo(KitchenStation::class, 'kitchen_station_id');
    }

    public function items()
    {
        return $this->hasMany(KitchenTicketItem::class);
    }
}
