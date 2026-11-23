<?php

namespace App\Services;

use App\Models\Transaction\Order;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Models\Product\Product;
use App\Services\Product\ProductStockService;
use App\Services\Transaction\CashierShiftService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    public function __construct(
        protected ProductStockService $productStockService
    ) {}

    public function getDashboardData(Store $store, StoreMember $member): array
    {
        if ($member->role === 'cashier') {
            return $this->getCashierDashboard($store, $member);
        }

        return $this->getFullDashboard($store, $member);
    }

    private function getFullDashboard(Store $store, StoreMember $member): array
    {
        $storeId = $store->id;

        $today        = now()->startOfDay();
        $todayEnd     = now()->endOfDay();
        $yesterday    = now()->subDay()->startOfDay();
        $yesterdayEnd = $yesterday->copy()->endOfDay();

        $roleLabel = $this->resolveRoleLabel($member);

        /* TRANSAKSI HARI INI */
        $todayStats = Order::query()
            ->where('store_id', $storeId)
            ->where('order_status', 'completed')
            ->whereBetween('created_at', [$today, $todayEnd])
            ->selectRaw('COUNT(*) as total_transactions, COALESCE(SUM(total), 0) as total_sales')
            ->first();

        $todayTransactions = (int) ($todayStats->total_transactions ?? 0);
        $todaySales        = (float) ($todayStats->total_sales ?? 0);

        /* TRANSAKSI KEMARIN */
        $yesterdaySales = (float) Order::query()
            ->where('store_id', $storeId)
            ->where('order_status', 'completed')
            ->whereBetween('created_at', [$yesterday, $yesterdayEnd])
            ->sum('total');

        $salesGrowth = $this->calculateGrowth($yesterdaySales, $todaySales);

        /* ITEM TERJUAL HARI INI */
        $todayItemsSold = (int) DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.store_id', $storeId)
            ->where('orders.order_status', 'completed')
            ->whereBetween('orders.created_at', [$today, $todayEnd])
            ->sum('order_items.quantity');

        $averageTransaction = $todayTransactions > 0
            ? $todaySales / $todayTransactions
            : 0;

        /* LOW STOCK */
        [$lowStockCount, $lowStockProducts] = $this->buildLowStock($storeId, 5);

        /* TRANSAKSI TERBARU */
        $latestOrders = Order::query()
            ->with(['customer', 'user', 'storePaymentMethod.paymentMethod'])
            ->where('store_id', $storeId)
            ->where('order_status', 'completed')
            ->latest('created_at')
            ->limit(8)
            ->get();

        /* PRODUK TERLARIS BULAN INI */
        $monthStart = now()->startOfMonth();
        $monthEnd   = now()->endOfMonth();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.store_id', $storeId)
            ->where('orders.order_status', 'completed')
            ->whereBetween('orders.created_at', [$monthStart, $monthEnd])
            ->select(
                'products.id',
                'products.name',
                'products.image_url',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.quantity * order_items.product_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.image_url')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        /* GRAFIK */
        $salesChart = $this->getSalesChart($storeId);

        /* METODE PEMBAYARAN */
        $paymentMethods = Order::query()
            ->with('storePaymentMethod.paymentMethod')
            ->where('store_id', $storeId)
            ->where('order_status', 'completed')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->select(
                'store_payment_method_id',
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('store_payment_method_id')
            ->orderByDesc('total_sales')
            ->get();

        /* CALENDAR */
        $calendarTransactions = Order::query()
            ->where('store_id', $storeId)
            ->where('order_status', 'completed')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        return [
            'isCashierDashboard' => false,
            'roleLabel'          => $roleLabel,

            'todaySales'         => $todaySales,
            'todayTransactions'  => $todayTransactions,
            'todayItemsSold'     => $todayItemsSold,
            'averageTransaction' => $averageTransaction,
            'yesterdaySales'     => $yesterdaySales,
            'salesGrowth'        => $salesGrowth,

            'lowStockCount'      => $lowStockCount,
            'lowStockProducts'   => $lowStockProducts,

            'latestOrders'       => $latestOrders,
            'topProducts'        => $topProducts,
            'salesChart'         => $salesChart,
            'paymentMethods'     => $paymentMethods,
            'calendarTransactions' => $calendarTransactions,
        ];
    }

    /* ===================================================================== */
    /* CASHIER                                                                */
    /* ===================================================================== */

    private function getCashierDashboard(Store $store, StoreMember $member): array
    {
        $storeId  = $store->id;
        $userId   = $member->user_id;
        $memberId = $member->id;

        $today    = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $roleLabel = $this->resolveRoleLabel($member);
        $shiftService = app(CashierShiftService::class);
        $activeShift  = $shiftService->activeShift($store, $member);
        $shiftSummary = $activeShift ? $shiftService->summary($activeShift) : null;

        /* Transaksi SAYA hari ini */
        $myTodayStats = Order::query()
            ->where('store_id', $storeId)
            ->where('user_id', $userId)
            ->where('order_status', 'completed')
            ->whereBetween('created_at', [$today, $todayEnd])
            ->selectRaw('COUNT(*) as total_transactions, COALESCE(SUM(total), 0) as total_sales')
            ->first();

        $myTodayTransactions = (int) ($myTodayStats->total_transactions ?? 0);
        $myTodaySales        = (float) ($myTodayStats->total_sales ?? 0);

        /* Item terjual SAYA hari ini */
        $myTodayItemsSold = (int) DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.store_id', $storeId)
            ->where('user_id', $userId)
            ->where('orders.order_status', 'completed')
            ->whereBetween('orders.created_at', [$today, $todayEnd])
            ->sum('order_items.quantity');

        /* Pesanan pending di toko */
        $pendingOrders = Order::query()
            ->where('store_id', $storeId)
            ->where('order_status', 'pending')
            ->count();

        /* Low stock (ringkas, 3 item) */
        [$lowStockCount, $lowStockProducts] = $this->buildLowStock($storeId, 3);

        /* Transaksi terbaru SAYA */
        $myLatestOrders = Order::query()
            ->with(['customer', 'storePaymentMethod.paymentMethod'])
            ->where('store_id', $storeId)
            ->where('user_id', $userId)
            ->where('order_status', 'completed')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return [
            'isCashierDashboard' => true,
            'roleLabel'          => $roleLabel,

            'activeShift'        => $activeShift,
            'shiftSummary'       => $shiftSummary,

            'myTodaySales'        => $myTodaySales,
            'myTodayTransactions' => $myTodayTransactions,
            'myTodayItemsSold'    => $myTodayItemsSold,

            'pendingOrders'    => $pendingOrders,
            'lowStockCount'    => $lowStockCount,
            'lowStockProducts' => $lowStockProducts,
            'myLatestOrders'   => $myLatestOrders,
        ];
    }

    /**
     * ==========================================================
     * DASHBOARD SUPERADMIN
     * ==========================================================
     */
    public function getSuperadminDashboardData(): array
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        $previousMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $previousMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | TOKO
        |--------------------------------------------------------------------------
        */
        $totalStores = Store::query()->count();

        $storesThisMonth = Store::query()
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $storesPreviousMonth = Store::query()
            ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        $latestStores = Store::query()
            ->latest('created_at')
            ->limit(8)
            ->get();

        $topStores = DB::table('orders')
            ->join('stores', 'stores.id', '=', 'orders.store_id')
            ->where('orders.is_active', true)
            ->whereBetween('orders.created_at', [$monthStart, $monthEnd])
            ->select(
                'stores.id',
                'stores.name',
                'stores.logo_url'
            )
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw("
                COALESCE(SUM(
                    CASE WHEN orders.payment_status = 'paid' THEN orders.total ELSE 0 END
                ), 0) as total_revenue
            ")
            ->groupBy('stores.id', 'stores.name', 'stores.logo_url')
            ->orderByDesc('total_revenue')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        | Role user disimpan di tabel `store_members`, BUKAN di `users`.
        | Gunakan query terpisah ke store_members untuk menghindari bug.
        */
        $totalUsers = User::query()->count();

        $totalOwners = DB::table('store_members')
            ->where('role', 'owner')
            ->where('is_active', true)
            ->distinct()
            ->count('user_id');

        $usersThisMonth = User::query()
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $usersPreviousMonth = User::query()
            ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER / MEMBER
        |--------------------------------------------------------------------------
        */
        $totalCustomers = DB::table('customers')->count();

        $customersThisMonth = DB::table('customers')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | PERTUMBUHAN BULANAN
        |--------------------------------------------------------------------------
        */
        $growthPercentage = static function (int $current, int $previous): ?float {
            if ($previous === 0) {
                return null;
            }
            return round((($current - $previous) / $previous) * 100, 1);
        };

        $storeGrowth = $growthPercentage($storesThisMonth, $storesPreviousMonth);
        $userGrowth = $growthPercentage($usersThisMonth, $usersPreviousMonth);

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PERTUMBUHAN 30 HARI
        |--------------------------------------------------------------------------
        */
        $chartStart = $now->copy()->subDays(29)->startOfDay();
        $chartEnd = $now->copy()->endOfDay();

        $storeCounts = Store::query()
            ->whereBetween('created_at', [$chartStart, $chartEnd])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $userCounts = User::query()
            ->whereBetween('created_at', [$chartStart, $chartEnd])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $growthChart = collect(range(0, 29))
            ->map(function (int $day) use ($chartStart, $storeCounts, $userCounts) {
                $date = $chartStart->copy()->addDays($day)->toDateString();
                return [
                    'date' => $date,
                    'label' => Carbon::parse($date)->locale('id')->translatedFormat('d M'),
                    'stores' => (int) ($storeCounts[$date] ?? 0),
                    'users' => (int) ($userCounts[$date] ?? 0),
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS TERBARU
        |--------------------------------------------------------------------------
        */
        $latestUsers = User::query()
            ->latest('created_at')
            ->limit(8)
            ->get();

        $latestActivities = collect()
            ->merge($latestStores->map(fn($store) => [
                'type'        => 'store',
                'title'       => 'Toko baru terdaftar',
                'description' => $store->name,
                'created_at'  => $store->created_at,
                'url'         => route('superadmin.store.index'),
            ]))
            ->merge($latestUsers->map(function ($user) {
                $contact = $user->email
                    ?: $user->phone
                    ?: 'Tanpa kontak';

                return [
                    'type'        => 'user',
                    'title'       => 'Pengguna baru terdaftar',
                    'description' => $user->name . ' (' . $contact . ')',
                    'created_at'  => $user->created_at,
                    'url'         => route('superadmin.user.index'),
                ];
            }))
            ->sortByDesc('created_at')
            ->take(8)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | KESEHATAN DATABASE
        |--------------------------------------------------------------------------
        */
        $databaseStatus = 'normal';
        $databaseInfo   = [];

        try {
            $dbName = DB::connection()->getDatabaseName();
            $dbSize = DB::selectOne("
                SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.tables
                WHERE table_schema = ?
            ", [$dbName]);

            $databaseInfo = [
                'name'    => $dbName,
                'size_mb' => (float) ($dbSize->size_mb ?? 0),
                'driver'  => DB::connection()->getDriverName(),
            ];
        } catch (\Throwable $e) {
            $databaseStatus = 'error';
            Log::error('Dashboard Superadmin: pemeriksaan database gagal.', [
                'exception' => $e::class,
                'message'   => $e->getMessage(),
            ]);
        }

        return [
            'totalStores' => $totalStores,
            'totalUsers' => $totalUsers,
            'totalOwners' => $totalOwners,
            'totalCustomers' => $totalCustomers,
            'topStores' => $topStores,

            'storesThisMonth' => $storesThisMonth,
            'storesPreviousMonth' => $storesPreviousMonth,
            'usersThisMonth' => $usersThisMonth,
            'usersPreviousMonth' => $usersPreviousMonth,
            'customersThisMonth' => $customersThisMonth,
            'storeGrowth' => $storeGrowth,
            'userGrowth' => $userGrowth,

            'growthChart' => $growthChart,
            'latestStores' => $latestStores,
            'latestActivities' => $latestActivities,

            'databaseStatus' => $databaseStatus,
            'databaseInfo' => $databaseInfo
        ];
    }

    /**
     * Tentukan label role user pada store.
     */
    private function resolveRoleLabel(StoreMember $member): string
    {
        return match ($member->role) {
            'owner'   => 'Pemilik Usaha',
            'manager' => 'Manager',
            'cashier' => 'Kasir',
            default   => ucfirst($member->role ?? '-'),
        };
    }

    /**
     * Grafik penjualan 7 hari terakhir per toko.
     */
    private function buildLowStock(string $storeId, int $limit): array
    {
        $products = Product::query()
            ->with(['unit', 'inventoryItem.unit', 'bomItems.unit'])
            ->where('store_id', $storeId)
            ->where('is_active', true)
            ->where('track_stock', true)
            ->get();

        $mapped = $products->map(function ($product) {
            $product->calculated_stock = $this->productStockService->calculate($product);
            return $product;
        });

        $lowStock = $mapped->filter(
            fn($p) => $p->calculated_stock <= (float) $p->min_stock
        );

        return [
            $lowStock->count(),
            $lowStock->sortBy('calculated_stock')->take($limit)->values(),
        ];
    }

    private function getSalesChart(string $storeId): array
    {
        $start = now()->subDays(6)->startOfDay();
        $end   = now()->endOfDay();

        $rows = Order::query()
            ->where('store_id', $storeId)
            ->where('order_status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'date');

        $labels = [];
        $sales  = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);

            $labels[] = $day->translatedFormat('D, d M');
            $sales[]  = (float) ($rows[$day->toDateString()] ?? 0);
        }

        return [
            'labels' => $labels,
            'sales'  => $sales,
        ];
    }

    /**
     * Hitung pertumbuhan. Mengembalikan null jika baseline 0
     * agar tidak menyesatkan (konsisten dengan dashboard superadmin).
     */
    private function calculateGrowth(float $previous, float $current): float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
