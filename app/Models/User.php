<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'can_access_products',
        'can_access_suppliers',
        'can_access_companies',
        'can_access_clients',
        'can_access_stock',
        'can_access_sales',
        'can_access_reports',
        'can_manage_users',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'can_access_products' => 'boolean',
        'can_access_suppliers' => 'boolean',
        'can_access_companies' => 'boolean',
        'can_access_clients' => 'boolean',
        'can_access_stock' => 'boolean',
        'can_access_sales' => 'boolean',
        'can_access_reports' => 'boolean',
        'can_manage_users' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function stockMovements()
    {
        return $this->hasMany(\App\Models\StockMovement::class);
    }

    public function sales()
    {
        return $this->hasMany(\App\Models\Sale::class);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user has permission to access a resource
     */
    public function canAccess(string $resource): bool
    {
        if ($this->isAdmin()) {
            return true; // Admin has access to everything
        }

        $permissionMap = [
            'products' => 'can_access_products',
            'suppliers' => 'can_access_suppliers',
            'companies' => 'can_access_companies',
            'clients' => 'can_access_clients',
            'stock' => 'can_access_stock',
            'sales' => 'can_access_sales',
            'reports' => 'can_access_reports',
            'users' => 'can_manage_users',
        ];

        $permission = $permissionMap[$resource] ?? null;
        return $permission ? $this->$permission : false;
    }
}
