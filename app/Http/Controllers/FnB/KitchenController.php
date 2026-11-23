<?php

namespace App\Http\Controllers\FnB;

use App\Http\Controllers\Controller;
use App\Models\Core\Store;
use App\Models\FnB\KitchenTicket;

class KitchenController extends Controller
{
    public function show(string $token)
    {
        $store = Store::where('kds_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        abort_unless($store->effectiveUsesKitchen(), 404);

        return view('kds.index', [
            'store' => $store,
            'token' => $token,
        ]);
    }

    public function data(string $token)
    {
        $store = Store::where('kds_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        abort_unless($store->effectiveUsesKitchen(), 404);

        $tickets = KitchenTicket::with([
            'order:id,order_number,order_status,order_type,created_at,table_id',
            'items.orderItem',
        ])
            ->where('store_id', $store->id)
            ->whereHas('order', fn ($q) => $q->whereIn('order_status', ['preparing']))
            ->latest()
            ->get()
            ->map(fn ($ticket) => [
                'id'            => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'order_number'  => $ticket->order->order_number,
                'order_type'    => $ticket->order->order_type,
                'created_at'    => $ticket->order->created_at->format('H:i'),
                'items'         => $ticket->items->map(fn ($i) => [
                    'product_name' => $i->orderItem->product_name,
                    'quantity'     => $i->quantity,
                    'notes'        => $i->notes,
                ])->values(),
            ]);

        return response()->json([
            'tickets' => $tickets,
            'count'   => $tickets->count(),
        ]);
    }
}
