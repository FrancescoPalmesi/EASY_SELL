<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cnpj',
        'trade_name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'default_icms_rate',
        'default_ipi_rate',
        'default_pis_rate',
        'default_cofins_rate',
        'is_active',
    ];

    protected $casts = [
        'default_icms_rate' => 'decimal:2',
        'default_ipi_rate' => 'decimal:2',
        'default_pis_rate' => 'decimal:2',
        'default_cofins_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
