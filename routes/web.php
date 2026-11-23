<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Help\HelpController;
use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\Inventory\StockMutationController;
use App\Http\Controllers\Core\PageController;
use App\Http\Controllers\Product\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\Core\StoreController;
use App\Http\Controllers\Core\StoreMemberController;
use App\Http\Controllers\Transaction\CashierController;
use App\Http\Controllers\Transaction\CashierShiftController;
use App\Http\Controllers\Transaction\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FnB\DiningController;
use App\Http\Controllers\FnB\KitchenController;
use App\Http\Controllers\FnB\ModifierGroupController;
use App\Http\Controllers\Inventory\InventorySettingsController;
use App\Http\Controllers\Inventory\StockOpnameController;
use App\Http\Controllers\Marketing\PromotionController;
use App\Http\Controllers\Product\VariantOverviewController;
use App\Http\Controllers\Retail\GoodsReceiptController;
use App\Http\Controllers\Retail\PurchaseOrderController;
use App\Http\Controllers\Transaction\OrderController;
use App\Http\Controllers\Transaction\StoreQrisController;
use App\Http\Controllers\Superadmin\Help\HelpFaqController;
use App\Http\Controllers\Superadmin\Help\HelpGuideController;
use App\Http\Controllers\Superadmin\Help\HelpSettingController;
use App\Http\Controllers\Superadmin\UserController;
use App\Http\Controllers\Retail\SupplierController;
use App\Http\Controllers\Transaction\OrderVoidRefundController;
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

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing/landingPage');
});

/*
|--------------------------------------------------------------------------
| Guest
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])
        ->middleware('throttle:login');

    Route::post('/login/cashier', [
        AuthController::class,
        'cashierLogin'
    ])
        ->middleware('throttle:cashier-login')
        ->name('login.cashier');


    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])
        ->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->middleware('throttle:register');


    /*
    |--------------------------------------------------------------------------
    | Register Check Email
    |--------------------------------------------------------------------------
    */

    Route::get('/register/check-email', [
        AuthController::class,
        'checkEmail'
    ])->name('register.check-email');


    /*
    |--------------------------------------------------------------------------
    | Email Verification
    |--------------------------------------------------------------------------
    */

    Route::get('/verify-email', [
        EmailVerificationController::class,
        'show'
    ])->name('verification.notice');

    Route::post('/verify-email', [
        EmailVerificationController::class,
        'verify'
    ])
        ->middleware('throttle:verify-email')
        ->name('verification.verify');

    Route::post('/verify-email/resend', [
        EmailVerificationController::class,
        'resend'
    ])
        ->middleware('throttle:resend-otp')
        ->name('verification.resend');


    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */

    Route::get('/forgot-password', [
        PasswordResetController::class,
        'showRequest',
    ])->name('password.request');

    Route::post('/forgot-password', [
        PasswordResetController::class,
        'sendOtp',
    ])
        ->middleware('throttle:password-reset')
        ->name('password.email');


    /*
    |--------------------------------------------------------------------------
    | Password Reset OTP
    |--------------------------------------------------------------------------
    */

    Route::get('/reset-password/otp', [
        PasswordResetController::class,
        'showOtp',
    ])->name('password.otp');

    Route::post('/reset-password/otp', [
        PasswordResetController::class,
        'verifyOtp',
    ])
        ->middleware('throttle:verify-password-reset')
        ->name('password.verify');


    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    Route::get('/reset-password', [
        PasswordResetController::class,
        'showReset',
    ])->name('password.reset');

    Route::post('/reset-password', [
        PasswordResetController::class,
        'reset',
    ])
        ->middleware('throttle:reset-password')
        ->name('password.update');


    /*
    |--------------------------------------------------------------------------
    | Resend Password Reset OTP
    |--------------------------------------------------------------------------
    */

    Route::post('/reset-password/resend', [
        PasswordResetController::class,
        'resendOtp',
    ])
        ->middleware('throttle:resend-password-reset')
        ->name('password.resend');

    // routes/web.php

    Route::prefix('kds')->name('kds.')->withoutMiddleware('auth')->group(function () {
        Route::get('/{token}', [KitchenController::class, 'show'])->name('show');
        Route::get('/{token}/data', [KitchenController::class, 'data'])->name('data');
    });
});

