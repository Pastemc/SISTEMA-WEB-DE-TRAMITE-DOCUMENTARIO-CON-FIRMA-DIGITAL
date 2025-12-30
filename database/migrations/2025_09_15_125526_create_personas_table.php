<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personas', function (Blueprint $table) { // Cambiar a 'personas'
            $table->id();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('documento', 20)->unique()->comment('DNI, Carnet de extranjería, etc.');
            $table->string('telefono', 20)->nullable();
            $table->string('email', 150)->nullable()->unique();
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();

            $table->index(['estado']);
            $table->index(['nombres', 'apellidos']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personas'); // Cambiar a 'personas'
    }
};