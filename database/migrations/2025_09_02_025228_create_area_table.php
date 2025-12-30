<?php
// database/migrations/xxxx_create_area_table.php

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
        Schema::create('area', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 200)->unique();
            $table->integer('piso')->comment('Piso donde se ubica el área (1-10)');
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('jefe_id')->nullable()->comment('Persona que es jefe de esta área');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();

            // Relaciones
            $table->foreign('jefe_id')->references('id')->on('personas')->onDelete('set null');
            
            // Índices
            $table->index(['estado']);
            $table->index(['piso']);
            $table->unique(['jefe_id']); // Una persona solo puede ser jefe de un área
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area');
    }
};