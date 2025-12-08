<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
        'base_value',
        'icms_amount',
        'ipi_amount',
        'pis_amount',
        'cofins_amount',
        'total_taxes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'base_value' => 'decimal:2',
        'icms_amount' => 'decimal:2',
        'ipi_amount' => 'decimal:2',
        'pis_amount' => 'decimal:2',
        'cofins_amount' => 'decimal:2',
        'total_taxes' => 'decimal:2',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($saleItem) {
            // Calculate subtotal including taxes
            $saleItem->subtotal = $saleItem->quantity * $saleItem->unit_price;
        });
    }
}
