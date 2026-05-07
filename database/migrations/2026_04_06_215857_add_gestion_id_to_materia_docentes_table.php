<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('materia_docentes', 'gestion_id')) {
            Schema::table('materia_docentes', function (Blueprint $table) {
                $table->foreignId('gestion_id')
                      ->nullable()
                      ->constrained('gestions') // 👈 importante
                      ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('materia_docentes', function (Blueprint $table) {
            $table->dropForeign(['gestion_id']);
            $table->dropColumn('gestion_id');
        });
    }
};