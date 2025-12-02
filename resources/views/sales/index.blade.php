@extends('layouts.app')

@section('title', 'Vendas - Easy Sell')
@section('page-title', 'Vendas')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-cart-check me-2"></i>Vendas</h1>
            <p class="text-muted mb-0">Histórico de todas as vendas realizadas</p>
        </div>
        <a href="{{ route('sales.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Nova Venda
        </a>
    </div>
</div>

<!-- Filters Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('sales.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="sale_number" class="form-label fw-semibold">Número da Venda</label>
                <input type="text" name="sale_number" id="sale_number" class="form-control" 
                       placeholder="Ex: VEN-000001" value="{{ request('sale_number') }}">
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label fw-semibold">Data Inicial</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label fw-semibold">Data Final</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-filter me-2"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Sales Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Lista de Vendas
            <span class="badge bg-secondary ms-2">{{ $sales->total() }} venda(s)</span>
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th class="text-center">Itens</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Desconto</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Pagamento</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td>
                            <strong>#{{ $sale->sale_number }}</strong>
                        </td>
                        <td>
                            <small>{{ $sale->created_at->format('d/m/Y') }}</small><br>
                            <small class="text-muted">{{ $sale->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <small>{{ $sale->client->name ?? 'Não identificado' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $sale->items->count() }} item(s)</span>
                        </td>
                        <td class="text-end">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                        <td class="text-end">
                            @if($sale->discount > 0)
                                <span class="text-danger">- R$ {{ number_format($sale->discount, 2, ',', '.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <strong class="text-success">R$ {{ number_format($sale->final_amount, 2, ',', '.') }}</strong>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info">
                                {{ ucfirst($sale->payment_method) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('sales.show', $sale) }}" 
                               class="btn btn-sm btn-outline-primary" title="Ver detalhes">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">
                                @if(request('sale_number') || request('date_from') || request('date_to'))
                                    Nenhuma venda encontrada com os filtros aplicados.
                                @else
                                    Nenhuma venda realizada ainda.
                                @endif
                            </p>
                            @if(!request('sale_number') && !request('date_from') && !request('date_to'))
                                <a href="{{ route('sales.create') }}" class="btn btn-success mt-3">
                                    <i class="bi bi-plus-circle me-2"></i>Realizar Primeira Venda
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sales->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $sales->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
