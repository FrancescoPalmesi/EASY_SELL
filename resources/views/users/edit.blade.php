@extends('layouts.app')

@section('title', 'Editar Usuário - Easy Sell')
@section('page-title', 'Editar Usuário')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-pencil me-2"></i>Editar Usuário</h1>
            <p class="text-muted mb-0">Atualize as informações do usuário</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Informações do Usuário</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('users.update', $user) }}" method="POST">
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

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Nova Senha <small class="text-muted">(deixe em branco para manter a atual)</small></label>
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

                    <div class="mb-4">
                        <label for="role" class="form-label fw-semibold">Função <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            <option value="viewer" {{ old('role', $user->role) == 'viewer' ? 'selected' : '' }}>Visualizador</option>
                            <option value="seller" {{ old('role', $user->role) == 'seller' ? 'selected' : '' }}>Vendedor</option>
                            <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Gerente</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-shield-check me-2"></i>Permissões de Acesso</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_products" 
                                               name="can_access_products" value="1" {{ old('can_access_products', $user->can_access_products) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_products">Acessar Produtos</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_suppliers" 
                                               name="can_access_suppliers" value="1" {{ old('can_access_suppliers', $user->can_access_suppliers) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_suppliers">Acessar Fornecedores</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_companies" 
                                               name="can_access_companies" value="1" {{ old('can_access_companies', $user->can_access_companies) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_companies">Acessar Empresas</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_clients" 
                                               name="can_access_clients" value="1" {{ old('can_access_clients', $user->can_access_clients) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_clients">Acessar Clientes</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_stock" 
                                               name="can_access_stock" value="1" {{ old('can_access_stock', $user->can_access_stock) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_stock">Acessar Estoque</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_sales" 
                                               name="can_access_sales" value="1" {{ old('can_access_sales', $user->can_access_sales) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_sales">Acessar Vendas</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_access_reports" 
                                               name="can_access_reports" value="1" {{ old('can_access_reports', $user->can_access_reports) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_access_reports">Acessar Relatórios</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="can_manage_users" 
                                               name="can_manage_users" value="1" {{ old('can_manage_users', $user->can_manage_users) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="can_manage_users">Gerenciar Usuários</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Usuário ativo
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Atualizar Usuário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
