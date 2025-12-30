<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('persona_area', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('area_id')->constrained('area')->onDelete('cascade'); // CAMBIADO: 'areas' -> 'area'
            $table->timestamps();
            
            $table->unique(['persona_id', 'area_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('persona_area');
    }
};