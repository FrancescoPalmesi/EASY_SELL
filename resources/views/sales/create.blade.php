@extends('layouts.app')

@section('title', 'Nova Venda - Easy Sell')
@section('page-title', 'PDV - Nova Venda')

@section('content')
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-cart-check me-2"></i>Nova Venda</h1>
            <p class="text-muted mb-0">Ponto de Venda (PDV)</p>
        </div>
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4 fade-in">
    <!-- Left Column - Product Search & Items -->
    <div class="col-lg-8">
        <!-- Product Search -->
        <div class="card mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
                <h5 class="mb-0">
                    <i class="bi bi-search me-2"></i>Buscar Produto
                </h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="barcode-tab" data-bs-toggle="tab" data-bs-target="#barcode-search" type="button">
                            <i class="bi bi-upc me-2"></i>Código de Barras
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="name-tab" data-bs-toggle="tab" data-bs-target="#name-search" type="button">
                            <i class="bi bi-tag me-2"></i>Buscar por Nome
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <!-- Barcode Search -->
                    <div class="tab-pane fade show active" id="barcode-search" role="tabpanel">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-upc"></i>
                            </span>
                            <input type="text" class="form-control form-control-lg" id="barcode-input" 
                                   placeholder="Digite o código de barras ou escaneie..." autofocus>
                            <button class="btn btn-primary" type="button" id="search-barcode">
                                <i class="bi bi-search me-2"></i>Buscar
                            </button>
                        </div>
                    </div>
                    
                    <!-- Name Search -->
                    <div class="tab-pane fade" id="name-search" role="tabpanel">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-tag"></i>
                            </span>
                            <input type="text" class="form-control form-control-lg" id="name-input" 
                                   placeholder="Digite o nome do produto...">
                            <button class="btn btn-primary" type="button" id="search-name">
                                <i class="bi bi-search me-2"></i>Buscar
                            </button>
                        </div>
                        <div id="name-results" class="mt-3"></div>
                    </div>
                </div>
                
                <div id="product-result" class="mt-3"></div>
            </div>
        </div>

        <!-- Sale Items -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>Itens da Venda
                    <span class="badge bg-white text-success ms-2" id="items-count">0 item(s)</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th class="text-center" style="width: 120px;">Qtd</th>
                                <th class="text-end" style="width: 120px;">Preço Unit.</th>
                                <th class="text-end" style="width: 120px;">Subtotal</th>
                                <th class="text-center" style="width: 80px;">Ação</th>
                            </tr>
                        </thead>
                        <tbody id="items-tbody">
                            <tr id="no-items">
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3 mb-0">Nenhum item adicionado</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Client & Totals -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-building me-2"></i>Empresa
                </h5>
            </div>
            <div class="card-body">
                <label for="company_id" class="form-label fw-semibold">Selecione a Empresa</label>
                <select class="form-select" id="company_id" name="company_id">
                    <option value="">Sem empresa (venda avulsa)</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle me-1"></i>A empresa define as regras fiscais padrão para cálculo de impostos
                </small>
                <div class="mt-2">
                    <a href="{{ route('companies.create') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>Nova Empresa
                    </a>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-person me-2"></i>Cliente
                </h5>
            </div>
            <div class="card-body">
                <label for="client_id" class="form-label fw-semibold">Selecione o Cliente</label>
                <select class="form-select" id="client_id" name="client_id">
                    <option value="">Cliente não identificado</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                    @endforeach
                </select>
                <div class="mt-2">
                    <a href="{{ route('clients.create') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>Novo Cliente
                    </a>
                </div>
            </div>
        </div>

        <div class="card sticky-top" style="top: 80px;">
            <div class="card-header" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
                <h5 class="mb-0 text-white">
                    <i class="bi bi-calculator me-2"></i>Total da Venda
                </h5>
            </div>
            <div class="card-body">
                <form id="sale-form" action="{{ route('sales.store') }}" method="POST">
                    @csrf
                    <input type="hidden" id="hidden-client-id" name="client_id" value="">
                    <input type="hidden" id="hidden-company-id" name="company_id" value="">
                    <!-- Hidden container for sale items -->
                    <div id="items-inputs-container"></div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Subtotal (Base):</span>
                            <strong class="fs-6" id="subtotal-base">R$ 0,00</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Impostos:</span>
                            <strong class="fs-6 text-info" id="total-taxes">R$ 0,00</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Subtotal (c/ Impostos):</span>
                            <strong class="fs-5" id="subtotal">R$ 0,00</strong>
                        </div>
                        
                        <div class="mb-3">
                            <label for="discount" class="form-label fw-semibold">Desconto (R$)</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" step="0.01" class="form-control" id="discount" 
                                       name="discount" value="0" min="0">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-5">Total:</span>
                            <strong class="fs-4 text-success" id="total">R$ 0,00</strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="payment_method" class="form-label fw-semibold">
                            Forma de Pagamento <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-lg" id="payment_method" name="payment_method" required>
                            <option value="cash">💵 Dinheiro</option>
                            <option value="card">💳 Cartão</option>
                            <option value="pix">📱 PIX</option>
                            <option value="transfer">🏦 Transferência</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100" id="submit-btn" disabled>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Finalizar Venda
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let items = [];
let itemCounter = 0;
let searchTimeout;

