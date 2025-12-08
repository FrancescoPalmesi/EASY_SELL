@extends('layouts.app')

@section('title', 'Meu Perfil - Easy Sell')
@section('page-title', 'Meu Perfil')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-person-circle me-2"></i>Meu Perfil</h1>
            <p class="text-muted mb-0">Gerencie suas informações pessoais</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Informações Pessoais</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-lock me-2"></i>Alterar Senha</h6>
                            <p class="text-muted small mb-3">Deixe em branco se não desejar alterar a senha.</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold">Nova Senha</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirmar Nova Senha</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informações da Conta</h6>
            </div>
            <div class="card-body">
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
                    <small>{{ $user->created_at->format('d/m/Y H:i') }}</small>
                </div>
                @if($user->updated_at)
                <div class="mb-3">
                    <strong>Última atualização:</strong><br>
                    <small>{{ $user->updated_at->format('d/m/Y H:i') }}</small>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>Permissões</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_products ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Produtos
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_suppliers ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Fornecedores
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_companies ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Empresas
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_clients ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Clientes
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_stock ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Estoque
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_sales ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Vendas
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_access_reports ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Relatórios
                    </small>
                </div>
                <div class="mb-2">
                    <small class="d-flex align-items-center">
                        <i class="bi bi-{{ $user->can_manage_users ? 'check-circle-fill text-success' : 'x-circle text-danger' }} me-2"></i>
                        Usuários
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
