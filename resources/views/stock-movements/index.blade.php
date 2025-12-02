@extends('layouts.app')

@section('title', 'Movimentações de Estoque - Easy Sell')
@section('page-title', 'Movimentações de Estoque')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-arrow-left-right me-2"></i>Movimentações de Estoque</h1>
            <p class="text-muted mb-0">Histórico de entradas e saídas de produtos</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('stock-movements.create', ['type' => 'entry']) }}" class="btn btn-success">
                <i class="bi bi-arrow-down-circle me-2"></i>Nova Entrada
            </a>
            <a href="{{ route('stock-movements.create', ['type' => 'exit']) }}" class="btn btn-danger">
                <i class="bi bi-arrow-up-circle me-2"></i>Nova Saída
            </a>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('stock-movements.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="type" class="form-label fw-semibold">Tipo</label>
                <select name="type" id="type" class="form-select">
                    <option value="">Todas</option>
                    <option value="entry" {{ request('type') == 'entry' ? 'selected' : '' }}>Entradas</option>
                    <option value="exit" {{ request('type') == 'exit' ? 'selected' : '' }}>Saídas</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="product_id" class="form-label fw-semibold">Produto</label>
                <select name="product_id" id="product_id" class="form-select">
                    <option value="">Todos os produtos</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label fw-semibold">Data Inicial</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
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

<!-- Movements Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Histórico de Movimentações
            <span class="badge bg-secondary ms-2">{{ $movements->total() }} registro(s)</span>
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Produto</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-end">Quantidade</th>
                        <th class="text-end">Preço Unit.</th>
                        <th>Fornecedor</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td>
                            <small>{{ $movement->created_at->format('d/m/Y') }}</small><br>
                            <small class="text-muted">{{ $movement->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <strong>{{ $movement->product->name }}</strong>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $movement->type == 'entry' ? 'success' : 'danger' }} px-3 py-2">
                                {{ $movement->type == 'entry' ? 'Entrada' : 'Saída' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <strong>{{ $movement->quantity }}</strong>
                        </td>
                        <td class="text-end">
                            @if($movement->unit_price)
                                R$ {{ number_format($movement->unit_price, 2, ',', '.') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <small>{{ $movement->supplier->name ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('stock-movements.show', $movement) }}" 
                               class="btn btn-sm btn-outline-info" title="Ver detalhes">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">Nenhuma movimentação encontrada.</p>
                            <a href="{{ route('stock-movements.create', ['type' => 'entry']) }}" class="btn btn-primary mt-3">
                                <i class="bi bi-plus-circle me-2"></i>Registrar Primeira Movimentação
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $movements->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
