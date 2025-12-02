@extends('layouts.app')

@section('title', 'Nova Movimentação - Easy Sell')
@section('page-title', 'Nova {{ $type == "entry" ? "Entrada" : "Saída" }}')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>
                <i class="bi bi-{{ $type == 'entry' ? 'arrow-down-circle' : 'arrow-up-circle' }} me-2"></i>
                Nova {{ $type == 'entry' ? 'Entrada' : 'Saída' }}
            </h1>
            <p class="text-muted mb-0">Registre uma movimentação de estoque</p>
        </div>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, {{ $type == 'entry' ? '#10b981' : '#ef4444' }} 0%, {{ $type == 'entry' ? '#059669' : '#dc2626' }} 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-{{ $type == 'entry' ? 'box-arrow-in-down' : 'box-arrow-up' }} me-2"></i>
                    {{ $type == 'entry' ? 'Entrada' : 'Saída' }} de Estoque
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('stock-movements.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">
                    
                    <div class="mb-4">
                        <label for="product_id" class="form-label fw-semibold">Produto <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg @error('product_id') is-invalid @enderror" 
                                id="product_id" name="product_id" required>
                            <option value="">Selecione um produto</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}
                                        data-stock="{{ $product->stock_quantity }}">
                                    {{ $product->name }} 
                                    <span class="text-muted">(Estoque: {{ $product->stock_quantity }})</span>
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="quantity" class="form-label fw-semibold">Quantidade <span class="text-danger">*</span></label>
                        <input type="number" class="form-control form-control-lg @error('quantity') is-invalid @enderror" 
                               id="quantity" name="quantity" value="{{ old('quantity') }}" 
                               min="1" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($type == 'exit')
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Estoque disponível: <span id="available-stock">-</span>
                            </small>
                        @endif
                    </div>

                    @if($type == 'entry')
                    <div class="mb-4">
                        <label for="supplier_id" class="form-label fw-semibold">Fornecedor</label>
                        <select class="form-select @error('supplier_id') is-invalid @enderror" 
                                id="supplier_id" name="supplier_id">
                            <option value="">Selecione um fornecedor</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="unit_price" class="form-label fw-semibold">Preço Unitário</label>
                        <div class="input-group">
                            <span class="input-group-text">R$</span>
                            <input type="number" step="0.01" class="form-control @error('unit_price') is-invalid @enderror" 
                                   id="unit_price" name="unit_price" value="{{ old('unit_price') }}" min="0">
                            @error('unit_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold">Observações</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3"
                                  placeholder="Adicione observações sobre esta movimentação...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-{{ $type == 'entry' ? 'success' : 'danger' }}">
                            <i class="bi bi-save me-2"></i>
                            Registrar {{ $type == 'entry' ? 'Entrada' : 'Saída' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações
                </h6>
            </div>
            <div class="card-body">
                @if($type == 'entry')
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-box-arrow-in-down me-2"></i>
                        <strong>Entrada:</strong> Adicione produtos ao estoque.
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>O estoque será incrementado automaticamente</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Você pode informar o fornecedor e preço</small>
                        </li>
                    </ul>
                @else
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-box-arrow-up me-2"></i>
                        <strong>Saída:</strong> Remova produtos do estoque.
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                            <small>O estoque será decrementado</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Certifique-se de que há estoque suficiente</small>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>

@if($type == 'exit')
@push('scripts')
<script>
    $('#product_id').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const stock = selectedOption.data('stock') || 0;
        $('#available-stock').text(stock);
        
        // Update max quantity
        $('#quantity').attr('max', stock);
    });
    
    // Trigger on load if product is already selected
    if ($('#product_id').val()) {
        $('#product_id').trigger('change');
    }
</script>
@endpush
@endif
@endsection
