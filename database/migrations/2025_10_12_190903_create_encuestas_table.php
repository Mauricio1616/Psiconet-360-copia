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
        Schema::create('encuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // quien creó la encuesta
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['borrador', 'activa', 'cerrada'])->default('borrador');
            $table->timestamp('fecha_inicio')->nullable();
            $table->timestamp('fecha_fin')->nullable();
            $table->boolean('permite_multiple_voto')->default(false); // si permite votar múltiples opciones
            $table->boolean('es_anonima')->default(false); // si los votos son anónimos
            $table->integer('total_votos')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encuestas');
    }
};
