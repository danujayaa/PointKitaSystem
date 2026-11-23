<?php

namespace App\Providers;

use App\Models\Core\PageSection;
use App\Services\Inventory\InventoryStatisticService;
use App\Services\Page\SidebarMenuService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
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

            /*
            |--------------------------------------------------------------------------
            | User
            |--------------------------------------------------------------------------
            */

            $user = auth()->user();

            /*
            |--------------------------------------------------------------------------
            | Store Member
            |--------------------------------------------------------------------------
            */

            $storeMember = $user?->member;
            $currentStore = $storeMember?->store;

            /*
            |--------------------------------------------------------------------------
            | Tentukan Panel
            |--------------------------------------------------------------------------
            |
            | superadmin -> sidebar khusus PointKita
            | user       -> sidebar untuk toko
            |
            */

            $panel = $user?->is_superadmin
                ? 'superadmin'
                : 'user';

            /*
            |--------------------------------------------------------------------------
            | Page Sections
            |--------------------------------------------------------------------------
            */

            $pageSections = app(SidebarMenuService::class)
                ->getMenu($panel);

            /*
            |--------------------------------------------------------------------------
            | Filter Access
            |--------------------------------------------------------------------------
            |
            | superadmin -> semua page superadmin
            | user       -> sesuai page_store_member
            |
            */

            if ($user && ! $user->is_superadmin) {
                $accessiblePageIds = collect(
                    $storeMember?->accessible_page_ids ?? []
                )->flip();

                // Capability efektif toko
                $storeCapabilities = $currentStore ? [
                    'uses_table'          => $currentStore->effectiveUsesTable(),
                    'uses_kitchen'        => $currentStore->effectiveUsesKitchen(),
                    'uses_modifier'       => $currentStore->effectiveUsesModifier(),
                    'uses_variant'        => $currentStore->effectiveUsesVariant(),
                    'uses_purchase_order' => $currentStore->effectiveUsesPurchaseOrder(),
                ] : [];

                // Closure: cek capability halaman
                $passesCapability = function ($page) use ($storeCapabilities): bool {
                    if (empty($page->requires_capability)) {
                        return true;
                    }

                    return (bool) ($storeCapabilities[$page->requires_capability] ?? false);
                };

                $pageSections = $pageSections
                    ->map(function (PageSection $section) use ($accessiblePageIds, $passesCapability) {
                        $filteredPages = $section->pages
                            ->filter(function ($page) use ($accessiblePageIds, $passesCapability) {
                                if (! $passesCapability($page)) {
                                    return false;
                                }

                                $hasOwnAccess = $accessiblePageIds->has($page->id);
                                $hasChildAccess = $page->children
                                    ->contains(
                                        fn($child) =>
                                        $accessiblePageIds->has($child->id)
                                            && $passesCapability($child)
                                    );

                                return $hasOwnAccess || $hasChildAccess;
                            })
                            ->map(function ($page) use ($accessiblePageIds, $passesCapability) {
                                $page->setRelation(
                                    'children',
                                    $page->children
                                        ->filter(
                                            fn($child) =>
                                            $accessiblePageIds->has($child->id)
                                                && $passesCapability($child)
                                        )
                                        ->values()
                                );

                                return $page;
                            })
                            ->values();

                        $section->setRelation('pages', $filteredPages);

                        return $section;
                    })
                    ->filter(fn($section) => $section->pages->isNotEmpty())
                    ->values();
            }

            $stockStatistics = [
                'stockAlert' => 0,
                'stockEmpty' => 0,
                'stockLow'   => 0,
            ];

            if ($storeMember && $user?->role !== 'superadmin') {
                $inventoryService = app(InventoryStatisticService::class);

                $stockStatistics = $inventoryService->sidebarStatistics(
                    $storeMember->store_id
                );
            }

            /*
        |--------------------------------------------------------------------------
        | Kirim Data Sidebar
        |--------------------------------------------------------------------------
        */

            $view->with([
                'pageSections' => $pageSections,
                'currentStore' => $currentStore,

                'stockAlert' => $stockStatistics['stockAlert'],
                'stockEmpty' => $stockStatistics['stockEmpty'],
                'stockLow'   => $stockStatistics['stockLow'],

                'sidebarPanel' => $panel,
            ]);
        });

        View::composer(['components.sidebar', 'layouts.app'], function ($view) {
            $user = auth()->user();

            // Gunakan relasi member() dengan filter aktif, konsisten dgn DashboardService
            $storeMember = $user && ! $user->is_superadmin
                ? $user->member()
                ->where('is_active', true)
                ->first()
                : null;

            $currentStore = $storeMember?->store;

            $view->with([
                'sidebarUser'    => $user,
                'sidebarMember'  => $storeMember,
                'currentStore'   => $currentStore,
                'roleLabel'      => $this->resolveRoleLabel($user, $storeMember),
            ]);
        });
    }

    protected function resolveRoleLabel($user, $storeMember): string
    {
        if (!$user) {
            return 'Tamu';
        }

        if ($user->is_superadmin) {
            return 'Super Admin';
        }

        return match ($storeMember?->role) {
            'owner'   => 'Pemilik Usaha',
            'manager' => 'Manajer Toko',
            'cashier' => 'Kasir',
            default   => $storeMember?->role
                ? ucfirst($storeMember->role)
                : 'Pegawai',
        };
    }
}
