@extends('layouts.app')

@section('title', 'Nova Empresa - Easy Sell')
@section('page-title', 'Nova Empresa')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-plus-circle me-2"></i>Nova Empresa</h1>
            <p class="text-muted mb-0">Cadastre uma nova empresa e configure regras fiscais</p>
        </div>
        <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-building me-2"></i>Informações da Empresa</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('companies.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Digite o nome da empresa" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="cnpj" class="form-label fw-semibold">CNPJ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('cnpj') is-invalid @enderror" 
                                   id="cnpj" name="cnpj" value="{{ old('cnpj') }}"
                                   placeholder="00.000.000/0000-00" required>
                            @error('cnpj')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="trade_name" class="form-label fw-semibold">Razão Social</label>
                            <input type="text" class="form-control @error('trade_name') is-invalid @enderror" 
                                   id="trade_name" name="trade_name" value="{{ old('trade_name') }}"
                                   placeholder="Razão social da empresa">
                            @error('trade_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="empresa@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Telefone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="(00) 00000-0000">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label fw-semibold">Endereço</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="2"
                                  placeholder="Rua, número, bairro">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="city" class="form-label fw-semibold">Cidade</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city') }}"
                                   placeholder="Cidade">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="state" class="form-label fw-semibold">Estado</label>
                            <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                   id="state" name="state" value="{{ old('state') }}"
                                   placeholder="UF" maxlength="2">
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="zip_code" class="form-label fw-semibold">CEP</label>
                            <input type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                   id="zip_code" name="zip_code" value="{{ old('zip_code') }}"
                                   placeholder="00000-000">
                            @error('zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-percent me-2"></i>Taxas de Impostos Padrão</h6>
                            <p class="text-muted small mb-3">Estas taxas serão usadas quando o produto não tiver taxas específicas configuradas.</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="default_icms_rate" class="form-label fw-semibold">
                                        ICMS (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="ICMS - Imposto sobre Circulação de Mercadorias e Serviços: Taxa padrão de ICMS que será aplicada quando o produto não tiver taxa específica. Varia por estado (geralmente entre 7% e 18%)."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('default_icms_rate') is-invalid @enderror" 
                                           id="default_icms_rate" name="default_icms_rate" value="{{ old('default_icms_rate', 0) }}"
                                           min="0" max="100">
                                    @error('default_icms_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="default_ipi_rate" class="form-label fw-semibold">
                                        IPI (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="IPI - Imposto sobre Produtos Industrializados: Taxa padrão de IPI que será aplicada quando o produto não tiver taxa específica. Varia conforme o produto (geralmente entre 0% e 15%)."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('default_ipi_rate') is-invalid @enderror" 
                                           id="default_ipi_rate" name="default_ipi_rate" value="{{ old('default_ipi_rate', 0) }}"
                                           min="0" max="100">
                                    @error('default_ipi_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="default_pis_rate" class="form-label fw-semibold">
                                        PIS (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="PIS - Programa de Integração Social: Taxa padrão de PIS que será aplicada quando o produto não tiver taxa específica. Geralmente 0,65% ou 1,65% dependendo do regime tributário."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('default_pis_rate') is-invalid @enderror" 
                                           id="default_pis_rate" name="default_pis_rate" value="{{ old('default_pis_rate', 0) }}"
                                           min="0" max="100">
                                    @error('default_pis_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="default_cofins_rate" class="form-label fw-semibold">
                                        COFINS (%) 
                                        <i class="bi bi-question-circle text-info" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="COFINS - Contribuição para o Financiamento da Seguridade Social: Taxa padrão de COFINS que será aplicada quando o produto não tiver taxa específica. Geralmente 3% ou 7,6% dependendo do regime tributário."></i>
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('default_cofins_rate') is-invalid @enderror" 
                                           id="default_cofins_rate" name="default_cofins_rate" value="{{ old('default_cofins_rate', 0) }}"
                                           min="0" max="100">
                                    @error('default_cofins_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Empresa ativa
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Salvar Empresa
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
                        <small>As taxas padrão serão usadas quando o produto não tiver taxas específicas</small>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <small>Você pode editar as regras fiscais depois</small>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        <small>Empresas inativas não aparecerão na seleção de vendas</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
