<?php
class OrderService
{
    // Buat pesanan baru dari kasir
    public function createOrder(array $data, Store $store, StoreMember $cashier): Order
    {
        return \DB::transaction(function () use ($data, $store, $cashier) {

            // Hitung total
            $subtotal = collect($data['items'])->sum(fn($i) => $i['price'] * $i['quantity']);
            $tax      = $store->tax_enabled ? round($subtotal * $store->tax_rate / 100, 2) : 0;
            $service  = round($subtotal * $store->service_rate / 100, 2);
            $total    = $subtotal + $tax + $service - ($data['discount'] ?? 0);

            // Poin yang didapat (misal: setiap Rp 10.000 = 1 poin)
            $pointsEarned = (int) floor($total / 10000);

            // Buat order
            $order = Order::create([
                'store_id'       => $store->id,
                'cashier_id'     => $cashier->id,
                'customer_id'    => $data['customer_id'] ?? null,
                'order_number'   => \DB::selectOne(
                    'SELECT generate_order_number(?)', [$store->id]
                )->generate_order_number,
                'status'         => 'selesai',
                'payment_method' => $data['payment_method'],
                'subtotal'       => $subtotal,
                'tax_amount'     => $tax,
                'service_amount' => $service,
                'discount_amount'=> $data['discount'] ?? 0,
                'total'          => $total,
                'cash_paid'      => $data['cash_paid'] ?? $total,
                'change_amount'  => ($data['cash_paid'] ?? $total) - $total,
                'points_earned'  => $pointsEarned,
            ]);

            // Buat order items (snapshot harga)
            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item['product_id'],
                    'product_name'  => $item['name'],
                    'product_price' => $item['price'],
                    'quantity'      => $item['quantity'],
                    'subtotal'      => $item['price'] * $item['quantity'],
                ]);
            }

            // Trigger di Supabase akan otomatis:
            // - Kurangi stok produk (trg_deduct_stock)
            // - Update statistik pelanggan (trg_customer_stats)
            // - Notifikasi stok rendah (trg_low_stock_notif)

            return $order->fresh(['items']);
        });
    }
}
