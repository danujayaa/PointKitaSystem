<?php

namespace App\Http\Controllers\Inventory;

use App\Exports\StockMutationExport;
use App\Http\Controllers\Controller;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Store\StoreMember;
use App\Traits\HasCurrentStore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StockMutationController extends Controller
{

    use HasCurrentStore;

    /**
     * Halaman mutasi stok
     */
    public function index(Request $request)
    {
        $current = $this->currentStoreMember();
        $store = $current->store;

        $query = $store->stockMutations()
            ->with([
                'inventoryItem.unit',
                'createdBy',
            ]);

        /*
         * Search
         */
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas(
                'inventoryItem',
                function ($q) use ($search) {
                    $q->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );
                }
            );
        }

        /*
         * Filter type
         */
        if ($request->filled('type')) {
            $query->where(
                'type',
                $request->type
            );
        }

        if ($request->filled('date')) {
            $date = Carbon::parse($request->date);

            $query->where('created_at', '>=', $date->copy()->startOfDay())
                ->where('created_at', '<', $date->copy()->addDay()->startOfDay());
        }

        /*
        |--------------------------------------------------------------------------
        | Metrics
        |--------------------------------------------------------------------------
        */

        $today = Carbon::today();
        $tomorrow = $today->copy()->addDay();

        $metrics = StockMutation::query()
            ->where('store_id', $store->id)
            ->selectRaw(
                '
        COUNT(
            CASE
                WHEN type = ?
                AND created_at >= ?
                AND created_at < ?
                THEN 1
            END
        ) AS today_in,

        COUNT(
            CASE
                WHEN type = ?
                AND created_at >= ?
                AND created_at < ?
                THEN 1
            END
        ) AS today_out,

        COUNT(
            CASE
                WHEN type = ?
                AND created_at >= ?
                AND created_at < ?
                THEN 1
            END
        ) AS today_adjustment,

        COUNT(*) AS total_mutations
        ',
                [
                    'in',
                    $today,
                    $tomorrow,
                    'out',
                    $today,
                    $tomorrow,
                    'adjustment',
                    $today,
                    $tomorrow,
                ]
            )
            ->first();

        $todayIn = (int) $metrics->today_in;
        $todayOut = (int) $metrics->today_out;
        $todayAdjustment = (int) $metrics->today_adjustment;
        $totalMutations = (int) $metrics->total_mutations;

        /*
        * Pagination
        */
        $mutations = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
         * Inventory untuk modal
         */
        $inventoryItems = InventoryItem::with('unit')
            ->where(
                'store_id',
                $store->id
            )
            ->where(
                'is_active',
                true
            )
            ->orderBy('name')
            ->get();

        return view(
            'stock-mutations.index',
            compact(
                'mutations',
                'inventoryItems',
                'todayIn',
                'todayOut',
                'todayAdjustment',
                'totalMutations'
            )
        );
    }

    public function show(Request $request, StockMutation $stock_mutation)
    {
        $current = $this->currentStoreMember();
        abort_unless(
            (string) $stock_mutation->store_id === (string) $current->store_id,
            404
        );

        $stock_mutation->load([
            'inventoryItem.unit',
            'createdBy',
        ]);

        $view = view('stock-mutations.partials._detail', compact('stock_mutation'));

        if ($request->ajax() || $request->wantsJson()) {
            return $view;
        }

        return view('stock-mutations.show', compact('stock_mutation'));
    }

    public function export(Request $request)
    {
        $current = $this->currentStoreMember();

        return Excel::download(
            new StockMutationExport($current->store_id, $request),
            'mutasi-stok-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
