<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Análise Fiscal</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .metrics { display: table; width: 100%; margin: 20px 0; }
        .metric-box { display: table-cell; width: 20%; padding: 15px; text-align: center; border: 1px solid #ddd; background: #f9f9f9; }
        .metric-box strong { display: block; font-size: 18px; color: #6366f1; margin-bottom: 5px; }
        .metric-box span { color: #666; font-size: 10px; }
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
        <h1>Análise Fiscal e Tributária</h1>
        <p>Período: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="metrics">
        <div class="metric-box">
            <strong>R$ {{ number_format($totalICMS, 2, ',', '.') }}</strong>
            <span>Total ICMS</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalIPI, 2, ',', '.') }}</strong>
            <span>Total IPI</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalPIS, 2, ',', '.') }}</strong>
            <span>Total PIS</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalCOFINS, 2, ',', '.') }}</strong>
            <span>Total COFINS</span>
        </div>
        <div class="metric-box">
            <strong>R$ {{ number_format($totalTaxes, 2, ',', '.') }}</strong>
            <span>Total de Impostos</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Resumo Tributário</div>
        <table>
            <thead>
                <tr>
                    <th>Imposto</th>
                    <th class="text-right">Valor</th>
                    <th class="text-center">% do Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>ICMS</strong></td>
                    <td class="text-right">R$ {{ number_format($totalICMS, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $totalTaxes > 0 ? number_format(($totalICMS / $totalTaxes) * 100, 2, ',', '.') : 0 }}%</td>
                </tr>
                <tr>
                    <td><strong>IPI</strong></td>
                    <td class="text-right">R$ {{ number_format($totalIPI, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $totalTaxes > 0 ? number_format(($totalIPI / $totalTaxes) * 100, 2, ',', '.') : 0 }}%</td>
                </tr>
                <tr>
                    <td><strong>PIS</strong></td>
                    <td class="text-right">R$ {{ number_format($totalPIS, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $totalTaxes > 0 ? number_format(($totalPIS / $totalTaxes) * 100, 2, ',', '.') : 0 }}%</td>
                </tr>
                <tr>
                    <td><strong>COFINS</strong></td>
                    <td class="text-right">R$ {{ number_format($totalCOFINS, 2, ',', '.') }}</td>
                    <td class="text-center">{{ $totalTaxes > 0 ? number_format(($totalCOFINS / $totalTaxes) * 100, 2, ',', '.') : 0 }}%</td>
                </tr>
                <tr style="background: #f3f4f6;">
                    <td><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>R$ {{ number_format($totalTaxes, 2, ',', '.') }}</strong></td>
                    <td class="text-center"><strong>100%</strong></td>
                </tr>
            </tbody>
        </table>
        <p style="margin-top: 10px;">
            <strong>Receita Total:</strong> R$ {{ number_format($totalRevenue, 2, ',', '.') }}<br>
            <strong>% de Impostos sobre Receita:</strong> {{ number_format($taxPercentage, 2, ',', '.') }}%
        </p>
    </div>

    @if($taxByCompany->count() > 0)
    <div class="section">
        <div class="section-title">Impostos por Empresa</div>
        <table>
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th class="text-right">ICMS</th>
                    <th class="text-right">IPI</th>
                    <th class="text-right">PIS</th>
                    <th class="text-right">COFINS</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($taxByCompany as $company)
                <tr>
                    <td>{{ $company['company'] }}</td>
                    <td class="text-right">R$ {{ number_format($company['icms'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($company['ipi'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($company['pis'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($company['cofins'], 2, ',', '.') }}</td>
                    <td class="text-right"><strong>R$ {{ number_format($company['total'], 2, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($taxByNCM->count() > 0)
    <div class="section">
        <div class="section-title">Top 20 Impostos por NCM</div>
        <table>
            <thead>
                <tr>
                    <th>NCM</th>
                    <th class="text-right">ICMS</th>
                    <th class="text-right">IPI</th>
                    <th class="text-right">PIS</th>
                    <th class="text-right">COFINS</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($taxByNCM as $ncm)
                <tr>
                    <td>{{ $ncm['ncm'] }}</td>
                    <td class="text-right">R$ {{ number_format($ncm['icms'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($ncm['ipi'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($ncm['pis'], 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($ncm['cofins'], 2, ',', '.') }}</td>
                    <td class="text-right"><strong>R$ {{ number_format($ncm['total'], 2, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</body>
</html>
