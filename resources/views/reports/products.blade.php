<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Produtos</h1>
        <p>Data: {{ date('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Código de Barras</th>
                <th>SKU</th>
                <th>Fornecedor</th>
                <th>Preço de Custo</th>
                <th>Preço de Venda</th>
                <th>Estoque</th>
                <th>Mínimo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->barcode ?? '-' }}</td>
                <td>{{ $product->sku ?? '-' }}</td>
                <td>{{ $product->supplier->name ?? '-' }}</td>
                <td>R$ {{ number_format($product->cost_price, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($product->selling_price, 2, ',', '.') }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>{{ $product->min_stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

