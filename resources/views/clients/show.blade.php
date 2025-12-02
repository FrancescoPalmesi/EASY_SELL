@extends('layouts.app')

@section('title', 'Detalhes do Cliente - Easy Sell')
@section('page-title', 'Detalhes do Cliente')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-person me-2"></i>{{ $client->name }}</h1>
            <p class="text-muted mb-0">Informações e histórico do cliente</p>
        </div>
        <div>
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Editar
            </a>
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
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
                    {{ $client->name }}
                </div>
                @if($client->document)
                <div class="mb-3">
                    <strong>Documento:</strong><br>
                    {{ $client->document }}
                </div>
                @endif
                @if($client->email)
                <div class="mb-3">
                    <strong>Email:</strong><br>
                    {{ $client->email }}
                </div>
                @endif
                @if($client->phone)
                <div class="mb-3">
                    <strong>Telefone:</strong><br>
                    {{ $client->phone }}
                </div>
                @endif
                @if($client->address)
                <div class="mb-3">
                    <strong>Endereço:</strong><br>
                    {{ $client->address }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-receipt me-2"></i>Histórico de Vendas
                    <span class="badge bg-secondary ms-2">{{ $client->sales->count() }} venda(s)</span>
                </h5>
            </div>
            <div class="card-body">
                @if($client->sales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Data</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client->sales->take(10) as $sale)
                                <tr>
                                    <td><strong>#{{ $sale->sale_number }}</strong></td>
                                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <strong>R$ {{ number_format($sale->final_amount, 2, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-receipt text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">Este cliente ainda não realizou compras.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

