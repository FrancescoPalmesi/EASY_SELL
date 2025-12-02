@extends('layouts.app')

@section('title', 'Fornecedores - Easy Sell')
@section('page-title', 'Fornecedores')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-truck me-2"></i>Fornecedores</h1>
            <p class="text-muted mb-0">Gerencie seus fornecedores</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Fornecedor
        </a>
    </div>
</div>

<!-- Search Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('suppliers.index') }}" class="row g-3">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Buscar por nome, documento ou email..." 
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

<!-- Suppliers Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Lista de Fornecedores
            @if(request('search'))
                <span class="badge bg-secondary ms-2">{{ $suppliers->total() }} resultado(s)</span>
            @else
                <span class="badge bg-secondary ms-2">{{ $suppliers->total() }} fornecedor(es)</span>
            @endif
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Documento</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr>
                        <td>
                            <strong>{{ $supplier->name }}</strong>
                        </td>
                        <td>
                            <small>{{ $supplier->document ?? '-' }}</small>
                        </td>
                        <td>
                            <small>{{ $supplier->email ?? '-' }}</small>
                        </td>
                        <td>
                            <small>{{ $supplier->phone ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('suppliers.show', $supplier) }}" 
                                   class="btn btn-sm btn-outline-info" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('suppliers.edit', $supplier) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir este fornecedor?');">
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
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">
                                @if(request('search'))
                                    Nenhum fornecedor encontrado com "{{ request('search') }}"
                                @else
                                    Nenhum fornecedor cadastrado ainda.
                                @endif
                            </p>
                            @if(!request('search'))
                                <a href="{{ route('suppliers.create') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Primeiro Fornecedor
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $suppliers->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
