<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Traits\HasCurrentStore;

class DashboardController extends Controller
{
    use HasCurrentStore;

    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | SUPERADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function superadmin()
    {
        $data = $this->dashboardService
            ->getSuperadminDashboardData();

        return view(
            'superadmin.dashboard.index',
            $data
        );
    }

    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $current = $this->currentStoreMember();

        $data = $this->dashboardService->getDashboardData($current->store, $current);

        return view('dashboard.index', array_merge(
            ['store' => $current->store],
            $data
        ));
    }
}
