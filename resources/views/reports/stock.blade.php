<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Estoque</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .low-stock { background-color: #ffcccc; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Estoque</h1>
        <p>Data: {{ date('d/m/Y') }}</p>
    </div>

    <h2>Produtos com Estoque Baixo</h2>
    @if($lowStock->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Estoque Atual</th>
                <th>Mínimo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lowStock as $product)
            <tr class="low-stock">
                <td>{{ $product->name }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>{{ $product->min_stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Nenhum produto com estoque baixo.</p>
    @endif

    <h2 style="margin-top: 30px;">Todos os Produtos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Código de Barras</th>
                <th>Fornecedor</th>
                <th>Preço de Venda</th>
                <th>Estoque</th>
                <th>Mínimo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr class="{{ $product->isLowStock() ? 'low-stock' : '' }}">
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->barcode ?? '-' }}</td>
                <td>{{ $product->supplier->name ?? '-' }}</td>
                <td>R$ {{ number_format($product->selling_price, 2, ',', '.') }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>{{ $product->min_stock }}</td>
                <td>{{ $product->isLowStock() ? 'Baixo' : 'OK' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

