<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Análise de Clientes</title>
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
        <h1>Análise de Clientes</h1>
        <p>Período: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Top 20 Clientes</div>
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th class="text-center">Compras</th>
                    <th class="text-right">Total Gasto</th>
                    <th class="text-right">Ticket Médio</th>
                    <th class="text-center">Última Compra</th>
                    <th class="text-center">Dias sem Comprar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topCustomers as $stat)
                <tr>
                    <td>{{ $stat['client']->name }}</td>
                    <td class="text-center">{{ $stat['purchases'] }}</td>
                    <td class="text-right">R$ {{ number_format($stat['total_spent'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($stat['avg_ticket'], 2, ',', '.') }}</td>
                    <td class="text-center">{{ $stat['last_purchase']->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $stat['days_since_last'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Segmentação de Clientes</div>
        <table>
            <thead>
                <tr>
                    <th>Segmento</th>
                    <th class="text-center">Quantidade</th>
                    <th class="text-right">Receita Total</th>
                    <th class="text-right">Receita Média</th>
                </tr>
            </thead>
            <tbody>
                @foreach($segments as $segmentName => $segmentClients)
                <tr>
                    <td><strong>{{ $segmentName }}</strong></td>
                    <td class="text-center">{{ $segmentClients->count() }}</td>
                    <td class="text-right">R$ {{ number_format($segmentClients->sum('total_spent'), 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($segmentClients->count() > 0 ? $segmentClients->sum('total_spent') / $segmentClients->count() : 0, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($inactiveCustomers->count() > 0)
    <div class="section">
        <div class="section-title">Clientes Inativos (sem compras há mais de 60 dias)</div>
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th class="text-center">Compras Totais</th>
                    <th class="text-right">Total Gasto</th>
                    <th class="text-center">Última Compra</th>
                    <th class="text-center">Dias sem Comprar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inactiveCustomers->take(30) as $stat)
                <tr>
                    <td>{{ $stat['client']->name }}</td>
                    <td class="text-center">{{ $stat['purchases'] }}</td>
                    <td class="text-right">R$ {{ number_format($stat['total_spent'], 2, ',', '.') }}</td>
                    <td class="text-center">{{ $stat['last_purchase']->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $stat['days_since_last'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</body>
</html>
