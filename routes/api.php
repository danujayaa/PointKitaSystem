<?php

use App\Services\SupabaseAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {

    // Endpoint refresh token (dipanggil dari JS saat token hampir expired)
    Route::post('/auth/refresh', function (Request $request) {
        $auth    = app(SupabaseAuthService::class);
        $result  = $auth->refreshToken($request->refresh_token);

        if (! $result['success']) {
            return response()->json(['error' => $result['error']], 401);
        }

        session([
            'supabase_access_token'  => $result['access_token'],
            'supabase_refresh_token' => $result['refresh_token'],
            'supabase_expires_at'    => now()->addSeconds($result['expires_in'])->timestamp,
        ]);

        return response()->json(['expires_in' => $result['expires_in']]);
    });

    // Protected API routes
    // Route::middleware(['supabase.auth', 'store.access'])->group(function () {
    //     Route::get('/products',   [ProductController::class, 'apiIndex']);
    //     Route::get('/orders',     [OrderController::class,   'apiIndex']);
    //     Route::post('/orders',    [KasirController::class,   'createOrder']);
    //     Route::get('/customers',  [CustomerController::class,'apiIndex']);
    //     Route::get('/stats',      [DashboardController::class,'apiStats']);
    //     Route::get('/low-stock',  [InventoryController::class,'lowStock']);
    //     Route::get('/notifications', [NotificationController::class,'index']);
    //     Route::post('/notifications/{id}/read', [NotificationController::class,'markRead']);
    // });
});
