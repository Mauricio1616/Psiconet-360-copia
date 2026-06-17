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
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('trabajo_id')->constrained('bolsa_trabajos')->onDelete('cascade');
            $table->foreignId('estudiante_id')->constrained('users')->onDelete('cascade');
            $table->string('curriculum');
            $table->string('cartaPresentacion')->nullable();
            $table->string('estadoPostulacion')->default('Pendiente'); // Pendiente, Revisado, Seleccionado, Rechazado
            $table->timestamps();

            // Un usuario solo puede postular una vez por oferta
            $table->unique(['trabajo_id', 'estudiante_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
    }
};
