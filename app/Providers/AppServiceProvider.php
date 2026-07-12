<?php

namespace App\Providers;

use App\Models\Store\StoreMember;
use App\Services\InventoryService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.sidebar', function ($view) {

            $storeMember = StoreMember::where('user_id', auth()->id())->first();

            if (!$storeMember) {

                $view->with([
                    'stockAlert' => 0,
                    'stockEmpty' => 0,
                    'stockLow' => 0,
                ]);

                return;
            }

            $inventoryService = app(InventoryService::class);

            $view->with([
                'stockAlert' => $inventoryService->getStockAlertCount($storeMember->store_id),
                'stockEmpty' => $inventoryService->getEmptyStockCount($storeMember->store_id),
                'stockLow' => $inventoryService->getLowStockCount($storeMember->store_id),
            ]);
        });
    }
}
