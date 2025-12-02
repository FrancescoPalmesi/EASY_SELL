@extends('layouts.app')

@section('title', 'Detalhes da Movimentação - Easy Sell')
@section('page-title', 'Detalhes da Movimentação')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>
                <i class="bi bi-{{ $stockMovement->type == 'entry' ? 'arrow-down-circle' : 'arrow-up-circle' }} me-2"></i>
                Movimentação #{{ $stockMovement->id }}
            </h1>
            <p class="text-muted mb-0">Detalhes da movimentação de estoque</p>
        </div>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, {{ $stockMovement->type == 'entry' ? '#10b981' : '#ef4444' }} 0%, {{ $stockMovement->type == 'entry' ? '#059669' : '#dc2626' }} 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações da Movimentação
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Data e Hora</strong>
                        <span class="fs-5">{{ $stockMovement->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Tipo</strong>
                        <span class="badge bg-{{ $stockMovement->type == 'entry' ? 'success' : 'danger' }} px-3 py-2 fs-6">
                            {{ $stockMovement->type == 'entry' ? 'Entrada' : 'Saída' }}
                        </span>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <strong class="text-muted d-block mb-1">Produto</strong>
                        <span class="fs-5">{{ $stockMovement->product->name }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong class="text-muted d-block mb-1">Quantidade</strong>
                        <span class="fs-5">{{ $stockMovement->quantity }}</span>
                    </div>
                    @if($stockMovement->unit_price)
                    <div class="col-md-4">
                        <strong class="text-muted d-block mb-1">Preço Unitário</strong>
                        <span class="fs-5">R$ {{ number_format($stockMovement->unit_price, 2, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($stockMovement->supplier)
                    <div class="col-md-4">
                        <strong class="text-muted d-block mb-1">Fornecedor</strong>
                        <span class="fs-5">{{ $stockMovement->supplier->name }}</span>
                    </div>
                    @endif
                </div>

                @if($stockMovement->user)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <strong class="text-muted d-block mb-1">Usuário</strong>
                        <span>{{ $stockMovement->user->name }}</span>
                    </div>
                </div>
                @endif

                @if($stockMovement->notes)
                <hr>
                <div class="row">
                    <div class="col-12">
                        <strong class="text-muted d-block mb-2">Observações</strong>
                        <p class="mb-0">{{ $stockMovement->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-box-seam me-2"></i>
                    Estoque do Produto
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-3">
                        <small class="text-muted d-block">Estoque Atual</small>
                        <h2 class="mb-0">{{ $stockMovement->product->stock_quantity }}</h2>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Estoque Mínimo</small>
                        <p class="mb-0">{{ $stockMovement->product->min_stock }}</p>
                    </div>
                    <hr>
                    <a href="{{ route('products.show', $stockMovement->product) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-box me-1"></i>Ver Produto
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