/*
|--------------------------------------------------------------------------
| Authenticated - Basic
|--------------------------------------------------------------------------
|
| Route di sini hanya membutuhkan login.
| Belum membutuhkan store.
|
*/

Route::middleware(['auth.session'])->group(function () {

    Route::get('/store', [
        StoreController::class,
        'index'
    ])->name('store.index');

    /*
    |--------------------------------------------------------------------------
    | Create Store
    |--------------------------------------------------------------------------
    */

    Route::get('/create-store', [
        StoreController::class,
        'create'
    ])->name('store.create');

    Route::post('/create-store', [
        StoreController::class,
        'store'
    ])->name('store.store');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Authenticated + Store Completed
|--------------------------------------------------------------------------
|
| Semua fitur utama aplikasi berada di dalam group ini.
|
*/

Route::middleware([
    'auth.session',
    'store.completed',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard.index');

    /*
    |--------------------------------------------------------------------------
    | PRODUCT
    |--------------------------------------------------------------------------
    |
    | Semua route Product menggunakan permission:product
    |
    */
    Route::prefix('product')->name('product.')->group(function () {

        Route::get('/', [ProductController::class, 'index'])->name('index');

        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');

        Route::get('/variants-overview', [VariantOverviewController::class, 'index'])
            ->name('variants-overview');

        Route::prefix('modifier-groups')->name('modifier-groups.')->group(function () {
            Route::get('/', [ModifierGroupController::class, 'index'])->name('index');
            Route::post('/', [ModifierGroupController::class, 'store'])->name('store');
            Route::put('/{modifier_group}', [ModifierGroupController::class, 'update'])->name('update');
            Route::delete('/{modifier_group}', [ModifierGroupController::class, 'destroy'])->name('destroy');
            Route::post('/{modifier_group}/options', [ModifierGroupController::class, 'storeOption'])->name('options.store');
        });

        Route::prefix('modifier-options')->name('modifier-options.')->group(function () {
            Route::put('/{modifier_option}', [ModifierGroupController::class, 'updateOption'])->name('update');
            Route::delete('/{modifier_option}', [ModifierGroupController::class, 'destroyOption'])->name('destroy');
        });

        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });

    /* ================= KATEGORI ================= */
    Route::prefix('category')->name('category.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::patch('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | SUPPLIER
    |--------------------------------------------------------------------------
    |
    | Semua route Supplier menggunakan permission:supplier
    |
    */

    Route::prefix('supplier')->name('supplier.')->group(function () {
        Route::get('/',                [SupplierController::class, 'index'])->name('index');
        Route::get('/create',          [SupplierController::class, 'create'])->name('create');
        Route::post('/',               [SupplierController::class, 'store'])->name('store');
        Route::get('/{supplier}/edit', [SupplierController::class, 'edit'])->name('edit');
        Route::put('/{supplier}',      [SupplierController::class, 'update'])->name('update');
        Route::delete('/{supplier}',   [SupplierController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Setting
    |--------------------------------------------------------------------------
    |
    | Semua route Setting menggunakan permission:setting
    |
    */

    Route::prefix('setting')->name('setting.')->group(function () {
        Route::get('/',  [SettingController::class, 'index'])->name('index');
        Route::put('/',  [SettingController::class, 'update'])->name('update');
    });

    /*
    |--------------------------------------------------------------------------
    | Help
    |--------------------------------------------------------------------------
    |
    | Route Help menggunakan permission:help
    |
    */

    Route::middleware(['permission:help'])->group(function () {
        Route::get('/bantuan', [
            HelpController::class,
            'index'
        ])->name('help.index');

        Route::get('/bantuan/artikel/{slug}', [HelpController::class, 'article'])
            ->name('help.article.show');

        Route::post('/help/chat', [HelpController::class, 'chat'])
            ->name('help.chat');
    });

    /*
    |--------------------------------------------------------------------------
    | INVENTORY
    |--------------------------------------------------------------------------
    |
    | Semua fitur di bawah dianggap bagian dari Inventory.
    |
    | Inventory
    | ├── Inventory
    | ├── Kategori
    | ├── Satuan
    | └── Mutasi Stok
    |
    */

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');

        Route::get('/export', [InventoryController::class, 'export'])->name('export');

        // Form create & edit — dua route, satu method
        Route::get('/create', [InventoryController::class, 'form'])->name('create');
        Route::get('/{inventory}/edit', [InventoryController::class, 'form'])->name('edit');

        Route::post('/', [InventoryController::class, 'store'])->name('store');
        Route::put('/{inventory}', [InventoryController::class, 'update'])->name('update');
        Route::delete('/{inventory}', [InventoryController::class, 'destroy'])->name('destroy');

        // Kelola stok
        Route::get('/{inventory}/stock', [InventoryController::class, 'stockForm'])->name('stock.form');
        Route::post('/{inventory}/stock', [InventoryController::class, 'changeStock'])->name('stock');
    });

    // Halaman gabungan kategori + satuan
    Route::prefix('inventory-settings')->name('inventory-settings.')->group(function () {
        Route::get('/', [InventorySettingsController::class, 'index'])->name('index');

        // Kategori
        Route::prefix('category')->name('category.')->group(function () {
            Route::get('/create', [InventorySettingsController::class, 'categoryForm'])->name('create');
            Route::get('/{inventory_category}/edit', [InventorySettingsController::class, 'categoryForm'])->name('edit');
            Route::post('/', [InventorySettingsController::class, 'categoryStore'])->name('store');
            Route::patch('/{inventory_category}', [InventorySettingsController::class, 'categoryUpdate'])->name('update');
            Route::delete('/{inventory_category}', [InventorySettingsController::class, 'categoryDestroy'])->name('destroy');
        });

        // Satuan
        Route::prefix('unit')->name('unit.')->group(function () {
            Route::get('/create', [InventorySettingsController::class, 'unitForm'])->name('create');
            Route::get('/{inventory_unit}/edit', [InventorySettingsController::class, 'unitForm'])->name('edit');
            Route::post('/', [InventorySettingsController::class, 'unitStore'])->name('store');
            Route::patch('/{inventory_unit}', [InventorySettingsController::class, 'unitUpdate'])->name('update');
            Route::delete('/{inventory_unit}', [InventorySettingsController::class, 'unitDestroy'])->name('destroy');
        });
    });

    Route::prefix('stock-mutations')->name('stock-mutations.')->group(function () {
        Route::get('/', [StockMutationController::class, 'index'])->name('index');
        Route::get('/export', [StockMutationController::class, 'export'])->name('export');
        Route::get('/{stock_mutation}', [StockMutationController::class, 'show'])->name('show');
    });

    Route::prefix('purchase')->name('goods-receipt.')->group(function () {
        Route::get('/goods-receipt', [GoodsReceiptController::class, 'index'])->name('index');
        Route::get('/goods-receipt/export', [GoodsReceiptController::class, 'export'])->name('export');
        Route::get('/goods-receipt/create', [GoodsReceiptController::class, 'create'])->name('create');
        Route::post('/goods-receipt', [GoodsReceiptController::class, 'store'])->name('store');
        Route::get('/goods-receipt/{goodsReceipt}', [GoodsReceiptController::class, 'show'])->name('show');
    });

    Route::prefix('purchase')->name('purchase-order.')->group(function () {
        Route::get('/order', [PurchaseOrderController::class, 'index'])->name('index');
        Route::get('/order/export', [PurchaseOrderController::class, 'export'])->name('export');
        Route::get('/order/create', [PurchaseOrderController::class, 'create'])->name('create');
        Route::post('/order', [PurchaseOrderController::class, 'store'])->name('store');
        Route::get('/order/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
        Route::get('/order/{purchaseOrder}/edit',   [PurchaseOrderController::class, 'edit'])->name('edit');
        Route::put('/order/{purchaseOrder}',        [PurchaseOrderController::class, 'update'])->name('update');
        Route::post('/order/{purchaseOrder}/mark-ordered', [PurchaseOrderController::class, 'markOrdered'])->name('mark-ordered');
        Route::post('/order/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('cancel');
        Route::delete('/order/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('inventory')->name('stock-opname.')->group(function () {
        Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('index');
        Route::get('/stock-opname/export', [StockOpnameController::class, 'export'])->name('export');
        Route::get('/stock-opname/create', [StockOpnameController::class, 'create'])->name('create');
        Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('store');
        Route::get('/stock-opname/{stockOpname}', [StockOpnameController::class, 'show'])->name('show');
        Route::post('/stock-opname/{stockOpname}/approve', [StockOpnameController::class, 'approve'])->name('approve');
        Route::post('/stock-opname/{stockOpname}/cancel', [StockOpnameController::class, 'cancel'])->name('cancel');
    });

    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE
    |--------------------------------------------------------------------------
    |
    | Semua route Employee menggunakan permission:employee
    |
    */

    Route::prefix('employee')->name('employee.')->group(function () {
        Route::get('/', [StoreMemberController::class, 'index'])->name('index');
        Route::get('/create', [StoreMemberController::class, 'form'])->name('create');
        Route::get('/{employee}', [StoreMemberController::class, 'show'])->name('show');
        Route::get('/{employee}/edit', [StoreMemberController::class, 'form'])->name('edit');
        Route::post('/', [StoreMemberController::class, 'store'])->name('store');
        Route::put('/{employee}', [StoreMemberController::class, 'update'])->name('update');
        Route::delete('/{employee}', [StoreMemberController::class, 'destroy'])->name('destroy');
        Route::patch('/{employee}/activate', [StoreMemberController::class, 'activate'])->name('activate');
    });

    /*
    |--------------------------------------------------------------------------
    | CASHIER
    |--------------------------------------------------------------------------
    |
    | Semua route Cashier menggunakan permission:cashier
    |
    */

    Route::middleware(['permission:cashier'])->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Cashier
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'cashier',
            CashierController::class
        )->names('cashier');


        /*
        |--------------------------------------------------------------------------
        | Checkout
        |--------------------------------------------------------------------------
        */

        Route::post('/cashier/checkout', [
            CashierController::class,
            'checkout'
        ])
            ->middleware('throttle:checkout')
            ->name('cashier.checkout');


        /*
        |--------------------------------------------------------------------------
        | Member Search
        |--------------------------------------------------------------------------
        */

        Route::get('/cashier/member/search', [
            CashierController::class,
            'searchMember'
        ])->name('cashier.member.search');


        /*
        |--------------------------------------------------------------------------
        | Member Registration
        |--------------------------------------------------------------------------
        */

        Route::post('/cashier/member', [
            CashierController::class,
            'storeMember'
        ])->name('cashier.member.store');

        /*
        |--------------------------------------------------------------------------
        | Generate Qris
        |--------------------------------------------------------------------------
        */
        Route::post('/qris/dynamic', [
            StoreQrisController::class,
            'dynamic',
        ])->name('qris.dynamic');
    });

    /*
    |--------------------------------------------------------------------------
    | CASHIER SHIFT
    |--------------------------------------------------------------------------
    */

    Route::prefix('shift')->name('shift.')->group(function () {
        Route::get('/active',            [CashierShiftController::class, 'active'])->name('active');
        Route::post('/open',             [CashierShiftController::class, 'open'])->name('open');
        Route::post('/{shift}/close',    [CashierShiftController::class, 'close'])->name('close');
    });

    Route::prefix('cashier-shift')->name('cashier-shift.')->group(function () {
        Route::get('/', [CashierShiftController::class, 'index'])->name('index');
        Route::get('/export', [CashierShiftController::class, 'export'])->name('export');
        Route::get('/{shift}', [CashierShiftController::class, 'show'])->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | KELOLA MEJA
    |--------------------------------------------------------------------------
    */

    Route::prefix('dining')->name('dining.')->group(function () {
        Route::get('/', [DiningController::class, 'index'])->name('index');

        // Area
        Route::prefix('area')->name('area.')->group(function () {
            Route::get('/create', [DiningController::class, 'areaForm'])->name('create');
            Route::get('/{dining_area}/edit', [DiningController::class, 'areaForm'])->name('edit');
            Route::post('/', [DiningController::class, 'areaStore'])->name('store');
            Route::put('/{dining_area}', [DiningController::class, 'areaUpdate'])->name('update');
            Route::delete('/{dining_area}', [DiningController::class, 'areaDestroy'])->name('destroy');
        });

        // Meja
        Route::prefix('table')->name('table.')->group(function () {
            Route::get('/create', [DiningController::class, 'tableForm'])->name('create');
            Route::get('/{dining_table}/edit', [DiningController::class, 'tableForm'])->name('edit');
            Route::post('/', [DiningController::class, 'tableStore'])->name('store');
            Route::put('/{dining_table}', [DiningController::class, 'tableUpdate'])->name('update');
            Route::delete('/{dining_table}', [DiningController::class, 'tableDestroy'])->name('destroy');
            Route::patch('/{dining_table}/status', [DiningController::class, 'tableChangeStatus'])->name('status');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | ORDER
    |--------------------------------------------------------------------------
    */

    Route::prefix('order')->name('order.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');

        Route::get('/export', [OrderController::class, 'export'])->name('export');

        Route::get('/voids', [OrderVoidRefundController::class, 'voids'])->name('voids.index');
        Route::get('/refunds', [OrderVoidRefundController::class, 'refunds'])->name('refunds.index');

        Route::get('/voids/export', [OrderVoidRefundController::class, 'exportVoids'])->name('voids.export');
        Route::get('/refunds/export', [OrderVoidRefundController::class, 'exportRefunds'])->name('refunds.export');

        Route::get('/{order}', [OrderController::class, 'show'])->name('show');

        // Form partial untuk modal
        Route::get('/{order}/cancel-form', [OrderController::class, 'cancelForm'])->name('cancel.form');
        Route::get('/{order}/verify-form', [OrderController::class, 'verifyForm'])->name('verify.form');

        // Aksi
        Route::patch('/{order}/complete', [OrderController::class, 'complete'])->name('complete');
        Route::patch('/{order}/serve', [OrderController::class, 'serve'])->name('serve');
        Route::patch('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{order}/verify', [OrderController::class, 'verify'])->name('verify');
        Route::post('/{order}/refund/complete', [OrderController::class, 'completeRefund'])->name('refund.complete');
        Route::post('/{order}/refund/reject', [OrderController::class, 'rejectRefund'])->name('refund.reject');
    });

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */

    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
    });

    Route::prefix('promotion')->name('promotion.')->group(function () {
        Route::get('/', [PromotionController::class, 'index'])->name('index');
        Route::get('/create', [PromotionController::class, 'form'])->name('create');
        Route::get('/{promotion}/edit', [PromotionController::class, 'form'])->name('edit');
        Route::post('/', [PromotionController::class, 'store'])->name('store');
        Route::put('/{promotion}', [PromotionController::class, 'update'])->name('update');
        Route::delete('/{promotion}', [PromotionController::class, 'destroy'])->name('destroy');
    });
});


/*
|--------------------------------------------------------------------------
| PAGE MANAGEMENT - SUPERADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth.session',
    'superadmin',
])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/dashboard', [
            DashboardController::class,
            'superadmin'
        ])->name('dashboard.index');

        Route::get('/store', [
            StoreController::class,
            'superadmin'
        ])->name('store.index');

        Route::resource(
            'page',
            PageController::class
        )->names('page');

        Route::resource('user', UserController::class)
            ->except(['show', 'store', 'update']);

        Route::patch('/user/{user}/activate', [
            UserController::class,
            'activate'
        ])->name('user.activate');

        Route::get('/user/search-stores', [UserController::class, 'searchStores'])
            ->name('user.search-stores');

        // Kelola FAQ
        Route::resource('help/faqs', HelpFaqController::class)
            ->except(['show'])
            ->names('help.faqs');

        Route::patch(
            'help/faqs/{faq}/activate',
            [HelpFaqController::class, 'activate']
        )->name('help.faqs.activate');

        Route::resource('help/guides', HelpGuideController::class)
            ->except(['show'])
            ->names('help.guides');

        Route::patch(
            'help/guides/{type}/{id}/toggle',
            [HelpGuideController::class, 'toggle']
        )->name('help.guides.toggle');

        Route::get(
            'help/settings',
            [HelpSettingController::class, 'index']
        )->name('help.settings.index');

        Route::get(
            'help/settings/health',
            [HelpSettingController::class, 'health']
        )->name('help.settings.health');
    });
