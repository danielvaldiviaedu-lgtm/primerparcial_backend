<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();                                // id autoincremental
            $table->string('nombre');                    // no nulo
            $table->string('apellido');                  // no nulo
            $table->string('ci', 10)->unique();          // no nulo, 10 caracteres, único
            $table->integer('edad');                     // no nulo
            $table->date('fecha');                       // no nulo (fecha)
            $table->string('sexo', 1)->nullable();       // nulo permitido (M/F/O, por ejemplo)
            $table->boolean('estado')->default(true);    // boolean
            $table->decimal('promedio', 5, 2);           // float/decimal (ej: 87.50)
            $table->timestamps();                        // created_at y updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
