<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Análise Comparativa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .comparison-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .comparison-table th, .comparison-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .comparison-table th { background-color: #6366f1; color: white; font-weight: bold; }
        .period-header { background-color: #f3f4f6; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .positive { color: #10b981; font-weight: bold; }
        .negative { color: #ef4444; font-weight: bold; }
        .section { margin: 25px 0; page-break-inside: avoid; }
        .section-title { background: #f3f4f6; padding: 10px; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Análise Comparativa de Períodos</h1>
        <p>Período 1: {{ \Carbon\Carbon::parse($period1From)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($period1To)->format('d/m/Y') }}</p>
        <p>Período 2: {{ \Carbon\Carbon::parse($period2From)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($period2To)->format('d/m/Y') }}</p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Comparativo de Métricas</div>
        <table class="comparison-table">
            <thead>
                <tr>
                    <th>Métrica</th>
                    <th class="text-right">Período 1</th>
                    <th class="text-right">Período 2</th>
                    <th class="text-right">Variação</th>
                    <th class="text-center">% Variação</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="period-header">Quantidade de Vendas</td>
                    <td class="text-right">{{ number_format($metrics1['sales_count'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($metrics2['sales_count'], 0, ',', '.') }}</td>
                    <td class="text-right {{ $variations['sales_count'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['sales_count'] >= 0 ? '+' : '' }}{{ number_format($metrics1['sales_count'] - $metrics2['sales_count'], 0, ',', '.') }}
                    </td>
                    <td class="text-center {{ $variations['sales_count'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['sales_count'] >= 0 ? '+' : '' }}{{ number_format($variations['sales_count'], 2, ',', '.') }}%
                    </td>
                </tr>
                <tr>
                    <td class="period-header">Receita Total</td>
                    <td class="text-right">R$ {{ number_format($metrics1['revenue'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($metrics2['revenue'], 2, ',', '.') }}</td>
                    <td class="text-right {{ $variations['revenue'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['revenue'] >= 0 ? '+' : '' }}R$ {{ number_format($metrics1['revenue'] - $metrics2['revenue'], 2, ',', '.') }}
                    </td>
                    <td class="text-center {{ $variations['revenue'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['revenue'] >= 0 ? '+' : '' }}{{ number_format($variations['revenue'], 2, ',', '.') }}%
                    </td>
                </tr>
                <tr>
                    <td class="period-header">Ticket Médio</td>
                    <td class="text-right">R$ {{ number_format($metrics1['avg_ticket'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($metrics2['avg_ticket'], 2, ',', '.') }}</td>
                    <td class="text-right {{ $variations['avg_ticket'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['avg_ticket'] >= 0 ? '+' : '' }}R$ {{ number_format($metrics1['avg_ticket'] - $metrics2['avg_ticket'], 2, ',', '.') }}
                    </td>
                    <td class="text-center {{ $variations['avg_ticket'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['avg_ticket'] >= 0 ? '+' : '' }}{{ number_format($variations['avg_ticket'], 2, ',', '.') }}%
                    </td>
                </tr>
                <tr>
                    <td class="period-header">Total de Itens Vendidos</td>
                    <td class="text-right">{{ number_format($metrics1['total_items'], 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($metrics2['total_items'], 0, ',', '.') }}</td>
                    <td class="text-right {{ $variations['total_items'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['total_items'] >= 0 ? '+' : '' }}{{ number_format($metrics1['total_items'] - $metrics2['total_items'], 0, ',', '.') }}
                    </td>
                    <td class="text-center {{ $variations['total_items'] >= 0 ? 'positive' : 'negative' }}">
                        {{ $variations['total_items'] >= 0 ? '+' : '' }}{{ number_format($variations['total_items'], 2, ',', '.') }}%
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Análise da Variação</div>
        <table class="comparison-table">
            <thead>
                <tr>
                    <th>Indicador</th>
                    <th class="text-center">Status</th>
                    <th>Interpretação</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Variação de Vendas</td>
                    <td class="text-center">
                        @if($variations['sales_count'] > 5)
                            <span class="positive">↑ Crescimento</span>
                        @elseif($variations['sales_count'] < -5)
                            <span class="negative">↓ Queda</span>
                        @else
                            <span>→ Estável</span>
                        @endif
                    </td>
                    <td>
                        @if($variations['sales_count'] > 5)
                            Crescimento significativo no volume de vendas
                        @elseif($variations['sales_count'] < -5)
                            Redução no volume de vendas - atenção necessária
                        @else
                            Volume de vendas estável entre os períodos
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Variação de Receita</td>
                    <td class="text-center">
                        @if($variations['revenue'] > 5)
                            <span class="positive">↑ Crescimento</span>
                        @elseif($variations['revenue'] < -5)
                            <span class="negative">↓ Queda</span>
                        @else
                            <span>→ Estável</span>
                        @endif
                    </td>
                    <td>
                        @if($variations['revenue'] > 5)
                            Aumento significativo na receita total
                        @elseif($variations['revenue'] < -5)
                            Redução na receita - revisar estratégias
                        @else
                            Receita mantém-se estável
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Variação do Ticket Médio</td>
                    <td class="text-center">
                        @if($variations['avg_ticket'] > 5)
                            <span class="positive">↑ Crescimento</span>
                        @elseif($variations['avg_ticket'] < -5)
                            <span class="negative">↓ Queda</span>
                        @else
                            <span>→ Estável</span>
                        @endif
                    </td>
                    <td>
                        @if($variations['avg_ticket'] > 5)
                            Clientes estão comprando mais por transação
                        @elseif($variations['avg_ticket'] < -5)
                            Redução no valor médio por venda
                        @else
                            Ticket médio mantém-se consistente
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
