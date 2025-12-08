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
        Schema::table('sale_items', function (Blueprint $table) {
            // Base value (price without taxes)
            $table->decimal('base_value', 10, 2)->default(0)->after('unit_price');
            
            // Tax amounts
            $table->decimal('icms_amount', 10, 2)->default(0)->after('base_value');
            $table->decimal('ipi_amount', 10, 2)->default(0)->after('icms_amount');
            $table->decimal('pis_amount', 10, 2)->default(0)->after('ipi_amount');
            $table->decimal('cofins_amount', 10, 2)->default(0)->after('pis_amount');
            
            // Total taxes
            $table->decimal('total_taxes', 10, 2)->default(0)->after('cofins_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn([
                'base_value',
                'icms_amount',
                'ipi_amount',
                'pis_amount',
                'cofins_amount',
                'total_taxes',
            ]);
        });
    }
};
