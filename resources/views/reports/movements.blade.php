<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Movimentações</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .entry { background-color: #ccffcc; }
        .exit { background-color: #ffcccc; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Movimentações de Estoque</h1>
        <p>Período: {{ request('date_from') ?? 'Início' }} até {{ request('date_to') ?? 'Hoje' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Preço Unit.</th>
                <th>Fornecedor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $movement)
            <tr class="{{ $movement->type == 'entry' ? 'entry' : 'exit' }}">
                <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $movement->product->name }}</td>
                <td>{{ $movement->type == 'entry' ? 'Entrada' : 'Saída' }}</td>
                <td>{{ $movement->quantity }}</td>
                <td>R$ {{ number_format($movement->unit_price ?? 0, 2, ',', '.') }}</td>
                <td>{{ $movement->supplier->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

