<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function (App\Repositories\ProductRepository $products) {
    return view('welcome', [
        'appName' => \App\Models\Setting::getValue('app_name', 'Stockify'),
        'warehouseName' => \App\Models\Setting::getValue('warehouse_name', 'Gudang Pusat'),
        'warehouseAddress' => \App\Models\Setting::getValue('address', ''),
        'warehouseContact' => \App\Models\Setting::getValue('contact', ''),
        'appInfo' => \App\Models\Setting::getValue('app_info', 'Sistem manajemen stok barang untuk pencatatan masuk, keluar, dan stock opname gudang.'),
        'productCount' => \App\Models\Product::query()->count(),
        'categoryCount' => \App\Models\Category::query()->count(),
        'supplierCount' => \App\Models\Supplier::query()->count(),
        'transactionCount' => \App\Models\StockTransaction::query()->count(),
        'previewProducts' => $products->allWithStock()->take(5),
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('/produk/export', [ProductController::class, 'export'])
        ->middleware('role:admin,manajer_gudang')
        ->name('products.export');

    Route::middleware('role:admin,manajer_gudang')->group(function () {
        Route::get('/produk/tambah', [ProductController::class, 'create'])->name('products.create');
        Route::post('/produk', [ProductController::class, 'store'])->name('products.store');
        Route::post('/produk/import', [ProductController::class, 'import'])->name('products.import');
        Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/produk/{product}', [ProductController::class, 'update'])->name('products.update');
    });

    Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');

    Route::delete('/produk/{product}', [ProductController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('products.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::post('/supplier', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    });

    Route::get('/supplier', [SupplierController::class, 'index'])
        ->middleware('role:admin,manajer_gudang')
        ->name('suppliers.index');

    Route::get('/stok', [StockController::class, 'index'])->name('stock.index');
    Route::post('/stok', [StockController::class, 'store'])->name('stock.store');
    Route::patch('/stok/{transaction}/konfirmasi', [StockController::class, 'confirm'])->name('stock.confirm');
    Route::patch('/stok/{transaction}/batalkan', [StockController::class, 'cancel'])->name('stock.cancel');

    Route::middleware('role:admin,manajer_gudang')->group(function () {
        Route::get('/stok/opname', [StockController::class, 'opname'])->name('stock.opname');
        Route::post('/stok/opname', [StockController::class, 'storeOpname'])->name('stock.opname.store');
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    });
});
