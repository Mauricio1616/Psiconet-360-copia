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
        Schema::create('pasantias', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('imagenPasantia')->nullable();
            $table->string('empresaPasantia');
            $table->string('cargoPasantia');
            $table->string('horarioPasantia');
            $table->text('descripcionPasantia');
            $table->string('ubicacionPasantia');
            $table->string('numeroWhatsappPasantia')->nullable();
            $table->string('correoElectronicoPasantia');
            $table->text('requisitosPasantia');
            $table->enum('estadoPasantia', ['Activa', 'Inactiva', 'Finalizada'])->default('Activa');
            $table->dateTime('fechaPublicacion')->nullable();
            $table->dateTime('fechaExpiracion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasantias');
    }
};
