<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'manager', 'seller', 'viewer'])->default('viewer')->after('email');
            $table->boolean('can_access_products')->default(true)->after('role');
            $table->boolean('can_access_suppliers')->default(true)->after('can_access_products');
            $table->boolean('can_access_companies')->default(false)->after('can_access_suppliers');
            $table->boolean('can_access_clients')->default(true)->after('can_access_companies');
            $table->boolean('can_access_stock')->default(true)->after('can_access_clients');
            $table->boolean('can_access_sales')->default(true)->after('can_access_stock');
            $table->boolean('can_access_reports')->default(false)->after('can_access_sales');
            $table->boolean('can_manage_users')->default(false)->after('can_access_reports');
            $table->boolean('is_active')->default(true)->after('can_manage_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
