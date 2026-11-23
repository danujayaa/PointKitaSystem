<?php

namespace App\Models\FnB;

use App\Models\Transaction\OrderItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitchenTicketItem extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'kitchen_ticket_id',
        'order_item_id',
        'quantity',
        'notes',
    ];

    public function ticket()
    {
        return $this->belongsTo(KitchenTicket::class, 'kitchen_ticket_id');
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
