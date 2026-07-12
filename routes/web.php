<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Help\HelpController;
use App\Http\Controllers\Help\TicketController;
use App\Http\Controllers\Inventory\InventoryCategoryController;
use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\Inventory\UnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\Store\StoreController;
use App\Http\Controllers\Store\StoreMemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing/landingPage');
});


// Route::get('/register-page', [AuthController::class, 'showRegister'])->name('register.page');
// Route::post('/register', [AuthController::class, 'register'])->name('register');

// Route::get('/login-page', [AuthController::class, 'showLogin'])->name('login.page');
// Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('guest')->group(function () {

    Route::get('/register',  [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login',     [LoginController::class, 'show'])->name('login');
    Route::post('/login',    [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth.session'])->group(function () {

    Route::get('/create-store', [StoreController::class, 'create'])
        ->name('store.create');

    Route::post('/create-store', [StoreController::class, 'store'])
        ->name('store.store');
});

Route::middleware(['auth.session', 'store.completed'])->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard.dashboard');
    })->name('dashboard');

    Route::resource('product', ProductController::class);

    Route::patch(
        'product/{product}/toggle',
        [ProductController::class, 'toggle']
    )->name('product.toggle');

    // Setting
    Route::get('/setting', [SettingController::class, 'index'])
        ->name('setting.index');

    Route::put('/setting', [SettingController::class, 'update'])
        ->name('setting.update');

    // Help
    Route::get('/help', [HelpController::class, 'index'])
        ->name('help.index');

    Route::resource('pengaduan', TicketController::class)
        ->names('ticket');

    Route::patch(
        'ticket/{ticket}/cancel',
        [TicketController::class, 'close']
    )->name('ticket.close');

    Route::resource('inventory', InventoryController::class)
        ->names('inventory');

    Route::resource('inventory-category', InventoryCategoryController::class)
        ->names('inventory-category');

    Route::resource('inventory-unit', UnitController::class)
        ->names('inventory-unit');

    Route::resource('employee', StoreMemberController::class)
        ->names('employee');
});

// Route::fallback(function () {
//     return response()->view('errors.404', [], 404);
// });

// Route::get('/dashboard', function () {
//     return view('dashboard.dashboard');
// })->middleware('auth.pointkita');
// Route::get('/product', function () {
//     return view('product.productPage');
// })->name('product');
Route::get('/order', function () {
    return view('order/orderPage');
})->name('order');
Route::get('/cashier', function () {
    return view('cashier/cashierPage');
})->name('cashier');

Route::get('/customer', function () {
    return view('customer/customerPage');
})->name('customer');
// Route::get('/setting', function () {
//     return view('setting/settingPage');
// })->name('setting');
