@extends('layouts.app')

@section('title', 'Detalhes do Usuário - Easy Sell')
@section('page-title', 'Detalhes do Usuário')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-person me-2"></i>{{ $user->name }}</h1>
            <p class="text-muted mb-0">Informações do usuário</p>
        </div>
        <div>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Editar
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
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
                    {{ $user->name }}
                </div>
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    {{ $user->email }}
                </div>
                <div class="mb-3">
                    <strong>Função:</strong><br>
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
                </div>
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($user->is_active)
                        <span class="badge bg-success">Ativo</span>
                    @else
                        <span class="badge bg-secondary">Inativo</span>
                    @endif
                </div>
                <div class="mb-3">
                    <strong>Cadastrado em:</strong><br>
                    {{ $user->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Permissões de Acesso</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_products ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Produtos</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_suppliers ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Fornecedores</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_companies ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Empresas</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_clients ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Clientes</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_stock ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Estoque</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_sales ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Vendas</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_access_reports ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Acessar Relatórios</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-{{ $user->can_manage_users ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                            <span>Gerenciar Usuários</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
