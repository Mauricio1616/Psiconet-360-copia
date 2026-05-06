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
        Schema::create('inscripcions', function (Blueprint $table) {
            $table->id();
            // relacion con usuario
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // relacion con materia
            $table->foreignId('materia_id')->constrained('materias')->cascadeOnDelete();
            // estado
            $table->boolean('estado')->default(true);
            //soft delete
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripcions');
    }
};
