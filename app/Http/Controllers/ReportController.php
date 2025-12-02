<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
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
}
