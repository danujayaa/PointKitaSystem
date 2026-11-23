<?php

namespace App\Services\Transaction;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\FnB\DiningTable;
use App\Models\Transaction\StorePaymentMethod;
use App\Models\Inventory\InventoryItem;
use App\Models\FnB\KitchenStation;
use App\Models\FnB\KitchenTicket;
use App\Models\FnB\KitchenTicketItem;
use App\Models\Marketing\Promotion;
use App\Models\Product\Product;
use App\Models\Transaction\Customer;
use App\Models\Transaction\Order;
use App\Models\Transaction\OrderItem;
use App\Services\Product\ProductStockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        protected ProductStockService $productStockService
    ) {}

    public function checkout(Store $store, $user, StoreMember $storeMember, array $data): Order
    {
        return DB::transaction(function () use ($store, $user, $storeMember, $data) {

            $items = $data['items'] ?? [];

            if (empty($items)) {
                throw ValidationException::withMessages(['items' => 'Keranjang masih kosong.']);
            }

            $storePaymentMethodId = $data['store_payment_method_id'] ?? null;
            if (!$storePaymentMethodId) {
                throw ValidationException::withMessages([
                    'store_payment_method_id' => 'Metode pembayaran belum dipilih.',
                ]);
            }

            $storePaymentMethod = StorePaymentMethod::with('paymentMethod')
                ->where('id', $storePaymentMethodId)
                ->where('store_id', $store->id)
                ->where('is_active', true)
                ->first();

            if (!$storePaymentMethod) {
                throw ValidationException::withMessages([
                    'store_payment_method_id' => 'Metode pembayaran tidak valid.',
                ]);
            }

            $paymentMethod = $storePaymentMethod->paymentMethod;
            if (!$paymentMethod || !$paymentMethod->is_active) {
                throw ValidationException::withMessages([
                    'store_payment_method_id' => 'Metode pembayaran tidak aktif.',
                ]);
            }

            $paymentCode = strtolower($paymentMethod->code);

            /* -----------------------------------------------------------------
             * Validasi tipe order
             * ----------------------------------------------------------------- */
            $orderType = $data['order_type'] ?? 'retail';

            if ($store->effectiveUsesTable()) {
                if (!in_array($orderType, ['dine_in', 'takeaway', 'delivery'], true)) {
                    throw ValidationException::withMessages([
                        'order_type' => 'Tipe pesanan tidak valid.',
                    ]);
                }

                if ($orderType === 'dine_in' && empty($data['table_id'])) {
                    throw ValidationException::withMessages([
                        'table_id' => 'Meja wajib dipilih untuk pesanan dine-in.',
                    ]);
                }
            } else {
                $orderType = 'retail';
            }

            /* -----------------------------------------------------------------
             * Ambil produk
             * ----------------------------------------------------------------- */
            $productIds = collect($items)->pluck('product_id')->filter()->unique()->values();

            $products = Product::with([
                'inventoryItem',
                'bomItems.unit',
                'variants' => fn($q) => $q->where('is_active', true),
                'modifierGroups' => fn($q) => $q->where('is_active', true),
                'modifierGroups.options' => fn($q) => $q->where('is_active', true),
            ])
                ->where('store_id', $store->id)
                ->where('is_active', true)
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Ada produk yang tidak ditemukan atau sudah tidak aktif.',
                ]);
            }

            /* -----------------------------------------------------------------
             * Hitung subtotal
             * ----------------------------------------------------------------- */
            $subtotal = 0;
            $preparedItems = [];

            foreach ($items as $item) {
                $productId       = $item['product_id'] ?? null;
                $variantId       = $item['product_variant_id'] ?? null;
                $modifierIds     = $item['modifier_option_ids'] ?? [];
                $quantity        = (int) ($item['quantity'] ?? 0);

                if (!$productId || $quantity <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Data item pada keranjang tidak valid.',
                    ]);
                }

                $product = $products->get($productId);

                $variant = null;
                $variantAdjustment = 0;

                if ($product->variants->isNotEmpty()) {
                    if (!$variantId) {
                        throw ValidationException::withMessages([
                            'items' => "Varian wajib dipilih untuk produk {$product->name}.",
                        ]);
                    }

                    $variant = $product->variants->firstWhere('id', $variantId);

                    if (!$variant) {
                        throw ValidationException::withMessages([
                            'items' => "Varian tidak valid untuk produk {$product->name}.",
                        ]);
                    }

                    $variantAdjustment = (float) $variant->price_adjustment;
                } elseif ($variantId) {
                    // Produk tidak punya varian, tapi dikirim variant_id
                    throw ValidationException::withMessages([
                        'items' => "Produk {$product->name} tidak memiliki varian.",
                    ]);
                }

                // === VALIDASI MODIFIER ===
                $modifierTotal = 0;
                $modifierSnapshot = [];

                if (!empty($modifierIds)) {
                    $options = collect();
                    foreach ($product->modifierGroups as $group) {
                        foreach ($group->options as $opt) {
                            if (in_array($opt->id, $modifierIds, true)) {
                                $options->push(['group' => $group, 'option' => $opt]);
                            }
                        }
                    }

                    // Cek semua ID ditemukan
                    if ($options->count() !== count($modifierIds)) {
                        throw ValidationException::withMessages([
                            'items' => "Modifier tidak valid untuk produk {$product->name}.",
                        ]);
                    }

                    // Cek per grup: min/max selection
                    foreach ($product->modifierGroups as $group) {
                        $selectedInGroup = $options
                            ->filter(fn($o) => $o['group']->id === $group->id)
                            ->count();

                        if ($group->is_required && $selectedInGroup < max(1, $group->min_selection)) {
                            throw ValidationException::withMessages([
                                'items' => "Grup '{$group->name}' wajib dipilih untuk produk {$product->name}.",
                            ]);
                        }

                        if ($selectedInGroup > $group->max_selection) {
                            throw ValidationException::withMessages([
                                'items' => "Terlalu banyak pilihan '{$group->name}' untuk produk {$product->name}.",
                            ]);
                        }
                    }

                    // Hitung total modifier + snapshot
                    foreach ($options as $entry) {
                        $group  = $entry['group'];
                        $opt    = $entry['option'];

                        $modifierTotal += (float) $opt->price;

                        $modifierSnapshot[] = [
                            'modifier_option_id'  => $opt->id,
                            'modifier_group_name' => $group->name,
                            'modifier_option_name' => $opt->name,
                            'unit_price'          => (float) $opt->price,
                            'quantity'            => 1,
                            'subtotal'            => (float) $opt->price,
                        ];
                    }
                } else {
                    // Cek grup wajib
                    foreach ($product->modifierGroups as $group) {
                        if ($group->is_required && $group->min_selection > 0) {
                            throw ValidationException::withMessages([
                                'items' => "Grup '{$group->name}' wajib dipilih untuk produk {$product->name}.",
                            ]);
                        }
                    }
                }

                $basePrice    = (float) $product->price;
                $itemPrice    = $basePrice + $variantAdjustment;
                $itemSubtotal = ($itemPrice + $modifierTotal) * $quantity;

                $subtotal += $itemSubtotal;

                $preparedItems[] = [
                    'product'           => $product,
                    'variant'           => $variant,
                    'variant_adjust'    => $variantAdjustment,
                    'modifier_total'    => $modifierTotal,
                    'modifier_snapshot' => $modifierSnapshot,
                    'quantity'          => $quantity,
                    'base_price'        => $basePrice,
                    'price'             => $itemPrice,
                    'subtotal'          => $itemSubtotal,
                    'notes'             => $item['notes'] ?? null,
                ];
            }

            /* -----------------------------------------------------------------
             * Pajak & service
             * ----------------------------------------------------------------- */
            $taxAmount = 0;
            if ($store->tax_enabled && (float) $store->tax_rate > 0) {
                $taxAmount = round($subtotal * ((float) $store->tax_rate / 100));
            }

            $serviceAmount = 0;
            if ($store->service_enabled && (float) $store->service_rate > 0) {
                $serviceAmount = round($subtotal * ((float) $store->service_rate / 100));
            }

            $discountAmount = 0;
            $promotion      = null;

            if (!empty($data['promotion_code'])) {
                $promotion = $this->resolvePromotionByCode($store, $data['promotion_code']);
            } elseif (!empty($data['promotion_id'])) {
                $promotion = $this->resolvePromotionById($store, $data['promotion_id']);
            }

            if ($promotion) {
                if (! $promotion->isCurrentlyActive()) {
                    throw ValidationException::withMessages([
                        'promotion_code' => 'Promo tidak aktif atau sudah kedaluwarsa.',
                    ]);
                }

                if ($subtotal < (float) $promotion->min_purchase) {
                    throw ValidationException::withMessages([
                        'promotion_code' => "Minimal belanja Rp "
                            . number_format($promotion->min_purchase, 0, ',', '.')
                            . " untuk promo ini.",
                    ]);
                }

                $discountAmount = $promotion->calculateDiscount($subtotal);

                if ($discountAmount <= 0) {
                    throw ValidationException::withMessages([
                        'promotion_code' => 'Promo tidak menghasilkan diskon untuk transaksi ini.',
                    ]);
                }
            }

            $total = $subtotal + $taxAmount + $serviceAmount - $discountAmount;

            /* -----------------------------------------------------------------
             * Customer
             * ----------------------------------------------------------------- */
            $customer = null;
            if (!empty($data['customer_id'])) {
                $customer = Customer::where('id', $data['customer_id'])
                    ->where('store_id', $store->id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (!$customer) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'Member tidak ditemukan atau sudah tidak aktif.',
                    ]);
                }
            }

            /* -----------------------------------------------------------------
             * Pembayaran
             * ----------------------------------------------------------------- */
            $cashPaid = 0;
            $changeAmount = 0;
            $isCash = in_array($paymentCode, ['cash', 'tunai']);

            if ($isCash) {
                $cashPaid = (float) ($data['cash_paid'] ?? 0);

                if ($cashPaid < $total) {
                    throw ValidationException::withMessages([
                        'cash_paid' => 'Uang pembayaran kurang dari total transaksi.',
                    ]);
                }

                $changeAmount = $cashPaid - $total;
            } elseif (in_array($paymentCode, ['qris', 'qris_demo', 'transfer'])) {
                // non-tunai → pending verifikasi
            } else {
                throw ValidationException::withMessages([
                    'store_payment_method_id' => 'Metode pembayaran belum didukung oleh kasir.',
                ]);
            }

            $shiftService = app(CashierShiftService::class);
            $activeShift = null;
            $shiftService = app(CashierShiftService::class);

            if ($storeMember->role === 'cashier') {
                $activeShift = $shiftService->activeShift($store, $storeMember);

                if (!$activeShift) {
                    throw ValidationException::withMessages([
                        'shift' => 'Shift belum dibuka. Buka shift dulu sebelum transaksi.',
                    ]);
                }
            }

            /* -----------------------------------------------------------------
             * Nomor order & business date
             * ----------------------------------------------------------------- */
            $orderNumber  = $this->generateOrderNumber($store);
            $businessDate = $this->resolveBusinessDate($store);

            /* -----------------------------------------------------------------
             * Buat order
             * ----------------------------------------------------------------- */
            $order = Order::create([
                'store_id'                => $store->id,
                'user_id'                 => $user->id,
                'customer_id'             => $data['customer_id'] ?? null,
                'cashier_shift_id'        => $activeShift?->id,
                'table_id'                => $data['table_id'] ?? null,
                'order_number'            => $orderNumber,
                'order_status'            => 'open',
                'payment_status'          => $isCash ? 'paid' : 'unpaid',
                'order_type'              => $orderType,
                'channel'                 => 'pos',
                'business_date'           => $businessDate,
                'customer_name'           => $customer?->name,
                'cashier_name'            => $user->name,
                'store_payment_method_id' => $storePaymentMethod->id,
                'subtotal'                => $subtotal,
                'tax_amount'              => $taxAmount,
                'service_amount'          => $serviceAmount,
                'promotion_id'            => $promotion?->id,
                'discount_amount'         => $discountAmount,
                'total'                   => $total,
                'cash_paid'               => $cashPaid,
                'change_amount'           => $changeAmount,
                'points_earned'           => 0,
                'points_used'             => 0,
                'notes'                   => $data['notes'] ?? null,
                'opened_at'               => now(),
                'completed_at'            => null,
                'is_active'               => true,
            ]);

            if ($promotion) {
                $promotion->increment('usage_count');
            }

            /* -----------------------------------------------------------------
             * Order items
             * ----------------------------------------------------------------- */
            $preparedWithRefs = [];

            foreach ($preparedItems as $item) {
                $orderItem = OrderItem::create([
                    'order_id'          => $order->id,
                    'product_id'        => $item['product']->id,
                    'product_name'      => $item['product']->name,
                    'variant_name'      => $item['variant']?->name,
                    'product_sku'       => $item['product']->sku,
                    'product_price'     => $item['price'],
                    'variant_price_adjustment' => $item['variant_adjust'],
                    'modifier_total'    => $item['modifier_total'],
                    'cost_amount'       => (float) $item['product']->cost_price,
                    'quantity'          => $item['quantity'],
                    'subtotal'          => $item['subtotal'],
                    'status'            => 'active',
                    'notes'             => $item['notes'],
                    'is_active'         => true,
                ]);

                foreach ($item['modifier_snapshot'] as $mod) {
                    $orderItem->modifiers()->create($mod);
                }

                $preparedWithRefs[] = array_merge($item, ['order_item' => $orderItem]);
            }

            /* -----------------------------------------------------------------
             * Kurangi stok
             * ----------------------------------------------------------------- */
            foreach ($preparedItems as $item) {
                $this->reduceStock($store, $item['product'], $item['quantity'], $order, $user->id);
            }

            /* -----------------------------------------------------------------
             * Kitchen ticket (kalau uses_kitchen)
             * ----------------------------------------------------------------- */
            if ($store->effectiveUsesKitchen()) {
                $kitchenItems = array_filter(
                    $preparedWithRefs,
                    fn($item) => $item['product']->product_kind === 'menu'
                );

                if (!empty($kitchenItems)) {
                    $this->generateKitchenTicket($store, $order, array_values($kitchenItems));
                }
            }

            /* -----------------------------------------------------------------
             * Meja (kalau uses_table + dine_in)
             * ----------------------------------------------------------------- */
            if ($store->effectiveUsesTable() && $orderType === 'dine_in' && !empty($data['table_id'])) {
                $this->occupyTable($store, $order, $data['table_id']);
            }

            /* -----------------------------------------------------------------
             * Poin customer
             * ----------------------------------------------------------------- */
            $pointsEarned = 0;
            if ($customer) {
                $pointsEarned = $this->addPoints($customer, $order->total, $order->id);
                $order->update(['points_earned' => $pointsEarned]);
            }

            /* -----------------------------------------------------------------
             * payment_transactions — sesuai schema
             * ----------------------------------------------------------------- */
            DB::table('payment_transactions')->insert([
                'id'                      => (string) Str::uuid(),
                'order_id'                => $order->id,
                'store_payment_method_id' => $storePaymentMethod->id,
                'amount_paid'             => $total,
                'payment_status'          => $isCash ? 'verified' : 'pending',
                'reference_number'        => null,
                'proof_image_path'        => null,
                'verified_by'             => $isCash ? $user->id : null,
                'verified_at'             => $isCash ? now() : null,
                'notes'                   => $isCash ? 'Pembayaran tunai' : 'Menunggu verifikasi',
                'created_at'              => now(),
                'updated_at'              => now(),
            ]);

            /* -----------------------------------------------------------------
            * Update order status berdasarkan pembayaran
            * ----------------------------------------------------------------- */
            if ($isCash) {
                $nextStatus = $order->order_type === 'dine_in' ? 'preparing' : 'served';
                $order->update([
                    'order_status' => $nextStatus,
                    'completed_at' => null,
                ]);
            } else {
                $order->update([
                    'order_status' => 'open',
                    'completed_at' => null,
                ]);
            }

            return $order->load(['items', 'storePaymentMethod.paymentMethod']);
        });
    }

    /* ------------------------------------------------------------------ */
    /* HELPERS                                                            */
    /* ------------------------------------------------------------------ */

    protected function generateOrderNumber(Store $store): string
    {
        $prefix = $store->order_prefix ?: 'ORD';

        do {
            $number = $prefix . '-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
        } while (Order::where('store_id', $store->id)->where('order_number', $number)->exists());

        return $number;
    }

    protected function resolveBusinessDate(Store $store): string
    {
        $now    = now();
        $cutoff = \Carbon\Carbon::parse($store->business_date_cutoff ?? '04:00:00');

        return $now->lt($cutoff)
            ? $now->copy()->subDay()->toDateString()
            : $now->toDateString();
    }

    protected function reduceStock(Store $store, Product $product, int $quantity, Order $order, ?string $userId): void
    {
        if ($product->product_kind === 'service' || !$product->track_stock) {
            return;
        }

        if ($product->product_kind === 'menu') {
            $product->loadMissing('bomItems');

            foreach ($product->bomItems as $bom) {
                $inventory = InventoryItem::whereKey($bom->id)
                    ->where('store_id', $store->id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    throw ValidationException::withMessages([
                        'items' => 'Inventory item tidak ditemukan untuk BOM ' . $product->name,
                    ]);
                }

                $perPortion    = (float) $bom->pivot->quantity;
                $waste         = (float) ($bom->pivot->waste_percentage ?? 0);
                $effectiveNeed = $perPortion * (1 + $waste / 100);
                $totalReduction = $effectiveNeed * $quantity;

                if ($totalReduction <= 0) continue;

                $stockBefore = (float) $inventory->stock;

                if ($stockBefore < $totalReduction) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$inventory->name} tidak mencukupi.",
                    ]);
                }

                $stockAfter = $stockBefore - $totalReduction;

                $inventory->update(['stock' => $stockAfter]);

                $order->stockMutations()->create([
                    'store_id'          => $store->id,
                    'inventory_item_id' => $inventory->id,
                    'type'              => 'out',
                    'movement_date'     => now(),
                    'quantity'          => -$totalReduction,
                    'unit_cost'         => (float) $inventory->cost_price,
                    'total_cost'        => (float) $inventory->cost_price * $totalReduction,
                    'stock_before'      => $stockBefore,
                    'stock_after'       => $stockAfter,
                    'source_type'       => Order::class,
                    'source_id'         => $order->id,
                    'reason_code'       => 'sold',
                    'notes'             => "Penjualan {$product->name}",
                    'created_by'        => $userId,
                ]);
            }

            return;
        }

        if ($product->product_kind === 'retail') {
            $inventory = InventoryItem::where('product_id', $product->id)
                ->where('store_id', $store->id)
                ->lockForUpdate()
                ->first();

            if (!$inventory) return;

            $stockBefore = (float) $inventory->stock;

            if ($stockBefore < $quantity) {
                throw ValidationException::withMessages([
                    'items' => "Stok {$inventory->name} tidak mencukupi.",
                ]);
            }

            $stockAfter = $stockBefore - $quantity;
            $inventory->update(['stock' => $stockAfter]);

            $order->stockMutations()->create([
                'store_id'          => $store->id,
                'inventory_item_id' => $inventory->id,
                'type'              => 'out',
                'movement_date'     => now(),
                'quantity'          => -$quantity,
                'unit_cost'         => (float) $inventory->cost_price,
                'total_cost'        => (float) $inventory->cost_price * $quantity,
                'stock_before'      => $stockBefore,
                'stock_after'       => $stockAfter,
                'source_type'       => Order::class,
                'source_id'         => $order->id,
                'reason_code'       => 'sold',
                'notes'             => "Penjualan {$product->name}",
                'created_by'        => $userId,
            ]);
        }
    }

    protected function generateKitchenTicket(Store $store, Order $order, array $preparedWithRefs): void
    {
        $station = KitchenStation::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (!$station) {
            $station = KitchenStation::create([
                'store_id'  => $store->id,
                'name'      => 'Dapur Utama',
                'is_active' => true,
            ]);
        }

        $ticket = KitchenTicket::create([
            'store_id'           => $store->id,
            'order_id'           => $order->id,
            'kitchen_station_id' => $station->id,
            'ticket_number'      => $this->generateTicketNumber($store),
        ]);

        foreach ($preparedWithRefs as $item) {
            KitchenTicketItem::create([
                'kitchen_ticket_id' => $ticket->id,
                'order_item_id'     => $item['order_item']->id,
                'quantity'          => $item['quantity'],
                'notes'             => $item['notes'],
            ]);
        }
    }

    protected function generateTicketNumber(Store $store): string
    {
        do {
            $number = 'TKT-' . now()->format('His') . '-' . strtoupper(Str::random(3));
        } while (KitchenTicket::where('store_id', $store->id)->where('ticket_number', $number)->exists());

        return $number;
    }

    protected function occupyTable(Store $store, Order $order, string $tableId): void
    {
        $table = DiningTable::where('id', $tableId)
            ->where('store_id', $store->id)
            ->lockForUpdate()
            ->first();

        if (!$table) {
            throw ValidationException::withMessages([
                'table_id' => 'Meja tidak ditemukan.',
            ]);
        }

        if ($table->status !== 'available') {
            throw ValidationException::withMessages([
                'table_id' => 'Meja tidak tersedia.',
            ]);
        }

        $table->update(['status' => 'occupied']);

        DB::table('order_tables')->insert([
            'order_id'        => $order->id,
            'dining_table_id' => $table->id,
        ]);
    }

    public function addPoints(Customer $customer, int|float $total, ?string $orderId = null): int
    {
        $total = (int) floor($total);

        if ($total < 20000) {
            $customer->update(['last_visit' => now()]);
            return 0;
        }

        $points = intdiv($total, 20000);
        $customer->increment('points', $points);
        $customer->update(['last_visit' => now()]);

        $customer->pointLedgers()->create([
            'order_id' => $orderId,
            'type'     => 'earn',
            'points'   => $points,
            'notes'    => 'Poin dari transaksi',
        ]);

        return $points;
    }

    protected function resolvePromotionByCode(Store $store, string $code): ?Promotion
    {
        return Promotion::where('store_id', $store->id)
            ->where('code', strtoupper(trim($code)))
            ->lockForUpdate()
            ->first();
    }

    protected function resolvePromotionById(Store $store, string $id): ?Promotion
    {
        return Promotion::where('store_id', $store->id)
            ->where('id', $id)
            ->lockForUpdate()
            ->first();
    }
}
