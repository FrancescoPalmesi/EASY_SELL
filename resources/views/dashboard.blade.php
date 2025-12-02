@extends('layouts.app')

@section('title', 'Dashboard - Easy Sell')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header fade-in">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4 fade-in">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="bi bi-box"></i>
            </div>
            <h3>{{ $stats['total_products'] }}</h3>
            <p>Total de Produtos</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h3>{{ $stats['low_stock_products'] }}</h3>
            <p>Produtos em Falta</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="bi bi-truck"></i>
            </div>
            <h3>{{ $stats['total_suppliers'] }}</h3>
            <p>Fornecedores</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="bi bi-cart-check"></i>
            </div>
            <h3>{{ $stats['total_sales_today'] }}</h3>
            <p>Vendas Hoje</p>
            <small class="text-muted">R$ {{ number_format($stats['total_revenue_today'], 2, ',', '.') }}</small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Low Stock Products -->
    <div class="col-lg-6 fade-in">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                <h5 class="mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Produtos com Estoque Baixo
                </h5>
            </div>
            <div class="card-body">
                @if($low_stock_products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th class="text-end">Estoque</th>
                                    <th class="text-end">Mínimo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($low_stock_products->take(5) as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-danger">{{ $product->stock_quantity }}</span>
                                    </td>
                                    <td class="text-end">{{ $product->min_stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($low_stock_products->count() > 5)
                        <div class="mt-3 text-center">
                            <small class="text-muted">E mais {{ $low_stock_products->count() - 5 }} produto(s)</small>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Nenhum produto com estoque baixo. Excelente!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Movements -->
    <div class="col-lg-6 fade-in">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    Movimentações Recentes
                </h5>
            </div>
            <div class="card-body">
                @if($recent_movements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Quantidade</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_movements->take(5) as $movement)
                                <tr>
                                    <td>
                                        <strong>{{ Str::limit($movement->product->name, 20) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $movement->type == 'entry' ? 'success' : 'danger' }}">
                                            {{ $movement->type == 'entry' ? 'Entrada' : 'Saída' }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ $movement->quantity }}</td>
                                    <td>
                                        <small class="text-muted">{{ $movement->created_at->format('d/m H:i') }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($recent_movements->count() > 5)
                        <div class="mt-3 text-center">
                            <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-outline-primary">
                                Ver todas
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Nenhuma movimentação recente.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Sales -->
<div class="row fade-in">
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h5 class="mb-0">
                    <i class="bi bi-cart-check me-2"></i>
                    Vendas Recentes
                </h5>
            </div>
            <div class="card-body">
                @if($recent_sales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Data</th>
                                    <th>Itens</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Desconto</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_sales->take(10) as $sale)
                                <tr>
                                    <td>
                                        <strong>#{{ $sale->sale_number }}</strong>
                                    </td>
                                    <td>
                                        <small>{{ $sale->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $sale->items->count() }} item(s)</span>
                                    </td>
                                    <td class="text-end">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</td>
                                    <td class="text-end">R$ {{ number_format($sale->discount, 2, ',', '.') }}</td>
                                    <td class="text-end">
                                        <strong>R$ {{ number_format($sale->final_amount, 2, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($recent_sales->count() > 10)
                        <div class="mt-3 text-center">
                            <a href="{{ route('sales.index') }}" class="btn btn-outline-primary">
                                Ver todas as vendas
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-4">Nenhuma venda realizada ainda.</p>
                        <a href="{{ route('sales.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Nova Venda
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .stat-card {
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush
@endsection
