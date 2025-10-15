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
        $tables = ['products', 'categories', 'suppliers', 'customers', 'sales', 'purchases', 'invoices', 'payment_methods'];
        
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->foreignId('created_by')->nullable()->after('created_at')->constrained('users')->onDelete('set null');
                $table->foreignId('updated_by')->nullable()->after('updated_at')->constrained('users')->onDelete('set null');
                $table->foreignId('deleted_by')->nullable()->after('updated_by')->constrained('users')->onDelete('set null');
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['products', 'categories', 'suppliers', 'customers', 'sales', 'purchases', 'invoices', 'payment_methods'];
        
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign(['created_by']);
                $table->dropForeign(['updated_by']);
                $table->dropForeign(['deleted_by']);
                $table->dropColumn(['created_by', 'updated_by', 'deleted_by', 'deleted_at']);
            });
        }
    }
};
