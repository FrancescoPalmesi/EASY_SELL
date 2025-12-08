<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Performance de Vendas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .metrics { display: table; width: 100%; margin: 20px 0; }
        .metric-box { display: table-cell; width: 25%; padding: 15px; text-align: center; border: 1px solid #ddd; background: #f9f9f9; }
        .metric-box strong { display: block; font-size: 18px; color: #6366f1; margin-bottom: 5px; }
        .metric-box span { color: #666; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #6366f1; color: white; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .positive { color: #10b981; }
        .negative { color: #ef4444; }
        .section { margin: 25px 0; page-break-inside: avoid; }
        .section-title { background: #f3f4f6; padding: 10px; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Performance de Vendas</h1>
        <p>Período: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="metrics">
        <div class="metric-box">
            <strong>{{ number_format($totalSales, 0, ',', '.') }}</strong>
            <span>Total de Vendas</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalRevenue, 2, ',', '.') }}</strong>
            <span>Receita Total</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($avgTicket, 2, ',', '.') }}</strong>
            <span>Ticket Médio</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalDiscounts, 2, ',', '.') }}</strong>
            <span>Total de Descontos</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Vendas por Forma de Pagamento</div>
        <table>
            <thead>
                <tr>
                    <th>Forma de Pagamento</th>
                    <th class="text-center">Quantidade</th>
                    <th class="text-right">Valor Total</th>
                    <th class="text-center">% do Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalForPercentage = $salesByPayment->sum('total');
                @endphp
                @foreach($salesByPayment as $method => $data)
                <tr>
                    <td>{{ ucfirst($method) }}</td>
                    <td class="text-center">{{ $data['count'] }}</td>
                    <td class="text-right">R$ {{ number_format($data['total'], 2, ',', '.') }}</td>
                    <td class="text-center">{{ $totalForPercentage > 0 ? number_format(($data['total'] / $totalForPercentage) * 100, 2, ',', '.') : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($topSellers->count() > 0)
    <div class="section">
        <div class="section-title">Top 10 Vendedores</div>
        <table>
            <thead>
                <tr>
                    <th>Vendedor</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                    <th class="text-right">Ticket Médio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topSellers as $seller)
                <tr>
                    <td>{{ $seller['name'] }}</td>
                    <td class="text-center">{{ $seller['sales'] }}</td>
                    <td class="text-right">R$ {{ number_format($seller['revenue'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($seller['sales'] > 0 ? $seller['revenue'] / $seller['sales'] : 0, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($salesByCompany->count() > 0)
    <div class="section">
        <div class="section-title">Vendas por Empresa</div>
        <table>
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesByCompany as $company)
                <tr>
                    <td>{{ $company['name'] }}</td>
                    <td class="text-center">{{ $company['sales'] }}</td>
                    <td class="text-right">R$ {{ number_format($company['revenue'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($salesByDay->count() > 0)
    <div class="section">
        <div class="section-title">Vendas por Dia</div>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesByDay as $day)
                <tr>
                    <td>{{ $day['date'] }}</td>
                    <td class="text-center">{{ $day['count'] }}</td>
                    <td class="text-right">R$ {{ number_format($day['total'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</body>
</html>
