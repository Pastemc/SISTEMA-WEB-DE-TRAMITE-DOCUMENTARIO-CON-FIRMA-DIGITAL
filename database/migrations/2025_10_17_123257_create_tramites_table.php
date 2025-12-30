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
        Schema::create('tramites', function (Blueprint $table) {
            $table->id();
            $table->string('numero_tramite')->unique();
            $table->string('tipo_documento');
            $table->string('asunto');
            $table->text('descripcion')->nullable();
            
            // Áreas origen y destino (como códigos o IDs según tu estructura)
            $table->string('area_origen');
            $table->string('area_destino');
            
            // Rutas de archivos - almacenados en carpetas diferentes
            $table->string('archivo_original')->nullable(); // tramites/sin_firma/
            $table->string('archivo_firmado')->nullable();  // tramites/firmados/
            
            // Control de firma digital
            $table->boolean('tiene_firma_digital')->default(false);
            
            // Estados del trámite
            $table->enum('estado', [
                'pendiente', 
                'en_proceso', 
                'firmado', 
                'finalizado', 
                'rechazado'
            ])->default('pendiente');
            
            // Usuario que creó el trámite
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('admin_users')
                  ->onDelete('set null');
            
            // Metadatos adicionales de firma
            $table->timestamp('fecha_firma')->nullable();
            $table->json('metadatos_firma')->nullable();
            
            // Timestamps automáticos
            $table->timestamps();
            $table->softDeletes(); // Para borrado lógico
            
            // Índices para optimizar búsquedas
            $table->index('numero_tramite');
            $table->index('tipo_documento');
            $table->index('estado');
            $table->index('area_origen');
            $table->index('area_destino');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramites');
    }
};