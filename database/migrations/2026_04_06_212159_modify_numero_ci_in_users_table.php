<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Primero quitar el unique
            $table->dropUnique(['numeroCi']);

            // Luego modificar a nullable
            $table->string('numeroCi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Volver a no nullable y unique
            $table->string('numeroCi')->nullable(false)->change();
            $table->unique('numeroCi');
        });
    }
};
