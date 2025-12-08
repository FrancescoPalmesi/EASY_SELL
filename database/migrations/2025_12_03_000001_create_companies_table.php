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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('cnpj')->unique();
            $table->string('trade_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            // Default tax rates for the company
            $table->decimal('default_icms_rate', 5, 2)->default(0); // ICMS default rate
            $table->decimal('default_ipi_rate', 5, 2)->default(0); // IPI default rate
            $table->decimal('default_pis_rate', 5, 2)->default(0); // PIS default rate
            $table->decimal('default_cofins_rate', 5, 2)->default(0); // COFINS default rate
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
