<?php

namespace App\Services\Transaction;

use App\Models\Transaction\Customer;
use Illuminate\Validation\ValidationException;
use App\Models\Core\Store;
use App\Models\Transaction\CustomerPointLedger;
use App\Models\Transaction\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function index(
        Store $store,
        Request $request
    ): array {
        $storeId = $store->id;

        /*
        |--------------------------------------------------------------------------
        | Rentang Tanggal
        |--------------------------------------------------------------------------
        */

        $now = now();

        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | Statistik Customer
        |--------------------------------------------------------------------------
        | Menggabungkan total customer, customer aktif,
        | dan customer baru bulan ini ke dalam satu query.
        */

        $customerStats = Customer::query()
            ->where('store_id', $storeId)
            ->selectRaw('
            COUNT(*) AS total_customer,
            COALESCE(SUM(CASE
                WHEN is_active = 1 THEN 1
                ELSE 0
            END), 0) AS active_customer,
            COALESCE(SUM(CASE
                WHEN created_at BETWEEN ? AND ? THEN 1
                ELSE 0
            END), 0) AS new_customer
        ', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->first();

        $totalCustomer = (int) $customerStats->total_customer;
        $activeCustomer = (int) $customerStats->active_customer;
        $newCustomerThisMonth = (int) $customerStats->new_customer;

        /*
        |--------------------------------------------------------------------------
        | Total Nominal Transaksi Customer
        |--------------------------------------------------------------------------
        | Mempertahankan perilaku kode sebelumnya:
        | seluruh status pesanan dengan customer_id dihitung.
        */

        $totalTransaction = Order::query()
            ->where('store_id', $storeId)
            ->whereNotNull('customer_id')
            ->where('order_status', '!=', 'cancelled')
            ->sum('total');

        /*
        |--------------------------------------------------------------------------
        | Rata-rata Kunjungan Bulanan
        |--------------------------------------------------------------------------
        | Pengelompokan dan perhitungan rata-rata dilakukan di database.
        */

        $monthlyVisits = Order::query()
            ->where('store_id', $storeId)
            ->whereNotNull('customer_id')
            ->where('order_status', '!=', 'cancelled')
            ->selectRaw('
            YEAR(created_at) AS year,
            MONTH(created_at) AS month,
            COUNT(*) AS total_visits
        ')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)');

        $averageMonthlyVisit = round(
            (float) (
                DB::query()
                ->fromSub($monthlyVisits, 'monthly_visits')
                ->avg('total_visits') ?? 0
            ),
            1
        );

        /*
        |--------------------------------------------------------------------------
        | Persentase Customer Aktif
        |--------------------------------------------------------------------------
        */

        $activeCustomerPercentage = $totalCustomer > 0
            ? (int) round(
                ($activeCustomer / $totalCustomer) * 100
            )
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Query Customer dan Relasi
        |--------------------------------------------------------------------------
        */

        $query = Customer::query()
            ->where('store_id', $storeId)
            ->withCount([
                'orders as total_transactions' => fn($q) => $q->where('order_status', '!=', 'cancelled'),
            ])
            ->withSum([
                'orders as total_spent' => fn($q) => $q->where('order_status', '!=', 'cancelled'),
            ], 'total')
            ->with([
                'orders' => function ($query) {
                    $query
                        ->select([
                            'id',
                            'customer_id',
                            'order_number',
                            'order_status',
                            'total',
                            'created_at',
                        ])
                        ->with([
                            'items' => function ($query) {
                                $query
                                    ->select([
                                        'id',
                                        'order_id',
                                        'product_id',
                                        'product_name',
                                        'quantity',
                                        'subtotal',
                                    ])
                                    ->with([
                                        'product:id,image_url,name',
                                    ]);
                            },
                        ])
                        ->orderByDesc('created_at')
                        ->orderByDesc('id')
                        ->limit(5);
                },
            ]);

        /*
        |--------------------------------------------------------------------------
        | Pencarian Customer
        |--------------------------------------------------------------------------
        */

        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $customers = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Return Data
        |--------------------------------------------------------------------------
        */

        return [
            'totalCustomer' => $totalCustomer,
            'activeCustomer' => $activeCustomer,
            'totalTransaction' => $totalTransaction,
            'averageMonthlyVisit' => $averageMonthlyVisit,
            'activeCustomerPercentage' => $activeCustomerPercentage,
            'newCustomerThisMonth' => $newCustomerThisMonth,
            'customers' => $customers,
        ];
    }

    public function searchMember(
        Store $store,
        string $phone
    ) {
        return Customer::where('store_id', $store->id)
            ->where('is_active', true)
            ->where('phone', $phone)
            ->first();
    }

    public function storeMember(
        Store $store,
        array $data
    ): Customer {
        $phone = preg_replace('/\D/', '', $data['phone']);

        if (empty($phone)) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor HP tidak valid.',
            ]);
        }

        $existing = Customer::where('store_id', $store->id)
            ->where('phone', $phone)
            ->where('is_active', true)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor HP tersebut sudah terdaftar sebagai member.',
            ]);
        }

        return Customer::create([
            'store_id' => $store->id,
            'name' => $data['name'],
            'phone' => $phone,
            'points' => 0,
            'last_visit' => now(),
            'is_active' => true,
        ]);
    }

    public function update(Customer $customer, array $data): array
    {
        $allowed = ['name', 'phone', 'notes'];
        $changes = [];

        foreach ($allowed as $field) {
            if (array_key_exists($field, $data) && $customer->{$field} != $data[$field]) {
                $changes[$field] = $data[$field];
            }
        }

        // Normalisasi phone
        if (isset($changes['phone'])) {
            $changes['phone'] = preg_replace('/\D/', '', $changes['phone']);

            if ($changes['phone'] === '') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'phone' => 'Nomor HP tidak valid.',
                ]);
            }

            // Cek duplikat dalam toko yang sama
            $duplicate = Customer::where('store_id', $customer->store_id)
                ->where('phone', $changes['phone'])
                ->where('id', '!=', $customer->id)
                ->exists();

            if ($duplicate) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'phone' => 'Nomor HP tersebut sudah digunakan pelanggan lain.',
                ]);
            }
        }

        if (empty($changes)) {
            return [
                'updated' => false,
                'message' => 'Tidak ada perubahan data.',
            ];
        }

        $customer->update($changes);

        return [
            'updated' => true,
            'message' => 'Pelanggan berhasil diperbarui.',
        ];
    }

    public function adjustPoints(
        Customer $customer,
        int $points,
        string $type,
        ?string $orderId = null,
        ?string $notes = null
    ): CustomerPointLedger {
        if (!in_array($type, ['earn', 'redeem', 'adjustment'], true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'type' => 'Tipe poin tidak valid.',
            ]);
        }

        return DB::transaction(function () use ($customer, $points, $type, $orderId, $notes) {
            $ledger = $customer->pointLedgers()->create([
                'order_id' => $orderId,
                'type'     => $type,
                'points'   => $points,
                'notes'    => $notes,
            ]);

            // Update saldo poin pelanggan
            $customer->increment('points', $points);

            return $ledger;
        });
    }
}
