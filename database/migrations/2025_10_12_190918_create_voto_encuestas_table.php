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
        Schema::create('voto_encuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained()->onDelete('cascade');
            $table->foreignId('opcion_id')->constrained('opcion_encuestas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // quien votó


            // Evitar votos duplicados por usuario en la misma encuesta
            $table->unique(['encuesta_id', 'user_id'], 'unique_user_encuesta');
             $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voto_encuestas');
    }
};
