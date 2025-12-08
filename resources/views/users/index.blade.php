@extends('layouts.app')

@section('title', 'Usuários - Easy Sell')
@section('page-title', 'Usuários')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-people me-2"></i>Usuários</h1>
            <p class="text-muted mb-0">Gerencie os usuários do sistema</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Usuário
        </a>
    </div>
</div>

<!-- Search Card -->
<div class="card mb-4 fade-in">
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Buscar por nome ou email..." 
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">Todas as funções</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                    <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Gerente</option>
                    <option value="seller" {{ request('role') == 'seller' ? 'selected' : '' }}>Vendedor</option>
                    <option value="viewer" {{ request('role') == 'viewer' ? 'selected' : '' }}>Visualizador</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="active" class="form-select">
                    <option value="">Todos</option>
                    <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>Ativos</option>
                    <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>Inativos</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Lista de Usuários
            <span class="badge bg-secondary ms-2">{{ $users->total() }} usuário(s)</span>
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Função</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id === auth()->id())
                                <span class="badge bg-info ms-2">Você</span>
                            @endif
                        </td>
                        <td>
                            <small>{{ $user->email }}</small>
                        </td>
                        <td>
                            @php
                                $roleLabels = [
                                    'admin' => ['label' => 'Administrador', 'color' => 'danger'],
                                    'manager' => ['label' => 'Gerente', 'color' => 'warning'],
                                    'seller' => ['label' => 'Vendedor', 'color' => 'info'],
                                    'viewer' => ['label' => 'Visualizador', 'color' => 'secondary'],
                                ];
                                $roleInfo = $roleLabels[$user->role] ?? ['label' => $user->role, 'color' => 'secondary'];
                            @endphp
                            <span class="badge bg-{{ $roleInfo['color'] }}">{{ $roleInfo['label'] }}</span>
                        </td>
                        <td class="text-center">
                            @if($user->is_active)
                                <span class="badge bg-success">Ativo</span>
                            @else
                                <span class="badge bg-secondary">Inativo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('users.show', $user) }}" 
                                   class="btn btn-sm btn-outline-info" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">Nenhum usuário encontrado.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-center">
                    {{ $users->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
