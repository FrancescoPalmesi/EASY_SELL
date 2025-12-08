<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports index page
     */
    public function index()
    {
        return view('reports.index');
    }

    public function sales(Request $request)
    {
        $query = Sale::with(['items.product', 'user']);

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->orderBy('created_at', 'desc')->get();
        $total = $sales->sum('final_amount');

        $pdf = Pdf::loadView('reports.sales', compact('sales', 'total'));
        return $pdf->download('relatorio-vendas-' . date('Y-m-d') . '.pdf');
    }

    public function stock()
    {
        $products = Product::with('supplier')->orderBy('name')->get();
        $lowStock = $products->filter(fn($p) => $p->isLowStock());

        $pdf = Pdf::loadView('reports.stock', compact('products', 'lowStock'));
        return $pdf->download('relatorio-estoque-' . date('Y-m-d') . '.pdf');
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier', 'user']);

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('reports.movements', compact('movements'));
        return $pdf->download('relatorio-movimentacoes-' . date('Y-m-d') . '.pdf');
    }

    public function products()
    {
        $products = Product::with('supplier')->orderBy('name')->get();

        $pdf = Pdf::loadView('reports.products', compact('products'));
        return $pdf->download('relatorio-produtos-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Advanced Sales Performance Report
     */
    public function salesPerformance(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(30)->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');

        $sales = Sale::with(['items.product', 'client', 'user', 'company'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->get();

        // Calculate metrics
        $totalSales = $sales->count();
        $totalRevenue = $sales->sum('final_amount');
        $totalDiscounts = $sales->sum('discount');
        $avgTicket = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        // Sales by payment method
        $salesByPayment = $sales->groupBy('payment_method')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total' => $group->sum('final_amount'),
                'percentage' => 0
            ];
        });

        // Sales by day
        $salesByDay = $sales->groupBy(function ($sale) {
            return $sale->created_at->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->created_at->format('d/m/Y'),
                'count' => $group->count(),
                'total' => $group->sum('final_amount')
            ];
        })->sortBy('date');

        // Top sellers
        $topSellers = $sales->groupBy('user_id')->map(function ($group, $userId) {
            $user = $group->first()->user;
            return [
                'name' => $user ? $user->name : 'Não identificado',
                'sales' => $group->count(),
                'revenue' => $group->sum('final_amount')
            ];
        })->sortByDesc('revenue')->take(10);

        // Sales by company
        $salesByCompany = $sales->whereNotNull('company_id')->groupBy('company_id')->map(function ($group) {
            $company = $group->first()->company;
            return [
                'name' => $company ? $company->name : 'Não identificado',
                'sales' => $group->count(),
                'revenue' => $group->sum('final_amount')
            ];
        })->sortByDesc('revenue');

        $pdf = Pdf::loadView('reports.sales-performance', compact(
            'sales', 'totalSales', 'totalRevenue', 'totalDiscounts', 'avgTicket',
            'salesByPayment', 'salesByDay', 'topSellers', 'salesByCompany', 'dateFrom', 'dateTo'
        ));
        return $pdf->download('relatorio-performance-vendas-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Product Performance Report
     */
    public function productPerformance(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(30)->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');

        // Get products sold in the period
        $saleItems = SaleItem::with(['product', 'sale'])
            ->whereHas('sale', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            })
            ->get();

        // Group by product
        $productStats = $saleItems->groupBy('product_id')->map(function ($items, $productId) {
            $product = $items->first()->product;
            $totalQuantity = $items->sum('quantity');
            $totalRevenue = $items->sum('subtotal');
            $totalBase = $items->sum('base_value') * $items->sum('quantity');
            $totalTaxes = $items->sum('total_taxes');
            
            return [
                'product' => $product,
                'quantity' => $totalQuantity,
                'revenue' => $totalRevenue,
                'base_value' => $totalBase,
                'taxes' => $totalTaxes,
                'avg_price' => $totalQuantity > 0 ? $totalRevenue / $totalQuantity : 0,
                'sales_count' => $items->groupBy('sale_id')->count()
            ];
        })->sortByDesc('revenue');

        // Top selling products
        $topProducts = $productStats->take(20);

        // Low performance products (sold less than 5 units)
        $lowPerformance = $productStats->filter(function ($stat) {
            return $stat['quantity'] < 5;
        });

        // Products by category (supplier)
        $productsBySupplier = $productStats->groupBy(function ($stat) {
            return $stat['product']->supplier_id ?? 0;
        })->map(function ($group, $supplierId) {
            $supplier = $group->first()['product']->supplier;
            return [
                'supplier' => $supplier ? $supplier->name : 'Sem fornecedor',
                'products' => $group->count(),
                'total_revenue' => $group->sum('revenue'),
                'total_quantity' => $group->sum('quantity')
            ];
        })->sortByDesc('total_revenue');

        $pdf = Pdf::loadView('reports.product-performance', compact(
            'productStats', 'topProducts', 'lowPerformance', 'productsBySupplier', 'dateFrom', 'dateTo'
        ));
        return $pdf->download('relatorio-performance-produtos-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Customer Analysis Report
     */
    public function customerAnalysis(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(90)->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');

        $sales = Sale::with(['client', 'items'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->whereNotNull('client_id')
            ->get();

        // Group by client
        $clientStats = $sales->groupBy('client_id')->map(function ($clientSales, $clientId) {
            $client = $clientSales->first()->client;
            $totalPurchases = $clientSales->count();
            $totalSpent = $clientSales->sum('final_amount');
            $avgTicket = $totalPurchases > 0 ? $totalSpent / $totalPurchases : 0;
            $lastPurchase = $clientSales->sortByDesc('created_at')->first()->created_at;

            return [
                'client' => $client,
                'purchases' => $totalPurchases,
                'total_spent' => $totalSpent,
                'avg_ticket' => $avgTicket,
                'last_purchase' => $lastPurchase,
                'days_since_last' => now()->diffInDays($lastPurchase)
            ];
        })->sortByDesc('total_spent');

        // Top customers
        $topCustomers = $clientStats->take(20);

        // Customer segments
        $segments = [
            'VIP' => $clientStats->filter(fn($c) => $c['total_spent'] >= 10000),
            'Regular' => $clientStats->filter(fn($c) => $c['total_spent'] >= 1000 && $c['total_spent'] < 10000),
            'Occasional' => $clientStats->filter(fn($c) => $c['total_spent'] < 1000)
        ];

        // Inactive customers (no purchase in last 60 days)
        $inactiveCustomers = $clientStats->filter(fn($c) => $c['days_since_last'] > 60);

        $pdf = Pdf::loadView('reports.customer-analysis', compact(
            'clientStats', 'topCustomers', 'segments', 'inactiveCustomers', 'dateFrom', 'dateTo'
        ));
        return $pdf->download('relatorio-analise-clientes-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Financial Analysis Report
     */
    public function financial(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');

        $sales = Sale::with(['items'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->get();

        // Financial metrics
        $totalRevenue = $sales->sum('final_amount');
        $totalBase = $sales->sum(function ($sale) {
            return $sale->items->sum(function ($item) {
                return ($item->base_value ?? $item->unit_price) * $item->quantity;
            });
        });
        $totalTaxes = $sales->sum(function ($sale) {
            return $sale->items->sum('total_taxes') ?? 0;
        });
        $totalDiscounts = $sales->sum('discount');
        $grossProfit = $totalRevenue - $totalTaxes - $totalDiscounts;

        // Revenue by day
        $revenueByDay = $sales->groupBy(function ($sale) {
            return $sale->created_at->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->created_at->format('d/m/Y'),
                'revenue' => $group->sum('final_amount'),
                'count' => $group->count()
            ];
        })->sortBy('date');

        // Payment method analysis
        $paymentAnalysis = $sales->groupBy('payment_method')->map(function ($group) use ($totalRevenue) {
            $total = $group->sum('final_amount');
            return [
                'method' => ucfirst($group->first()->payment_method),
                'count' => $group->count(),
                'total' => $total,
                'percentage' => $totalRevenue > 0 ? ($total / $totalRevenue) * 100 : 0
            ];
        });

        // Monthly comparison (if period spans multiple months)
        $monthlyComparison = $sales->groupBy(function ($sale) {
            return $sale->created_at->format('Y-m');
        })->map(function ($group) {
            return [
                'month' => $group->first()->created_at->format('m/Y'),
                'revenue' => $group->sum('final_amount'),
                'sales' => $group->count()
            ];
        });

        $pdf = Pdf::loadView('reports.financial', compact(
            'totalRevenue', 'totalBase', 'totalTaxes', 'totalDiscounts', 'grossProfit',
            'revenueByDay', 'paymentAnalysis', 'monthlyComparison', 'dateFrom', 'dateTo'
        ));
        return $pdf->download('relatorio-analise-financeira-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Tax Analysis Report
     */
    public function taxAnalysis(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');

        $sales = Sale::with(['items.product', 'company'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->get();

        // Tax totals
        $totalICMS = $sales->sum(function ($sale) {
            return $sale->items->sum('icms_amount') ?? 0;
        });
        $totalIPI = $sales->sum(function ($sale) {
            return $sale->items->sum('ipi_amount') ?? 0;
        });
        $totalPIS = $sales->sum(function ($sale) {
            return $sale->items->sum('pis_amount') ?? 0;
        });
        $totalCOFINS = $sales->sum(function ($sale) {
            return $sale->items->sum('cofins_amount') ?? 0;
        });
        $totalTaxes = $totalICMS + $totalIPI + $totalPIS + $totalCOFINS;

        // Tax by company
        $taxByCompany = $sales->whereNotNull('company_id')->groupBy('company_id')->map(function ($group) {
            $company = $group->first()->company;
            return [
                'company' => $company ? $company->name : 'Não identificado',
                'icms' => $group->sum(function ($sale) {
                    return $sale->items->sum('icms_amount') ?? 0;
                }),
                'ipi' => $group->sum(function ($sale) {
                    return $sale->items->sum('ipi_amount') ?? 0;
                }),
                'pis' => $group->sum(function ($sale) {
                    return $sale->items->sum('pis_amount') ?? 0;
                }),
                'cofins' => $group->sum(function ($sale) {
                    return $sale->items->sum('cofins_amount') ?? 0;
                }),
                'total' => $group->sum(function ($sale) {
                    return $sale->items->sum('total_taxes') ?? 0;
                })
            ];
        });

        // Tax by product category (NCM)
        $taxByNCM = $sales->flatMap->items->groupBy(function ($item) {
            return $item->product->ncm ?? 'Sem NCM';
        })->map(function ($items, $ncm) {
            return [
                'ncm' => $ncm,
                'icms' => $items->sum('icms_amount') ?? 0,
                'ipi' => $items->sum('ipi_amount') ?? 0,
                'pis' => $items->sum('pis_amount') ?? 0,
                'cofins' => $items->sum('cofins_amount') ?? 0,
                'total' => $items->sum('total_taxes') ?? 0
            ];
        })->sortByDesc('total')->take(20);

        $totalRevenue = $sales->sum('final_amount');
        $taxPercentage = $totalRevenue > 0 ? ($totalTaxes / $totalRevenue) * 100 : 0;

        $pdf = Pdf::loadView('reports.tax-analysis', compact(
            'totalICMS', 'totalIPI', 'totalPIS', 'totalCOFINS', 'totalTaxes',
            'taxByCompany', 'taxByNCM', 'taxPercentage', 'totalRevenue', 'dateFrom', 'dateTo'
        ));
        return $pdf->download('relatorio-analise-fiscal-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Comparative Period Report
     */
    public function comparative(Request $request)
    {
        $period1From = $request->period1_from ?? now()->subDays(30)->format('Y-m-d');
        $period1To = $request->period1_to ?? now()->format('Y-m-d');
        $period2From = $request->period2_from ?? now()->subDays(60)->format('Y-m-d');
        $period2To = $request->period2_to ?? now()->subDays(30)->format('Y-m-d');

        // Period 1
        $sales1 = Sale::with(['items'])
            ->whereBetween('created_at', [$period1From . ' 00:00:00', $period1To . ' 23:59:59'])
            ->get();
        
        // Period 2
        $sales2 = Sale::with(['items'])
            ->whereBetween('created_at', [$period2From . ' 00:00:00', $period2To . ' 23:59:59'])
            ->get();

        // Calculate metrics for both periods
        $metrics1 = [
            'sales_count' => $sales1->count(),
            'revenue' => $sales1->sum('final_amount'),
            'avg_ticket' => $sales1->count() > 0 ? $sales1->sum('final_amount') / $sales1->count() : 0,
            'total_items' => $sales1->sum(function ($sale) {
                return $sale->items->sum('quantity');
            })
        ];

        $metrics2 = [
            'sales_count' => $sales2->count(),
            'revenue' => $sales2->sum('final_amount'),
            'avg_ticket' => $sales2->count() > 0 ? $sales2->sum('final_amount') / $sales2->count() : 0,
            'total_items' => $sales2->sum(function ($sale) {
                return $sale->items->sum('quantity');
            })
        ];

        // Calculate variations
        $variations = [
            'sales_count' => $metrics2['sales_count'] > 0 
                ? (($metrics1['sales_count'] - $metrics2['sales_count']) / $metrics2['sales_count']) * 100 
                : 0,
            'revenue' => $metrics2['revenue'] > 0 
                ? (($metrics1['revenue'] - $metrics2['revenue']) / $metrics2['revenue']) * 100 
                : 0,
            'avg_ticket' => $metrics2['avg_ticket'] > 0 
                ? (($metrics1['avg_ticket'] - $metrics2['avg_ticket']) / $metrics2['avg_ticket']) * 100 
                : 0,
            'total_items' => $metrics2['total_items'] > 0 
                ? (($metrics1['total_items'] - $metrics2['total_items']) / $metrics2['total_items']) * 100 
                : 0,
        ];

        $pdf = Pdf::loadView('reports.comparative', compact(
            'metrics1', 'metrics2', 'variations', 
            'period1From', 'period1To', 'period2From', 'period2To'
        ));
        return $pdf->download('relatorio-comparativo-' . date('Y-m-d') . '.pdf');
    }
}
