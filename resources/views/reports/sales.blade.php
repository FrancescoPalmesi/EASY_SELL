<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Vendas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Vendas</h1>
        <p>Período: {{ request('date_from') ?? 'Início' }} até {{ request('date_to') ?? 'Hoje' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Data</th>
                <th>Itens</th>
                <th>Subtotal</th>
                <th>Desconto</th>
                <th>Total</th>
                <th>Pagamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->sale_number }}</td>
                <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $sale->items->count() }}</td>
                <td>R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($sale->discount, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($sale->final_amount, 2, ',', '.') }}</td>
                <td>{{ ucfirst($sale->payment_method) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="6" style="text-align: right;">Total Geral:</td>
                <td>R$ {{ number_format($total, 2, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

