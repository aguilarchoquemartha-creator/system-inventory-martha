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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ej: 'users.create', 'products.edit'
            $table->string('display_name'); // Ej: 'Crear Usuarios', 'Editar Productos'
            $table->string('module'); // Ej: 'users', 'products', 'sales'
            $table->string('action'); // Ej: 'create', 'read', 'update', 'delete'
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['module', 'action']);
            $table->index(['active', 'module']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
