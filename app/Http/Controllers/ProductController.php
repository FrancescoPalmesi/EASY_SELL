<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('supplier');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->paginate(15);

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('products.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'barcode' => 'nullable|string|unique:products,barcode',
            'sku' => 'nullable|string|unique:products,sku',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'unit' => 'required|string|max:10',
            // Brazilian tax fields
            'ncm' => 'nullable|string|max:8',
            'cfop' => 'nullable|string|max:4',
            'cest' => 'nullable|string|max:7',
            'icms_rate' => 'nullable|numeric|min:0|max:100',
            'ipi_rate' => 'nullable|numeric|min:0|max:100',
            'pis_rate' => 'nullable|numeric|min:0|max:100',
            'cofins_rate' => 'nullable|numeric|min:0|max:100',
            'tax_origin' => 'nullable|integer|min:0|max:8',
            'icms_cst' => 'nullable|string|max:3',
            'icms_csosn' => 'nullable|string|max:3',
            'ipi_cst' => 'nullable|string|max:2',
            'pis_cst' => 'nullable|string|max:2',
            'cofins_cst' => 'nullable|string|max:2',
        ]);

        // Generate barcode if not provided
        if (empty($validated['barcode'])) {
            $validated['barcode'] = 'BC-' . str_pad(Product::max('id') + 1, 8, '0', STR_PAD_LEFT);
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['supplier', 'stockMovements.supplier', 'stockMovements.user']);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('products.edit', compact('product', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'barcode' => 'nullable|string|unique:products,barcode,' . $product->id,
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'unit' => 'required|string|max:10',
            // Brazilian tax fields
            'ncm' => 'nullable|string|max:8',
            'cfop' => 'nullable|string|max:4',
            'cest' => 'nullable|string|max:7',
            'icms_rate' => 'nullable|numeric|min:0|max:100',
            'ipi_rate' => 'nullable|numeric|min:0|max:100',
            'pis_rate' => 'nullable|numeric|min:0|max:100',
            'cofins_rate' => 'nullable|numeric|min:0|max:100',
            'tax_origin' => 'nullable|integer|min:0|max:8',
            'icms_cst' => 'nullable|string|max:3',
            'icms_csosn' => 'nullable|string|max:3',
            'ipi_cst' => 'nullable|string|max:2',
            'pis_cst' => 'nullable|string|max:2',
            'cofins_cst' => 'nullable|string|max:2',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produto excluído com sucesso!');
    }

    /**
     * Generate barcode image
     */
    public function barcode(Product $product)
    {
        if (!$product->barcode) {
            abort(404, 'Produto não possui código de barras');
        }

        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);

        return response($barcode)->header('Content-type', 'image/png');
    }

    /**
     * Search product by barcode (API endpoint for POS)
     */
    public function searchByBarcode(Request $request)
    {
        $barcode = $request->input('barcode');
        $product = Product::where('barcode', $barcode)->first();

        if (!$product) {
            return response()->json(['error' => 'Produto não encontrado'], 404);
        }

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'barcode' => $product->barcode,
            'selling_price' => $product->selling_price,
            'stock_quantity' => $product->stock_quantity,
        ]);
    }

    /**
     * Search products by name (API endpoint for POS)
     */
    public function searchByName(Request $request)
    {
        $name = $request->input('name');
        
        if (!$name || strlen($name) < 2) {
            return response()->json(['error' => 'Digite pelo menos 2 caracteres'], 400);
        }

        $products = Product::where('stock_quantity', '>', 0)
            ->where(function($query) use ($name) {
                $query->where('name', 'like', "%{$name}%")
                      ->orWhere('barcode', 'like', "%{$name}%")
                      ->orWhere('sku', 'like', "%{$name}%");
            })
            ->limit(10)
            ->get();

        return response()->json($products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'barcode' => $product->barcode,
                'selling_price' => $product->selling_price,
                'stock_quantity' => $product->stock_quantity,
            ];
        }));
    }
}
