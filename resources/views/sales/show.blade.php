@extends('layouts.app')

@section('title', 'Detalhes da Venda - Easy Sell')
@section('page-title', 'Detalhes da Venda')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-receipt me-2"></i>Venda #{{ $sale->sale_number }}</h1>
            <p class="text-muted mb-0">Detalhes completos da venda</p>
        </div>
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-info-circle me-2"></i>Informações da Venda
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Data e Hora</strong>
                        <span class="fs-5">{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Forma de Pagamento</strong>
                        <span class="badge bg-info px-3 py-2 fs-6">
                            {{ ucfirst($sale->payment_method) }}
                        </span>
                    </div>
                </div>
                <div class="row">
                    @if($sale->company)
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Empresa</strong>
                        <span class="fs-5">{{ $sale->company->name }}</span>
                    </div>
                    @endif
                    @if($sale->client)
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Cliente</strong>
                        <span class="fs-5">{{ $sale->client->name }}</span>
                    </div>
                    @endif
                </div>
                @if($sale->user)
                <div class="row mt-3">
                    <div class="col-md-6">
                        <strong class="text-muted d-block mb-1">Vendedor</strong>
                        <span>{{ $sale->user->name }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>Itens da Venda
                    <span class="badge bg-secondary ms-2">{{ $sale->items->count() }} item(s)</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th class="text-center">Qtd</th>
                                <th class="text-end">Base Unit.</th>
                                <th class="text-end">Impostos</th>
                                <th class="text-end">Preço Unit.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product->name }}</strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $item->quantity }}</span>
                                </td>
                                <td class="text-end">
                                    R$ {{ number_format($item->base_value ?? $item->unit_price, 2, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    <small class="text-muted d-block">ICMS: R$ {{ number_format($item->icms_amount ?? 0, 2, ',', '.') }}</small>
                                    <small class="text-muted d-block">IPI: R$ {{ number_format($item->ipi_amount ?? 0, 2, ',', '.') }}</small>
                                    <small class="text-muted d-block">PIS: R$ {{ number_format($item->pis_amount ?? 0, 2, ',', '.') }}</small>
                                    <small class="text-muted d-block">COFINS: R$ {{ number_format($item->cofins_amount ?? 0, 2, ',', '.') }}</small>
                                    <strong class="text-info">Total: R$ {{ number_format($item->total_taxes ?? 0, 2, ',', '.') }}</strong>
                                </td>
                                <td class="text-end">
                                    R$ {{ number_format($item->unit_price, 2, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    <strong>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            @php
                                $totalBase = $sale->items->sum(function($item) { return ($item->base_value ?? $item->unit_price) * $item->quantity; });
                                $totalTaxes = $sale->items->sum('total_taxes') ?? 0;
                            @endphp
                            <tr>
                                <th colspan="4" class="text-end">Subtotal (Base):</th>
                                <th class="text-end">R$ {{ number_format($totalBase, 2, ',', '.') }}</th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Total de Impostos:</th>
                                <th class="text-end text-info">R$ {{ number_format($totalTaxes, 2, ',', '.') }}</th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Subtotal (c/ Impostos):</th>
                                <th class="text-end">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</th>
                            </tr>
                            @if($sale->discount > 0)
                            <tr>
                                <th colspan="4" class="text-end">Desconto:</th>
                                <th class="text-end text-danger">- R$ {{ number_format($sale->discount, 2, ',', '.') }}</th>
                            </tr>
                            @endif
                            <tr class="table-success">
                                <th colspan="4" class="text-end">Total:</th>
                                <th class="text-end fs-5">R$ {{ number_format($sale->final_amount, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card sticky-top" style="top: 80px;">
            <div class="card-header" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-calculator me-2"></i>Resumo
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Número da Venda</small>
                    <strong class="fs-5">#{{ $sale->sale_number }}</strong>
                </div>
                <hr>
                @php
                    $totalBase = $sale->items->sum(function($item) { return ($item->base_value ?? $item->unit_price) * $item->quantity; });
                    $totalTaxes = $sale->items->sum('total_taxes') ?? 0;
                @endphp
                <div class="mb-2">
                    <small class="text-muted d-block mb-1">Subtotal (Base)</small>
                    <strong class="fs-6">R$ {{ number_format($totalBase, 2, ',', '.') }}</strong>
                </div>
                <div class="mb-2">
                    <small class="text-muted d-block mb-1">Total de Impostos</small>
                    <strong class="fs-6 text-info">R$ {{ number_format($totalTaxes, 2, ',', '.') }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Subtotal (c/ Impostos)</small>
                    <strong class="fs-5">R$ {{ number_format($sale->total_amount, 2, ',', '.') }}</strong>
                </div>
                @if($sale->discount > 0)
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Desconto</small>
                    <strong class="text-danger">- R$ {{ number_format($sale->discount, 2, ',', '.') }}</strong>
                </div>
                @endif
                <hr>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Total Pago</small>
                    <strong class="fs-4 text-success">R$ {{ number_format($sale->final_amount, 2, ',', '.') }}</strong>
                </div>
                <div class="mt-4">
                    <a href="{{ route('reports.sales', ['sale_id' => $sale->id]) }}" target="_blank" class="btn btn-outline-primary w-100">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Gerar PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
