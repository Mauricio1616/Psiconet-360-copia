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
        Schema::create('publicacions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('contenidoPost');
            $table->string('imagenPost')->nullable();
            // estado
            $table->enum('estadoPost', ['borrador', 'publicado', 'archivado'])->nullable();
            // si lo reportan
            $table->boolean('reportadoPost')->default(false)->nullable();
            // descripcion del reporte
            $table->text('descripcionReportePost')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicacions');
    }
};
