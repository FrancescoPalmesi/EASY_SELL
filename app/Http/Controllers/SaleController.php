<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sale::with(['items.product', 'user', 'client']);

        if ($request->has('sale_number')) {
            $query->where('sale_number', 'like', "%{$request->sale_number}%");
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('stock_quantity', '>', 0)->orderBy('name')->get();
        $clients = \App\Models\Client::orderBy('name')->get();
        return view('sales.create', compact('products', 'clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,card,pix,transfer',
            'client_id' => 'nullable|exists:clients,id',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $items = [];

            // Validate stock and calculate totals
            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                if ($product->stock_quantity < $itemData['quantity']) {
                    throw new \Exception("Estoque insuficiente para o produto: {$product->name}. Disponível: {$product->stock_quantity}");
                }

                $subtotal = $itemData['quantity'] * $itemData['unit_price'];
                $totalAmount += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'subtotal' => $subtotal,
                ];
            }

            $discount = $validated['discount'] ?? 0;
            $finalAmount = $totalAmount - $discount;

            // Create sale
            $sale = Sale::create([
                'total_amount' => $totalAmount,
                'discount' => $discount,
                'final_amount' => $finalAmount,
                'payment_method' => $validated['payment_method'],
                'user_id' => auth()->check() ? auth()->id() : null,
                'client_id' => $validated['client_id'] ?? null,
            ]);

            // Create sale items and update stock
            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Update stock
                $item['product']->decrement('stock_quantity', $item['quantity']);

                // Create stock movement (exit)
                StockMovement::create([
                    'product_id' => $item['product']->id,
                    'type' => 'exit',
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'notes' => "Venda #{$sale->sale_number}",
                    'user_id' => auth()->check() ? auth()->id() : null,
                ]);
            }

            DB::commit();

            return redirect()->route('sales.show', $sale)->with('success', 'Venda realizada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'user', 'client']);
        return view('sales.show', compact('sale'));
    }
}
