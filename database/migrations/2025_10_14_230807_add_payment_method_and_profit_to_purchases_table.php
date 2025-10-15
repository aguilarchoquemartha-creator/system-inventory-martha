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
        Schema::table('purchases', function (Blueprint $table) {
            $table->foreignId('payment_method_provider_id')->nullable()->after('supplier_id')->constrained('payment_method_providers')->onDelete('set null');
            $table->decimal('unit_cost', 10, 2)->nullable()->after('unit_price'); // Costo real de la unidad
            $table->decimal('profit_margin', 5, 2)->nullable()->after('unit_cost'); // Margen de ganancia en porcentaje
            $table->decimal('total_profit', 10, 2)->nullable()->after('profit_margin'); // Ganancia total de la compra
            // Nota: el campo 'notes' ya existe en la tabla purchases
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['payment_method_provider_id']);
            $table->dropColumn(['payment_method_provider_id', 'unit_cost', 'profit_margin', 'total_profit']);
        });
    }
};
