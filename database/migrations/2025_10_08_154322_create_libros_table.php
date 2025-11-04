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
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // quién subió el libro
            $table->string('tituloLibro');
            $table->string('autorLibro')->nullable();
            $table->string('categoriaLibro')->nullable();
            $table->text('descripcionLibro')->nullable();
            $table->string('portadaLibro')->nullable(); // imagen (jpg, png)
            $table->string('archivoLibro')->nullable(); // ruta del PDF o libro digital
            $table->integer('vistasLibro')->default(0);
            $table->integer('descargasLibro')->default(0);
            $table->enum('estadoLibro', ['borrador', 'publicado', 'archivado'])->nullable();
            // area y asignatura
            $table->string('areaLibro')->nullable();
            $table->string('asignaturaLibro')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
