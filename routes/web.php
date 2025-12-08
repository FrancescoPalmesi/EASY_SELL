<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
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

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products Routes
    Route::middleware(['permission:products'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
        Route::get('api/products/search-by-barcode', [ProductController::class, 'searchByBarcode'])->name('products.search-barcode');
        Route::get('api/products/search-by-name', [ProductController::class, 'searchByName'])->name('products.search-name');
    });

    // Suppliers Routes
    Route::middleware(['permission:suppliers'])->group(function () {
        Route::resource('suppliers', SupplierController::class);
    });

    // Companies Routes
    Route::middleware(['permission:companies'])->group(function () {
        Route::resource('companies', CompanyController::class);
    });

    // Clients Routes
    Route::middleware(['permission:clients'])->group(function () {
        Route::resource('clients', ClientController::class);
    });

    // Stock Movements Routes
    Route::middleware(['permission:stock'])->group(function () {
        Route::resource('stock-movements', StockMovementController::class)->except(['edit', 'update', 'destroy']);
    });

    // Sales Routes
    Route::middleware(['permission:sales'])->group(function () {
        Route::resource('sales', SaleController::class)->except(['edit', 'update', 'destroy']);
    });

    // Reports Routes
    Route::middleware(['permission:reports'])->group(function () {
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('sales', [ReportController::class, 'sales'])->name('sales');
            Route::get('stock', [ReportController::class, 'stock'])->name('stock');
            Route::get('movements', [ReportController::class, 'movements'])->name('movements');
            Route::get('products', [ReportController::class, 'products'])->name('products');
        });
    });

    // Users Routes (only for users with permission)
    Route::middleware(['permission:users'])->group(function () {
        Route::resource('users', UserController::class);
    });
});

// Products Routes
Route::resource('products', ProductController::class);
Route::get('products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
Route::get('api/products/search-by-barcode', [ProductController::class, 'searchByBarcode'])->name('products.search-barcode');
Route::get('api/products/search-by-name', [ProductController::class, 'searchByName'])->name('products.search-name');

// Suppliers Routes
Route::resource('suppliers', SupplierController::class);

// Companies Routes
Route::resource('companies', CompanyController::class);

// Clients Routes
Route::resource('clients', ClientController::class);

// Stock Movements Routes
Route::resource('stock-movements', StockMovementController::class)->except(['edit', 'update', 'destroy']);

// Sales Routes
Route::resource('sales', SaleController::class)->except(['edit', 'update', 'destroy']);

// Reports Routes
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('sales', [ReportController::class, 'sales'])->name('sales');
    Route::get('stock', [ReportController::class, 'stock'])->name('stock');
    Route::get('movements', [ReportController::class, 'movements'])->name('movements');
    Route::get('products', [ReportController::class, 'products'])->name('products');
});
