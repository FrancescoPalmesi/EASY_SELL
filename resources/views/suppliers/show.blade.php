@extends('layouts.app')

@section('title', 'Detalhes do Fornecedor - Easy Sell')
@section('page-title', 'Detalhes do Fornecedor')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-truck me-2"></i>{{ $supplier->name }}</h1>
            <p class="text-muted mb-0">Informações e histórico do fornecedor</p>
        </div>
        <div>
            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Editar
            </a>
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informações</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Nome:</strong><br>
                    {{ $supplier->name }}
                </div>
                @if($supplier->document)
                <div class="mb-3">
                    <strong>Documento:</strong><br>
                    {{ $supplier->document }}
                </div>
                @endif
                @if($supplier->email)
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    {{ $supplier->email }}
                </div>
                @endif
                @if($supplier->phone)
                <div class="mb-3">
                    <strong>Telefone:</strong><br>
                    {{ $supplier->phone }}
                </div>
                @endif
                @if($supplier->address)
                <div class="mb-3">
                    <strong>Endereço:</strong><br>
                    {{ $supplier->address }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-box me-2"></i>Produtos
                    <span class="badge bg-secondary ms-2">{{ $supplier->products->count() }} produto(s)</span>
                </h5>
            </div>
            <div class="card-body">
                @if($supplier->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th class="text-end">Preço de Venda</th>
                                    <th class="text-center">Estoque</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supplier->products as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                    </td>
                                    <td class="text-end">
                                        R$ {{ number_format($product->selling_price, 2, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $product->isLowStock() ? 'danger' : 'success' }}">
                                            {{ $product->stock_quantity }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Nenhum produto cadastrado para este fornecedor.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-left-right me-2"></i>Movimentações
                    <span class="badge bg-secondary ms-2">{{ $supplier->stockMovements->count() }} movimentação(ões)</span>
                </h5>
            </div>
            <div class="card-body">
                @if($supplier->stockMovements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Produto</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supplier->stockMovements->take(10) as $movement)
                                <tr>
                                    <td>{{ $movement->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $movement->product->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $movement->type == 'entry' ? 'success' : 'danger' }}">
                                            {{ $movement->type == 'entry' ? 'Entrada' : 'Saída' }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ $movement->quantity }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($supplier->stockMovements->count() > 10)
                        <div class="mt-3 text-center">
                            <a href="{{ route('stock-movements.index', ['supplier_id' => $supplier->id]) }}" class="btn btn-sm btn-outline-primary">
                                Ver todas as movimentações
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Nenhuma movimentação registrada para este fornecedor.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
