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
        Schema::create('revista_cientificas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable()->unique();
            $table->string('tituloRevista');
            $table->text('descripcionRevista');
            $table->string('autorRevista');
            $table->string('imgRevista')->nullable();
            $table->string('enlaceRevista')->nullable();
            $table->string('pdfRevista')->nullable();
            $table->string('estadoRevista');
            $table->text('staff')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revista_cientificas');
    }
};
