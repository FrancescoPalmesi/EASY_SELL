@extends('layouts.app')

@section('title', 'Relatórios - Easy Sell')
@section('page-title', 'Relatórios')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-file-earmark-pdf me-2"></i>Relatórios</h1>
            <p class="text-muted mb-0">Gere relatórios detalhados e análises avançadas</p>
        </div>
    </div>
</div>

<div class="row g-4 fade-in">
    <!-- Basic Reports -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Relatórios Básicos</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="card border h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-cart-check text-primary" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-3 mb-2">Relatório de Vendas</h6>
                                <p class="text-muted small mb-3">Lista completa de vendas com filtros por período</p>
                                <a href="{{ route('reports.sales') }}" class="btn btn-sm btn-primary w-100">
                                    <i class="bi bi-download me-2"></i>Gerar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-box-seam text-success" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-3 mb-2">Relatório de Estoque</h6>
                                <p class="text-muted small mb-3">Situação atual do estoque e produtos com baixa</p>
                                <a href="{{ route('reports.stock') }}" class="btn btn-sm btn-success w-100">
                                    <i class="bi bi-download me-2"></i>Gerar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-arrow-left-right text-info" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-3 mb-2">Movimentações</h6>
                                <p class="text-muted small mb-3">Histórico de entradas e saídas de estoque</p>
                                <a href="{{ route('reports.movements') }}" class="btn btn-sm btn-info w-100">
                                    <i class="bi bi-download me-2"></i>Gerar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-box text-warning" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-3 mb-2">Relatório de Produtos</h6>
                                <p class="text-muted small mb-3">Catálogo completo de produtos cadastrados</p>
                                <a href="{{ route('reports.products') }}" class="btn btn-sm btn-warning w-100">
                                    <i class="bi bi-download me-2"></i>Gerar PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Reports -->
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
                <h5 class="mb-0 text-white"><i class="bi bi-graph-up me-2"></i>Análises Avançadas e Market Intelligence</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-primary h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-graph-up text-primary me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0">Performance de Vendas</h6>
                                        <small class="text-muted">Análise detalhada de vendas</small>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-3">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Métricas de vendas</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Top vendedores</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Vendas por dia</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Análise por empresa</li>
                                </ul>
                                <a href="{{ route('reports.sales-performance') }}" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-download me-2"></i>Gerar Relatório
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-success h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-bar-chart text-success me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0">Performance de Produtos</h6>
                                        <small class="text-muted">Análise de produtos mais vendidos</small>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-3">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Top produtos</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Produtos de baixa performance</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Análise por fornecedor</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Receita por produto</li>
                                </ul>
                                <a href="{{ route('reports.product-performance') }}" class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-download me-2"></i>Gerar Relatório
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-info h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-people-fill text-info me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0">Análise de Clientes</h6>
                                        <small class="text-muted">Comportamento e segmentação</small>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-3">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Top clientes</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Segmentação (VIP/Regular)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Clientes inativos</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Ticket médio por cliente</li>
                                </ul>
                                <a href="{{ route('reports.customer-analysis') }}" class="btn btn-info btn-sm w-100">
                                    <i class="bi bi-download me-2"></i>Gerar Relatório
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-warning h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-cash-coin text-warning me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0">Análise Financeira</h6>
                                        <small class="text-muted">Visão financeira completa</small>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-3">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Receita e lucro bruto</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Análise por forma de pagamento</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Comparativo mensal</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Margem de lucro</li>
                                </ul>
                                <a href="{{ route('reports.financial') }}" class="btn btn-warning btn-sm w-100">
                                    <i class="bi bi-download me-2"></i>Gerar Relatório
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-danger h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-receipt text-danger me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0">Análise Fiscal</h6>
                                        <small class="text-muted">Tributação e impostos</small>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-3">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Total de impostos (ICMS, IPI, PIS, COFINS)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Impostos por empresa</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Análise por NCM</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>% de impostos sobre receita</li>
                                </ul>
                                <a href="{{ route('reports.tax-analysis') }}" class="btn btn-danger btn-sm w-100">
                                    <i class="bi bi-download me-2"></i>Gerar Relatório
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-secondary h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-arrow-left-right text-secondary me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0">Análise Comparativa</h6>
                                        <small class="text-muted">Comparação entre períodos</small>
                                    </div>
                                </div>
                                <ul class="list-unstyled small mb-3">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Comparação de vendas</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Variação de receita</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Evolução do ticket médio</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Análise de tendências</li>
                                </ul>
                                <a href="{{ route('reports.comparative') }}" class="btn btn-secondary btn-sm w-100">
                                    <i class="bi bi-download me-2"></i>Gerar Relatório
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
