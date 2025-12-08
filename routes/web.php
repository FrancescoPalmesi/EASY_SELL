<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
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

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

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
