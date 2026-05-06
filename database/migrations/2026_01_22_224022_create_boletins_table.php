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
        Schema::create('boletins', function (Blueprint $table) {
            $table->id();
            $table->string('tituloBoletin');
            $table->text('descripcionBoletin');
            $table->string('autorBoletin');
            $table->string('imgBoletin')->nullable();
            $table->string('enlaceBoletin')->nullable();
            $table->string('pdfBoletin')->nullable();
            $table->string('estadoBoletin');
            // $table->string('slug')->nullable()->unique()->after('id');
            $table->string('slug')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boletins');
    }
};
