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
        Schema::create('memorias', function (Blueprint $table) {
            $table->id();
            $table->string('tituloMemoria');
            $table->text('descripcionMemoria');
            $table->string('autorMemoria');
            $table->string('imgMemoria')->nullable();
            $table->string('enlaceMemoria')->nullable();
            $table->string('pdfMemoria')->nullable();
            $table->string('estadoMemoria');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memorias');
    }
};
