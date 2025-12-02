@extends('layouts.app')

@section('title', 'Detalhes do Produto - Easy Sell')
@section('page-title', 'Detalhes do Produto')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-box me-2"></i>{{ $product->name }}</h1>
            <p class="text-muted mb-0">Informações completas do produto</p>
        </div>
        <div>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Editar
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informações do Produto</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Nome</strong>
                        <span class="fs-5">{{ $product->name }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Código de Barras</strong>
                        <span>{{ $product->barcode ?? '-' }}</span>
                        @if($product->barcode)
                            <br>
                            <a href="{{ route('products.barcode', $product) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1">
                                <i class="bi bi-upc me-1"></i>Ver Código
                            </a>
                        @endif
                    </div>
                </div>
                @if($product->sku)
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">SKU</strong>
                        <span>{{ $product->sku }}</span>
                    </div>
                </div>
                @endif
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Preço de Custo</strong>
                        <span class="fs-5">R$ {{ number_format($product->cost_price, 2, ',', '.') }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Preço de Venda</strong>
                        <span class="fs-5 text-success">R$ {{ number_format($product->selling_price, 2, ',', '.') }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong class="text-muted d-block mb-1">Estoque Atual</strong>
                        <span class="badge bg-{{ $product->isLowStock() ? 'danger' : 'success' }} px-3 py-2 fs-6">
                            {{ $product->stock_quantity }}
                        </span>
                    </div>
                    <div class="col-md-4">
                        <strong class="text-muted d-block mb-1">Estoque Mínimo</strong>
                        <span>{{ $product->min_stock }}</span>
                    </div>
                    <div class="col-md-4">
                        <strong class="text-muted d-block mb-1">Unidade</strong>
                        <span>{{ $product->unit }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Fornecedor</strong>
                        <span>{{ $product->supplier->name ?? '-' }}</span>
                    </div>
                </div>
                @if($product->description)
                <hr>
                <div class="row">
                    <div class="col-12">
                        <strong class="text-muted d-block mb-2">Descrição</strong>
                        <p class="mb-0">{{ $product->description }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-left-right me-2"></i>Histórico de Movimentações
                </h5>
            </div>
            <div class="card-body">
                @if($product->stockMovements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Quantidade</th>
                                    <th class="text-end">Preço</th>
                                    <th>Fornecedor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->stockMovements->take(10) as $movement)
                                <tr>
                                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $movement->type == 'entry' ? 'success' : 'danger' }}">
                                            {{ $movement->type == 'entry' ? 'Entrada' : 'Saída' }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ $movement->quantity }}</td>
                                    <td class="text-end">
                                        @if($movement->unit_price)
                                            R$ {{ number_format($movement->unit_price, 2, ',', '.') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $movement->supplier->name ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($product->stockMovements->count() > 10)
                        <div class="mt-3 text-center">
                            <a href="{{ route('stock-movements.index', ['product_id' => $product->id]) }}" class="btn btn-sm btn-outline-primary">
                                Ver todas as movimentações
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Nenhuma movimentação registrada para este produto.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-box-seam me-2"></i>Status do Estoque</h6>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <div class="stat-card {{ $product->isLowStock() ? 'warning' : 'success' }}">
                        <div class="stat-icon">
                            <i class="bi bi-box"></i>
                        </div>
                        <h3>{{ $product->stock_quantity }}</h3>
                        <p>Unidades em Estoque</p>
                    </div>
                </div>
                @if($product->isLowStock())
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Atenção!</strong> Estoque abaixo do mínimo recomendado.
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Estoque em níveis adequados.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
