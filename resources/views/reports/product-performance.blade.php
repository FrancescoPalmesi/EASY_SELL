<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Performance de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #6366f1; color: white; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .section { margin: 25px 0; page-break-inside: avoid; }
        .section-title { background: #f3f4f6; padding: 10px; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Performance de Produtos</h1>
        <p>Período: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Top 20 Produtos Mais Vendidos</div>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th class="text-center">Quantidade</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                    <th class="text-right">Preço Médio</th>
                    <th class="text-right">Base</th>
                    <th class="text-right">Impostos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $stat)
                <tr>
                    <td>{{ $stat['product']->name }}</td>
                    <td class="text-center">{{ number_format($stat['quantity'], 0, ',', '.') }}</td>
                    <td class="text-center">{{ $stat['sales_count'] }}</td>
                    <td class="text-right">R$ {{ number_format($stat['revenue'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($stat['avg_price'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($stat['base_value'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($stat['taxes'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($productsBySupplier->count() > 0)
    <div class="section">
        <div class="section-title">Performance por Fornecedor</div>
        <table>
            <thead>
                <tr>
                    <th>Fornecedor</th>
                    <th class="text-center">Produtos</th>
                    <th class="text-center">Quantidade Vendida</th>
                    <th class="text-right">Receita Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productsBySupplier as $supplier)
                <tr>
                    <td>{{ $supplier['supplier'] }}</td>
                    <td class="text-center">{{ $supplier['products'] }}</td>
                    <td class="text-center">{{ number_format($supplier['total_quantity'], 0, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($supplier['total_revenue'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($lowPerformance->count() > 0)
    <div class="section">
        <div class="section-title">Produtos com Baixa Performance (menos de 5 unidades vendidas)</div>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th class="text-center">Quantidade</th>
                    <th class="text-right">Receita</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowPerformance->take(20) as $stat)
                <tr>
                    <td>{{ $stat['product']->name }}</td>
                    <td class="text-center">{{ number_format($stat['quantity'], 0, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($stat['revenue'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</body>
</html>
