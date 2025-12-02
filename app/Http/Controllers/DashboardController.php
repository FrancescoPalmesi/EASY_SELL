<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'low_stock_products' => Product::whereRaw('stock_quantity <= min_stock')->count(),
            'total_suppliers' => Supplier::count(),
            'total_sales_today' => Sale::whereDate('created_at', today())->count(),
            'total_revenue_today' => Sale::whereDate('created_at', today())->sum('final_amount'),
            'total_revenue_month' => Sale::whereMonth('created_at', now()->month)->sum('final_amount'),
        ];

        $recent_movements = StockMovement::with(['product', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $low_stock_products = Product::whereRaw('stock_quantity <= min_stock')
            ->orderBy('stock_quantity', 'asc')
            ->limit(10)
            ->get();

        $recent_sales = Sale::with(['items.product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact('stats', 'recent_movements', 'low_stock_products', 'recent_sales'));
    }
}
