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
        Schema::create('bolsa_trabajos', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('imagenOferta')->nullable();
            $table->string('empresaTrabajo');
            $table->string('cargoTrabajo');
            $table->string('tipoContrato'); // Tiempo Completo, Medio Tiempo, Temporal, Prácticas, Freelance
            $table->string('salarioTrabajo')->nullable();
            $table->string('horarioTrabajo');
            $table->text('descripcionTrabajo');
            $table->text('funcionesTrabajo');
            $table->text('requisitosTrabajo');
            $table->string('ubicacionTrabajo');
            $table->string('numeroWhatsappTrabajo')->nullable();
            $table->string('correoElectronicoTrabajo');
            $table->date('fechaLimitePostulacion')->nullable();
            $table->string('estadoTrabajo')->default('Activa'); // Activa, Inactiva, Cerrada
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bolsa_trabajos');
    }
};
