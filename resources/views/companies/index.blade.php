@extends('layouts.app')

@section('title', 'Empresas - Easy Sell')
@section('page-title', 'Empresas')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-building me-2"></i>Empresas</h1>
            <p class="text-muted mb-0">Gerencie as empresas e regras fiscais</p>
        </div>
        <a href="{{ route('companies.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Nova Empresa
        </a>
    </div>
</div>

<!-- Search Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('companies.index') }}" class="row g-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Buscar por nome, CNPJ ou razão social..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="active" class="form-select">
                    <option value="">Todas</option>
                    <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>Ativas</option>
                    <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>Inativas</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Companies Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Lista de Empresas
            @if(request('search') || request('active'))
                <span class="badge bg-secondary ms-2">{{ $companies->total() }} resultado(s)</span>
            @else
                <span class="badge bg-secondary ms-2">{{ $companies->total() }} empresa(s)</span>
            @endif
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CNPJ</th>
                        <th>Razão Social</th>
                        <th>Taxas Padrão</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td>
                            <strong>{{ $company->name }}</strong>
                        </td>
                        <td>
                            <small>{{ $company->cnpj }}</small>
                        </td>
                        <td>
                            <small>{{ $company->trade_name ?? '-' }}</small>
                        </td>
                        <td>
                            <small class="d-block">ICMS: {{ number_format($company->default_icms_rate, 2, ',', '.') }}%</small>
                            <small class="d-block">IPI: {{ number_format($company->default_ipi_rate, 2, ',', '.') }}%</small>
                            <small class="d-block">PIS: {{ number_format($company->default_pis_rate, 2, ',', '.') }}%</small>
                            <small class="d-block">COFINS: {{ number_format($company->default_cofins_rate, 2, ',', '.') }}%</small>
                        </td>
                        <td class="text-center">
                            @if($company->is_active)
                                <span class="badge bg-success">Ativa</span>
                            @else
                                <span class="badge bg-secondary">Inativa</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('companies.show', $company) }}" 
                                   class="btn btn-sm btn-outline-info" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('companies.edit', $company) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('companies.destroy', $company) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta empresa?');">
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
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">
                                @if(request('search') || request('active'))
                                    Nenhuma empresa encontrada
                                @else
                                    Nenhuma empresa cadastrada ainda.
                                @endif
                            </p>
                            @if(!request('search') && !request('active'))
                                <a href="{{ route('companies.create') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Primeira Empresa
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($companies->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $companies->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
