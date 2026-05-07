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
        Schema::create('hashtag_publicacion', function (Blueprint $table) {
            $table->foreignId('hashtag_id')->constrained()->onDelete('cascade');
            $table->foreignId('publicacion_id')->constrained('publicacions')->onDelete('cascade');
            $table->primary(['hashtag_id', 'publicacion_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hashtag_publicacion');
    }
};
