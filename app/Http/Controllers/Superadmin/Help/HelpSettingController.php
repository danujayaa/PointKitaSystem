<?php

namespace App\Http\Controllers\Superadmin\Help;

use App\Http\Controllers\Controller;
use App\Services\Superadmin\Help\HealthCheckService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class HelpSettingController extends Controller
{
    public function __construct(
        protected HealthCheckService $healthCheckService
    ) {}

    /**
     * Halaman monitoring sistem.
     */
    public function index(): View
    {
        $services = $this->healthCheckService->checkAll();

        return view(
            'superadmin.help.settings.index',
            compact('services')
        );
    }

    /**
     * Endpoint untuk refresh status menggunakan AJAX.
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'services' => $this->healthCheckService->checkAll(),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}
