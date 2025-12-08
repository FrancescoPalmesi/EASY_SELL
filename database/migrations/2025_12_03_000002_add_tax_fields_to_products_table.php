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
        Schema::table('products', function (Blueprint $table) {
            // Brazilian tax identification
            $table->string('ncm')->nullable()->after('unit'); // NCM - Nomenclatura Comum do Mercosul
            $table->string('cfop')->nullable()->after('ncm'); // CFOP - Código Fiscal de Operações e Prestações
            $table->string('cest')->nullable()->after('cfop'); // CEST - Código Especificador da Substituição Tributária
            
            // Tax rates (percentages)
            $table->decimal('icms_rate', 5, 2)->default(0)->after('cest'); // ICMS rate
            $table->decimal('ipi_rate', 5, 2)->default(0)->after('icms_rate'); // IPI rate
            $table->decimal('pis_rate', 5, 2)->default(0)->after('ipi_rate'); // PIS rate
            $table->decimal('cofins_rate', 5, 2)->default(0)->after('pis_rate'); // COFINS rate
            
            // Tax origin (0-8)
            $table->integer('tax_origin')->default(0)->after('cofins_rate'); // 0=Nacional, 1-8=Importado
            
            // ICMS specific
            $table->string('icms_cst')->nullable()->after('tax_origin'); // ICMS CST (Código de Situação Tributária)
            $table->string('icms_csosn')->nullable()->after('icms_cst'); // ICMS CSOSN (for Simples Nacional)
            
            // IPI specific
            $table->string('ipi_cst')->nullable()->after('icms_csosn'); // IPI CST
            
            // PIS/COFINS specific
            $table->string('pis_cst')->nullable()->after('ipi_cst'); // PIS CST
            $table->string('cofins_cst')->nullable()->after('pis_cst'); // COFINS CST
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
