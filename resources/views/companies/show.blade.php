@extends('layouts.app')

@section('title', 'Detalhes da Empresa - Easy Sell')
@section('page-title', 'Detalhes da Empresa')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-building me-2"></i>{{ $company->name }}</h1>
            <p class="text-muted mb-0">Informações e histórico da empresa</p>
        </div>
        <div>
            <a href="{{ route('companies.edit', $company) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Editar
            </a>
            <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">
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
                    {{ $company->name }}
                </div>
                <div class="mb-3">
                    <strong>CNPJ:</strong><br>
                    {{ $company->cnpj }}
                </div>
                @if($company->trade_name)
                <div class="mb-3">
                    <strong>Razão Social:</strong><br>
                    {{ $company->trade_name }}
                </div>
                @endif
                @if($company->email)
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    {{ $company->email }}
                </div>
                @endif
                @if($company->phone)
                <div class="mb-3">
                    <strong>Telefone:</strong><br>
                    {{ $company->phone }}
                </div>
                @endif
                @if($company->address)
                <div class="mb-3">
                    <strong>Endereço:</strong><br>
                    {{ $company->address }}
                    @if($company->city || $company->state || $company->zip_code)
                        <br>{{ $company->city }}{{ $company->state ? ', ' . $company->state : '' }} {{ $company->zip_code ? '- ' . $company->zip_code : '' }}
                    @endif
                </div>
                @endif
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($company->is_active)
                        <span class="badge bg-success">Ativa</span>
                    @else
                        <span class="badge bg-secondary">Inativa</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-percent me-2"></i>Taxas Padrão</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>ICMS:</strong>
                    <span class="float-end">{{ number_format($company->default_icms_rate, 2, ',', '.') }}%</span>
                </div>
                <div class="mb-3">
                    <strong>IPI:</strong>
                    <span class="float-end">{{ number_format($company->default_ipi_rate, 2, ',', '.') }}%</span>
                </div>
                <div class="mb-3">
                    <strong>PIS:</strong>
                    <span class="float-end">{{ number_format($company->default_pis_rate, 2, ',', '.') }}%</span>
                </div>
                <div class="mb-3">
                    <strong>COFINS:</strong>
                    <span class="float-end">{{ number_format($company->default_cofins_rate, 2, ',', '.') }}%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-cart-check me-2"></i>Vendas
                    <span class="badge bg-secondary ms-2">{{ $company->sales->count() }} venda(s)</span>
                </h5>
            </div>
            <div class="card-body">
                @if($company->sales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Data</th>
                                    <th>Cliente</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($company->sales->take(10) as $sale)
                                <tr>
                                    <td>
                                        <strong>{{ $sale->sale_number }}</strong>
                                    </td>
                                    <td>
                                        {{ $sale->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        {{ $sale->client ? $sale->client->name : 'Cliente não identificado' }}
                                    </td>
                                    <td class="text-end">
                                        R$ {{ number_format($sale->final_amount, 2, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($company->sales->count() > 10)
                        <div class="mt-3 text-center">
                            <a href="{{ route('sales.index', ['company_id' => $company->id]) }}" class="btn btn-sm btn-outline-primary">
                                Ver todas as vendas
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Nenhuma venda registrada para esta empresa.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