// Barcode search
$('#barcode-input').on('keypress', function(e) {
    if (e.which === 13) {
        e.preventDefault();
        $('#search-barcode').click();
    }
});

$('#search-barcode').click(function() {
    const barcode = $('#barcode-input').val().trim();
    if (!barcode) {
        showAlert('Por favor, digite ou escaneie o código de barras.', 'warning');
        return;
    }
    
    searchProductByBarcode(barcode);
});

// Name search
$('#name-input').on('keyup', function() {
    clearTimeout(searchTimeout);
    const name = $(this).val().trim();
    
    if (name.length < 2) {
        $('#name-results').empty();
        return;
    }
    
    searchTimeout = setTimeout(() => {
        searchProductsByName(name);
    }, 500);
});

$('#search-name').click(function() {
    const name = $('#name-input').val().trim();
    if (!name || name.length < 2) {
        showAlert('Digite pelo menos 2 caracteres para buscar.', 'warning');
        return;
    }
    searchProductsByName(name);
});

function searchProductByBarcode(barcode) {
    const btn = $('#search-barcode');
    const originalHtml = btn.html();
    btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Buscando...').prop('disabled', true);
    
    $.get("{{ route('products.search-barcode') }}", { barcode: barcode })
        .done(function(product) {
            addItem(product);
            $('#barcode-input').val('').focus();
            showAlert('Produto adicionado com sucesso!', 'success');
        })
        .fail(function(xhr) {
            if (xhr.status === 404) {
                showAlert('Produto não encontrado! Verifique o código de barras.', 'danger');
            } else {
                showAlert('Erro ao buscar produto. Tente novamente.', 'danger');
            }
        })
        .always(function() {
            btn.html(originalHtml).prop('disabled', false);
        });
}

function searchProductsByName(name) {
    $.get("{{ route('products.search-name') }}", { name: name })
        .done(function(products) {
            if (products.length === 0) {
                $('#name-results').html('<div class="alert alert-info mb-0">Nenhum produto encontrado.</div>');
                return;
            }
            
            let html = '<div class="list-group">';
            products.forEach(function(product) {
                html += `
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="addItemFromSearch(${JSON.stringify(product).replace(/"/g, '&quot;')})">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${product.name}</strong>
                                ${product.barcode ? '<br><small class="text-muted">' + product.barcode + '</small>' : ''}
                            </div>
                            <div class="text-end">
                                <strong class="text-success">R$ ${parseFloat(product.selling_price).toFixed(2).replace('.', ',')}</strong>
                                <br>
                                <small class="text-muted">Estoque: ${product.stock_quantity}</small>
                            </div>
                        </div>
                    </button>
                `;
            });
            html += '</div>';
            $('#name-results').html(html);
        })
        .fail(function() {
            $('#name-results').html('<div class="alert alert-danger mb-0">Erro ao buscar produtos.</div>');
        });
}

function addItemFromSearch(product) {
    addItem(product);
    $('#name-input').val('');
    $('#name-results').empty();
    showAlert('Produto adicionado!', 'success');
}

function showAlert(message, type) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('#product-result').html(alertHtml);
    setTimeout(() => $('#product-result').fadeOut(), 3000);
}

function addItem(product) {
    if (product.stock_quantity <= 0) {
        showAlert('Produto sem estoque disponível!', 'warning');
        return;
    }
    
    const existingIndex = items.findIndex(item => item.product_id === product.id);
    if (existingIndex >= 0) {
        const newQty = items[existingIndex].quantity + 1;
        if (newQty > product.stock_quantity) {
            showAlert('Quantidade maior que o estoque disponível!', 'warning');
            return;
        }
        updateQuantity(existingIndex, newQty);
        return;
    }
    
    const item = {
        id: itemCounter++,
        product_id: product.id,
        name: product.name,
        quantity: 1,
        unit_price: parseFloat(product.selling_price),
        max_stock: product.stock_quantity
    };
    
    items.push(item);
    renderItems();
}

function removeItem(index) {
    items = items.filter((item, i) => i !== index);
    renderItems();
}

