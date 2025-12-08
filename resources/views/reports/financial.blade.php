<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Análise Financeira</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .metrics { display: table; width: 100%; margin: 20px 0; }
        .metric-box { display: table-cell; width: 20%; padding: 15px; text-align: center; border: 1px solid #ddd; background: #f9f9f9; }
        .metric-box strong { display: block; font-size: 18px; color: #6366f1; margin-bottom: 5px; }
        .metric-box span { color: #666; font-size: 10px; }
        .metric-box.positive strong { color: #10b981; }
        .metric-box.negative strong { color: #ef4444; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #6366f1; color: white; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .section { margin: 25px 0; page-break-inside: avoid; }
        .section-title { background: #f3f4f6; padding: 10px; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Análise Financeira</h1>
        <p>Período: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="metrics">
        <div class="metric-box">
            <strong>R$ {{ number_format($totalRevenue, 2, ',', '.') }}</strong>
            <span>Receita Total</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalBase, 2, ',', '.') }}</strong>
            <span>Base (sem impostos)</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalTaxes, 2, ',', '.') }}</strong>
            <span>Total de Impostos</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalDiscounts, 2, ',', '.') }}</strong>
            <span>Total de Descontos</span>
        </div>
        <div class="metric-box {{ $grossProfit >= 0 ? 'positive' : 'negative' }}">
            <strong>R$ {{ number_format($grossProfit, 2, ',', '.') }}</strong>
            <span>Lucro Bruto</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Receita por Dia</div>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                </tr>
            </thead>
            <tbody>
                @foreach($revenueByDay as $day)
                <tr>
                    <td>{{ $day['date'] }}</td>
                    <td class="text-center">{{ $day['count'] }}</td>
                    <td class="text-right">R$ {{ number_format($day['revenue'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Análise por Forma de Pagamento</div>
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
                @foreach($paymentAnalysis as $payment)
                <tr>
                    <td>{{ $payment['method'] }}</td>
                    <td class="text-center">{{ $payment['count'] }}</td>
                    <td class="text-right">R$ {{ number_format($payment['total'], 2, ',', '.') }}</td>
                    <td class="text-center">{{ number_format($payment['percentage'], 2, ',', '.') }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($monthlyComparison->count() > 1)
    <div class="section">
        <div class="section-title">Comparativo Mensal</div>
        <table>
            <thead>
                <tr>
                    <th>Mês</th>
                    <th class="text-center">Vendas</th>
                    <th class="text-right">Receita</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthlyComparison as $month)
                <tr>
                    <td>{{ $month['month'] }}</td>
                    <td class="text-center">{{ $month['sales'] }}</td>
                    <td class="text-right">R$ {{ number_format($month['revenue'], 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Resumo Financeiro</div>
        <table>
            <tbody>
                <tr>
                    <td><strong>Receita Total</strong></td>
                    <td class="text-right"><strong>R$ {{ number_format($totalRevenue, 2, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>(-) Impostos</td>
                    <td class="text-right">R$ {{ number_format($totalTaxes, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>(-) Descontos</td>
                    <td class="text-right">R$ {{ number_format($totalDiscounts, 2, ',', '.') }}</td>
                </tr>
                <tr style="background: #f3f4f6;">
                    <td><strong>Lucro Bruto</strong></td>
                    <td class="text-right"><strong>R$ {{ number_format($grossProfit, 2, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>Margem Bruta</td>
                    <td class="text-right">{{ $totalRevenue > 0 ? number_format(($grossProfit / $totalRevenue) * 100, 2, ',', '.') : 0 }}%</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
