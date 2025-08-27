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
        Schema::create('datos', function (Blueprint $table) {
            $table->id(); // id autoincremental
            $table->string('nombre_empresa'); // nombre de la empresa
            $table->integer('numero_empleado'); // número de empleado
            $table->string('ubicacion'); // ubicación
            $table->string('ciudad'); // ciudad
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datos');
    }
};
