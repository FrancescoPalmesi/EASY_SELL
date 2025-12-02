@extends('layouts.app')

@section('title', 'Produtos - Easy Sell')
@section('page-title', 'Produtos')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-box me-2"></i>Produtos</h1>
            <p class="text-muted mb-0">Gerencie seu catálogo de produtos</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Produto
        </a>
    </div>
</div>

<!-- Search Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}" class="row g-3">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Buscar por nome, código de barras ou SKU..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Lista de Produtos
            @if(request('search'))
                <span class="badge bg-secondary ms-2">{{ $products->total() }} resultado(s)</span>
            @else
                <span class="badge bg-secondary ms-2">{{ $products->total() }} produto(s)</span>
            @endif
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>Código de Barras</th>
                        <th>Fornecedor</th>
                        <th class="text-end">Preço de Venda</th>
                        <th class="text-center">Estoque</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <span class="badge bg-light text-dark">#{{ $product->id }}</span>
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                        </td>
                        <td>
                            @if($product->barcode)
                                <small class="text-muted d-block">{{ Str::limit($product->barcode, 15) }}</small>
                                <a href="{{ route('products.barcode', $product) }}" target="_blank" 
                                   class="btn btn-sm btn-outline-secondary mt-1">
                                    <i class="bi bi-upc"></i> Ver
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <small>{{ $product->supplier->name ?? '-' }}</small>
                        </td>
                        <td class="text-end">
                            <strong>R$ {{ number_format($product->selling_price, 2, ',', '.') }}</strong>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $product->isLowStock() ? 'danger' : 'success' }} px-3 py-2">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($product->isLowStock())
                                <span class="badge bg-warning">Baixo Estoque</span>
                            @else
                                <span class="badge bg-success">OK</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('products.show', $product) }}" 
                                   class="btn btn-sm btn-outline-info" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">
                                @if(request('search'))
                                    Nenhum produto encontrado com "{{ request('search') }}"
                                @else
                                    Nenhum produto cadastrado ainda.
                                @endif
                            </p>
                            @if(!request('search'))
                                <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Primeiro Produto
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
