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
        Schema::create('reaccions', function (Blueprint $table) {
            $table->id();
            $table->morphs('reaccionable'); // reactionable_id y reactionable_type
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('tipo'); // like, love, etc.
            $table->timestamps();

            // índice y restricción para 1 reacción por usuario
            $table->unique(['user_id', 'reaccionable_type', 'reaccionable_id']);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reaccions');
    }
};
