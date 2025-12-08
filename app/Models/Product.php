<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'barcode',
        'sku',
        'cost_price',
        'selling_price',
        'stock_quantity',
        'min_stock',
        'supplier_id',
        'unit',
        // Brazilian tax fields
        'ncm',
        'cfop',
        'cest',
        'icms_rate',
        'ipi_rate',
        'pis_rate',
        'cofins_rate',
        'tax_origin',
        'icms_cst',
        'icms_csosn',
        'ipi_cst',
        'pis_cst',
        'cofins_cst',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock' => 'integer',
        'icms_rate' => 'decimal:2',
        'ipi_rate' => 'decimal:2',
        'pis_rate' => 'decimal:2',
        'cofins_rate' => 'decimal:2',
        'tax_origin' => 'integer',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock;
    }
}
