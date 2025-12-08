<?php

namespace App\Http\Controllers;

use App\Models\Company;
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
        $query = Sale::with(['items.product', 'user', 'client', 'company']);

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
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        return view('sales.create', compact('products', 'clients', 'companies'));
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
            'company_id' => 'nullable|exists:companies,id',
        ]);

        DB::beginTransaction();
        try {
            // Get company if provided
            $company = null;
            if (!empty($validated['company_id'])) {
                $company = Company::findOrFail($validated['company_id']);
            }

            $totalAmount = 0;
            $items = [];

            // Validate stock and calculate totals with taxes
            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                if ($product->stock_quantity < $itemData['quantity']) {
                    throw new \Exception("Estoque insuficiente para o produto: {$product->name}. Disponível: {$product->stock_quantity}");
                }

                // Base value is the unit price (price without taxes)
                $baseValue = $itemData['unit_price'];
                
                // Get tax rates (product rates take precedence over company defaults)
                $icmsRate = $product->icms_rate ?? ($company ? $company->default_icms_rate : 0);
                $ipiRate = $product->ipi_rate ?? ($company ? $company->default_ipi_rate : 0);
                $pisRate = $product->pis_rate ?? ($company ? $company->default_pis_rate : 0);
                $cofinsRate = $product->cofins_rate ?? ($company ? $company->default_cofins_rate : 0);

                // Calculate tax amounts (based on base value)
                $icmsAmount = ($baseValue * $icmsRate) / 100;
                $ipiAmount = ($baseValue * $ipiRate) / 100;
                $pisAmount = ($baseValue * $pisRate) / 100;
                $cofinsAmount = ($baseValue * $cofinsRate) / 100;
                
                // Total taxes per unit
                $totalTaxesPerUnit = $icmsAmount + $ipiAmount + $pisAmount + $cofinsAmount;
                
                // Final unit price (base + taxes)
                $finalUnitPrice = $baseValue + $totalTaxesPerUnit;
                
                // Calculate subtotals
                $subtotalBase = $baseValue * $itemData['quantity'];
                $subtotalTaxes = $totalTaxesPerUnit * $itemData['quantity'];
                $subtotal = $finalUnitPrice * $itemData['quantity'];
                
                $totalAmount += $subtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $finalUnitPrice, // Price with taxes
                    'base_value' => $baseValue,
                    'subtotal' => $subtotal,
                    'taxes' => [
                        'icms_amount' => $icmsAmount * $itemData['quantity'],
                        'ipi_amount' => $ipiAmount * $itemData['quantity'],
                        'pis_amount' => $pisAmount * $itemData['quantity'],
                        'cofins_amount' => $cofinsAmount * $itemData['quantity'],
                        'total_taxes' => $subtotalTaxes,
                    ],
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
                'company_id' => $validated['company_id'] ?? null,
            ]);

            // Create sale items and update stock
            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'base_value' => $item['base_value'],
                    'icms_amount' => $item['taxes']['icms_amount'],
                    'ipi_amount' => $item['taxes']['ipi_amount'],
                    'pis_amount' => $item['taxes']['pis_amount'],
                    'cofins_amount' => $item['taxes']['cofins_amount'],
                    'total_taxes' => $item['taxes']['total_taxes'],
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
        $sale->load(['items.product', 'user', 'client', 'company']);
        return view('sales.show', compact('sale'));
    }
}
