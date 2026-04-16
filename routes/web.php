<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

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

Route::post('/logout', [LoginController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth.session');

Route::middleware('auth.session')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.dashboard'))->name('dashboard');
    // ... route lainnya
});

// Route::get('/dashboard', function () {
//     return view('dashboard.dashboard');
// })->middleware('auth.pointkita');
Route::get('/product', function () {
    return view('product.productPage');
})->name('product');
Route::get('/order', function () {
    return view('order/orderPage');
})->name('order');
Route::get('/cashier', function () {
    return view('cashier/cashierPage');
})->name('cashier');
Route::get('/stock', function () {
    return view('stock/stockPage');
})->name('stock');
Route::get('/customer', function () {
    return view('customer/customerPage');
})->name('customer');
Route::get('/employee', function () {
    return view('employee/employeePage');
})->name('employee');
Route::get('/setting', function () {
    return view('setting/settingPage');
})->name('setting');
Route::get('/help', function () {
    return view('help/helpPage');
})->name('help');
