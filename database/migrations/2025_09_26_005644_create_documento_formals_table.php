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
        Schema::create('documento_formals', function (Blueprint $table) {
            $table->id();
            $table->string('documentoDF');
            $table->string('caratulaDF')->nullable();
            $table->string('tituloDF');
            $table->text('descripcionDF')->nullable();
            $table->enum('estadoDF', ['borrador', 'publicado', 'archivado'])->default('borrador');
            // usuario que crea el documento
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_formals');
    }
};