function updateQuantity(index, quantity) {
    if (quantity > items[index].max_stock) {
        showAlert('Quantidade maior que o estoque disponível!', 'warning');
        quantity = items[index].max_stock;
        // Reset input value
        $(`.item-quantity-input[data-index="${index}"]`).val(quantity);
    }
    if (quantity < 1) {
        removeItem(index);
        return;
    }
    items[index].quantity = parseInt(quantity) || 1;
    
    // Update hidden input
    const hiddenInput = $(`input[name="items[${index}][quantity]"]`);
    if (hiddenInput.length) {
        hiddenInput.val(items[index].quantity);
    } else {
        // If hidden input doesn't exist, re-render
        renderItems();
        return;
    }
    
    updateTotals();
}

function renderItems() {
    const tbody = $('#items-tbody');
    const inputsContainer = $('#items-inputs-container');
    tbody.empty();
    inputsContainer.empty();
    
    if (items.length === 0) {
        tbody.append(`
            <tr id="no-items">
                <td colspan="5" class="text-center py-5">
                    <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3 mb-0">Nenhum item adicionado</p>
                </td>
            </tr>
        `);
        $('#submit-btn').prop('disabled', true);
        $('#items-count').text('0 item(s)');
    } else {
        items.forEach((item, index) => {
            const subtotal = item.quantity * item.unit_price;
            const row = `
                <tr class="item-row">
                    <td>
                        <strong>${item.name}</strong>
                        <br>
                        <small class="text-muted">Estoque: ${item.max_stock}</small>
                    </td>
                    <td class="text-center">
                        <input type="number" class="form-control form-control-sm text-center item-quantity-input" 
                               data-index="${index}"
                               value="${item.quantity}" min="1" max="${item.max_stock}"
                               onchange="updateQuantity(${index}, this.value)" style="width: 80px;">
                    </td>
                    <td class="text-end">
                        <strong>R$ ${item.unit_price.toFixed(2).replace('.', ',')}</strong>
                    </td>
                    <td class="text-end">
                        <strong class="text-success">R$ ${subtotal.toFixed(2).replace('.', ',')}</strong>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                onclick="removeItem(${index})" title="Remover">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
            
            // Add hidden inputs to form
            inputsContainer.append(`
                <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}" class="item-quantity-hidden">
                <input type="hidden" name="items[${index}][unit_price]" value="${item.unit_price}">
            `);
        });
        $('#submit-btn').prop('disabled', false);
        $('#items-count').text(`${items.length} item(s)`);
    }
    
    updateTotals();
}

function updateTotals() {
    let subtotalBase = 0;
    let totalTaxes = 0;
    let subtotal = 0;
    
    items.forEach(item => {
        const baseValue = item.unit_price || 0; // For now, unit_price is base value
        const quantity = item.quantity || 0;
        subtotalBase += baseValue * quantity;
        
        // Calculate taxes (this will be calculated on server, but we show estimate)
        // For now, we'll show base value and let server calculate taxes
        subtotal += baseValue * quantity;
    });
    
    const discount = parseFloat($('#discount').val()) || 0;
    const total = subtotal - discount;
    
    $('#subtotal-base').text('R$ ' + subtotalBase.toFixed(2).replace('.', ','));
    $('#total-taxes').text('R$ ' + totalTaxes.toFixed(2).replace('.', ','));
    $('#subtotal').text('R$ ' + subtotal.toFixed(2).replace('.', ','));
    $('#total').text('R$ ' + total.toFixed(2).replace('.', ','));
}

$('#discount').on('input', updateTotals);

$('#client_id').on('change', function() {
    $('#hidden-client-id').val($(this).val());
});

$('#company_id').on('change', function() {
    $('#hidden-company-id').val($(this).val());
});

// Sync quantities from visible inputs to items array
function syncQuantitiesToArray() {
    $('.item-quantity-input').each(function() {
        const index = $(this).data('index');
        const quantity = parseInt($(this).val()) || 1;
        if (items[index]) {
            items[index].quantity = quantity;
        }
    });
}

$('#sale-form').submit(function(e) {
    if (items.length === 0) {
        e.preventDefault();
        showAlert('Adicione pelo menos um produto antes de finalizar a venda.', 'warning');
        return false;
    }
    
    // First, sync all quantities from visible inputs to items array
    syncQuantitiesToArray();
    
    // Update client_id and company_id
    $('#hidden-client-id').val($('#client_id').val());
    $('#hidden-company-id').val($('#company_id').val());
    
    // Recreate all hidden inputs inside the form with current data
    const inputsContainer = $('#items-inputs-container');
    inputsContainer.empty();
    
    items.forEach((item, index) => {
        inputsContainer.append(`
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][unit_price]" value="${item.unit_price}">
        `);
    });
    
    // Verify inputs were created
    const itemInputs = $('input[name^="items["]');
    if (itemInputs.length === 0) {
        e.preventDefault();
        showAlert('Erro ao preparar os dados. Tente novamente.', 'danger');
        return false;
    }
    
    const btn = $('#submit-btn');
    btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Processando...').prop('disabled', true);
});
</script>
@endpush
@endsection
