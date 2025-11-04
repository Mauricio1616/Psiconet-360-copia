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
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
               // Relación con usuarios
            $table->foreignId('userId')->constrained('users')->onDelete('cascade');

            // Campos de la consulta
            $table->string('semestreActual')->nullable();
            $table->string('categoriaConsulta');
            $table->text('detalleMotivo')->nullable();
            $table->string('confirmarConsulta');

            // Seguimiento con estados corregidos
            $table->enum('estadoConsulta', ['pendiente', 'atendido', 'rechazado'])
                  ->default('pendiente');
            $table->text('respuestaConsulta')->nullable();
            // usuario que responde
            $table->text('adminResponder')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};
