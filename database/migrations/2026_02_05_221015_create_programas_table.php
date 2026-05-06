<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materia_id')->constrained()->cascadeOnDelete();
            $table->string('facultad');
            $table->string('carrera');
            $table->string('semestre');
            $table->text('prerrequisitos')->nullable();
            $table->text('justificacion')->nullable();
            $table->text('competenciaGeneral')->nullable();
            $table->text('saber')->nullable();
            $table->text('hacer')->nullable();
            $table->text('ser')->nullable();
            $table->text('compartir')->nullable();
            $table->text('evaluacion')->nullable();
            $table->text('bibliografia')->nullable();
            $table->boolean('estado')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programas');
    }
};
