@extends('layouts.app')

@section('title', 'Editar Produto - Easy Sell')
@section('page-title', 'Editar Produto')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-pencil me-2"></i>Editar Produto</h1>
            <p class="text-muted mb-0">Atualize as informações do produto</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informações Básicas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">Nome do Produto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $product->name) }}" 
                               placeholder="Digite o nome do produto" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Descrição</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3"
                                  placeholder="Descrição detalhada do produto">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="barcode" class="form-label fw-semibold">Código de Barras</label>
                            <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                                   id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}"
                                   placeholder="Ex: 7891234567890">
                            @error('barcode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="sku" class="form-label fw-semibold">SKU</label>
                            <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                   id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
                                   placeholder="Código SKU do produto">
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-currency-dollar me-2"></i>Preços</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="cost_price" class="form-label fw-semibold">Preço de Custo <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" step="0.01" class="form-control @error('cost_price') is-invalid @enderror" 
                                               id="cost_price" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" 
                                               min="0" required>
                                        @error('cost_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="selling_price" class="form-label fw-semibold">Preço de Venda <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" step="0.01" class="form-control @error('selling_price') is-invalid @enderror" 
                                               id="selling_price" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" 
                                               min="0" required>
                                        @error('selling_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-box-seam me-2"></i>Estoque</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="stock_quantity" class="form-label fw-semibold">Quantidade em Estoque <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                           id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" 
                                           min="0" required>
                                    @error('stock_quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="min_stock" class="form-label fw-semibold">Estoque Mínimo <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('min_stock') is-invalid @enderror" 
                                           id="min_stock" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" 
                                           min="0" required>
                                    @error('min_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="unit" class="form-label fw-semibold">Unidade de Medida <span class="text-danger">*</span></label>
                            <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit" required>
                                <option value="UN" {{ old('unit', $product->unit) == 'UN' ? 'selected' : '' }}>UN - Unidade</option>
                                <option value="KG" {{ old('unit', $product->unit) == 'KG' ? 'selected' : '' }}>KG - Quilograma</option>
                                <option value="LT" {{ old('unit', $product->unit) == 'LT' ? 'selected' : '' }}>LT - Litro</option>
                                <option value="MT" {{ old('unit', $product->unit) == 'MT' ? 'selected' : '' }}>MT - Metro</option>
                                <option value="CX" {{ old('unit', $product->unit) == 'CX' ? 'selected' : '' }}>CX - Caixa</option>
                            </select>
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="supplier_id" class="form-label fw-semibold">Fornecedor</label>
                            <select class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id">
                                <option value="">Selecione um fornecedor</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-receipt me-2"></i>Informações Fiscais Brasileiras</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="ncm" class="form-label fw-semibold">
                                        NCM 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="NCM - Nomenclatura Comum do Mercosul: Código de 8 dígitos que identifica a natureza e características do produto para fins fiscais e estatísticos."></i>
                                    </label>
                                    <input type="text" class="form-control @error('ncm') is-invalid @enderror" 
                                           id="ncm" name="ncm" value="{{ old('ncm', $product->ncm) }}"
                                           placeholder="Ex: 12345678" maxlength="8">
                                    @error('ncm')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="cfop" class="form-label fw-semibold">
                                        CFOP 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="CFOP - Código Fiscal de Operações e Prestações: Código de 4 dígitos que identifica a natureza da circulação da mercadoria (entrada/saída, dentro/fora do estado, etc.)."></i>
                                    </label>
                                    <input type="text" class="form-control @error('cfop') is-invalid @enderror" 
                                           id="cfop" name="cfop" value="{{ old('cfop', $product->cfop) }}"
                                           placeholder="Ex: 5102" maxlength="4">
                                    @error('cfop')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="cest" class="form-label fw-semibold">
                                        CEST 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="CEST - Código Especificador da Substituição Tributária: Código de 7 dígitos usado para produtos sujeitos à substituição tributária do ICMS."></i>
                                    </label>
                                    <input type="text" class="form-control @error('cest') is-invalid @enderror" 
                                           id="cest" name="cest" value="{{ old('cest', $product->cest) }}"
                                           placeholder="Ex: 1234567" maxlength="7">
                                    @error('cest')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label for="icms_rate" class="form-label fw-semibold">
                                        ICMS (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="ICMS - Imposto sobre Circulação de Mercadorias e Serviços: Imposto estadual calculado sobre o valor da mercadoria. Taxa varia por estado e tipo de produto (geralmente entre 7% e 18%)."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('icms_rate') is-invalid @enderror" 
                                           id="icms_rate" name="icms_rate" value="{{ old('icms_rate', $product->icms_rate ?? 0) }}"
                                           min="0" max="100">
                                    @error('icms_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="ipi_rate" class="form-label fw-semibold">
                                        IPI (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="IPI - Imposto sobre Produtos Industrializados: Imposto federal aplicado sobre produtos industrializados. Taxa varia conforme o produto (geralmente entre 0% e 15%)."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('ipi_rate') is-invalid @enderror" 
                                           id="ipi_rate" name="ipi_rate" value="{{ old('ipi_rate', $product->ipi_rate ?? 0) }}"
                                           min="0" max="100">
                                    @error('ipi_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="pis_rate" class="form-label fw-semibold">
                                        PIS (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="PIS - Programa de Integração Social: Contribuição social federal calculada sobre o faturamento. Taxa geralmente de 0,65% ou 1,65% dependendo do regime tributário."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('pis_rate') is-invalid @enderror" 
                                           id="pis_rate" name="pis_rate" value="{{ old('pis_rate', $product->pis_rate ?? 0) }}"
                                           min="0" max="100">
                                    @error('pis_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="cofins_rate" class="form-label fw-semibold">
                                        COFINS (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="COFINS - Contribuição para o Financiamento da Seguridade Social: Contribuição social federal sobre o faturamento. Taxa geralmente de 3% ou 7,6% dependendo do regime tributário."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('cofins_rate') is-invalid @enderror" 
                                           id="cofins_rate" name="cofins_rate" value="{{ old('cofins_rate', $product->cofins_rate ?? 0) }}"
                                           min="0" max="100">
                                    @error('cofins_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label for="tax_origin" class="form-label fw-semibold">
                                        Origem 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="Origem da Mercadoria: Identifica se o produto é nacional ou estrangeiro. 0 = Nacional, 1-8 = Estrangeira ou Nacional com conteúdo de importação. Essencial para cálculo correto do ICMS."></i>
                                    </label>
                                    <select class="form-select @error('tax_origin') is-invalid @enderror" id="tax_origin" name="tax_origin">
                                        <option value="0" {{ old('tax_origin', $product->tax_origin ?? 0) == 0 ? 'selected' : '' }}>0 - Nacional</option>
                                        <option value="1" {{ old('tax_origin', $product->tax_origin ?? 0) == 1 ? 'selected' : '' }}>1 - Estrangeira (Importação direta)</option>
                                        <option value="2" {{ old('tax_origin', $product->tax_origin ?? 0) == 2 ? 'selected' : '' }}>2 - Estrangeira (Adquirida no mercado interno)</option>
                                        <option value="3" {{ old('tax_origin', $product->tax_origin ?? 0) == 3 ? 'selected' : '' }}>3 - Nacional (Mercadoria ou bem com Conteúdo de Importação)</option>
                                        <option value="4" {{ old('tax_origin', $product->tax_origin ?? 0) == 4 ? 'selected' : '' }}>4 - Nacional (Produção em conformidade com o processo produtivo)</option>
                                        <option value="5" {{ old('tax_origin', $product->tax_origin ?? 0) == 5 ? 'selected' : '' }}>5 - Nacional (Mercadoria ou bem com Conteúdo de Importação)</option>
                                        <option value="6" {{ old('tax_origin', $product->tax_origin ?? 0) == 6 ? 'selected' : '' }}>6 - Estrangeira (Importação direta)</option>
                                        <option value="7" {{ old('tax_origin', $product->tax_origin ?? 0) == 7 ? 'selected' : '' }}>7 - Estrangeira (Adquirida no mercado interno)</option>
                                        <option value="8" {{ old('tax_origin', $product->tax_origin ?? 0) == 8 ? 'selected' : '' }}>8 - Nacional (Mercadoria ou bem com Conteúdo de Importação)</option>
                                    </select>
                                    @error('tax_origin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="icms_cst" class="form-label fw-semibold">ICMS CST</label>
                                    <input type="text" class="form-control @error('icms_cst') is-invalid @enderror" 
                                           id="icms_cst" name="icms_cst" value="{{ old('icms_cst', $product->icms_cst) }}"
                                           placeholder="Ex: 000" maxlength="3">
                                    @error('icms_cst')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="icms_csosn" class="form-label fw-semibold">ICMS CSOSN</label>
                                    <input type="text" class="form-control @error('icms_csosn') is-invalid @enderror" 
                                           id="icms_csosn" name="icms_csosn" value="{{ old('icms_csosn', $product->icms_csosn) }}"
                                           placeholder="Ex: 101" maxlength="3">
                                    @error('icms_csosn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="ipi_cst" class="form-label fw-semibold">IPI CST</label>
                                    <input type="text" class="form-control @error('ipi_cst') is-invalid @enderror" 
                                           id="ipi_cst" name="ipi_cst" value="{{ old('ipi_cst', $product->ipi_cst) }}"
                                           placeholder="Ex: 00" maxlength="2">
                                    @error('ipi_cst')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="pis_cst" class="form-label fw-semibold">PIS CST</label>
                                    <input type="text" class="form-control @error('pis_cst') is-invalid @enderror" 
                                           id="pis_cst" name="pis_cst" value="{{ old('pis_cst', $product->pis_cst) }}"
                                           placeholder="Ex: 01" maxlength="2">
                                    @error('pis_cst')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="cofins_cst" class="form-label fw-semibold">COFINS CST</label>
                                    <input type="text" class="form-control @error('cofins_cst') is-invalid @enderror" 
                                           id="cofins_cst" name="cofins_cst" value="{{ old('cofins_cst', $product->cofins_cst) }}"
                                           placeholder="Ex: 01" maxlength="2">
                                    @error('cofins_cst')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Atualizar Produto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Dicas</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <small>As alterações serão aplicadas imediatamente</small>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <small>O código de barras pode ser alterado</small>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <small>Histórico de movimentações será preservado</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
