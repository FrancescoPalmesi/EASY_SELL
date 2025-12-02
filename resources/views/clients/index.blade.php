@extends('layouts.app')

@section('title', 'Clientes - Easy Sell')
@section('page-title', 'Clientes')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-people me-2"></i>Clientes</h1>
            <p class="text-muted mb-0">Gerencie sua base de clientes</p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Cliente
        </a>
    </div>
</div>

<!-- Search Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('clients.index') }}" class="row g-3">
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

<!-- Clients Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Lista de Clientes
            @if(request('search'))
                <span class="badge bg-secondary ms-2">{{ $clients->total() }} resultado(s)</span>
            @else
                <span class="badge bg-secondary ms-2">{{ $clients->total() }} cliente(s)</span>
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
                        <th class="text-center">Vendas</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td>
                            <strong>{{ $client->name }}</strong>
                        </td>
                        <td>
                            <small>{{ $client->document ?? '-' }}</small>
                        </td>
                        <td>
                            <small>{{ $client->email ?? '-' }}</small>
                        </td>
                        <td>
                            <small>{{ $client->phone ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info">{{ $client->sales_count ?? 0 }}</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('clients.show', $client) }}" 
                                   class="btn btn-sm btn-outline-info" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('clients.edit', $client) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir este cliente?');">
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
                                @if(request('search'))
                                    Nenhum cliente encontrado com "{{ request('search') }}"
                                @else
                                    Nenhum cliente cadastrado ainda.
                                @endif
                            </p>
                            @if(!request('search'))
                                <a href="{{ route('clients.create') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Primeiro Cliente
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($clients->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $clients->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

