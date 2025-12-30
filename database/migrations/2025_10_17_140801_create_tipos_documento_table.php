<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tipos_documento', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 255);
            $table->text('descripcion')->nullable();
            $table->enum('categoria', [
                'administrativo', 
                'legal', 
                'tecnico', 
                'financiero', 
                'personal', 
                'comunicacion', 
                'otro'
            ])->default('administrativo');
            $table->boolean('requiere_firma')->default(false);
            $table->integer('orden')->default(1);
            $table->string('prefijo_numeracion', 10)->nullable();
            $table->enum('formato_numeracion', ['secuencial', 'anual', 'mensual'])->default('secuencial');
            $table->boolean('activo')->default(true);
            
            // Campos para archivos PDF
            $table->string('archivo_plantilla')->nullable();
            $table->string('archivo_firmado')->nullable();
            $table->timestamp('fecha_firma')->nullable();
            $table->text('motivo_firma')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index('codigo');
            $table->index('categoria');
            $table->index('activo');
            $table->index('orden');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tipos_documento');
    }
};