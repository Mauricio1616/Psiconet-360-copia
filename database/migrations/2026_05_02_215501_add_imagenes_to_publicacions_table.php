<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Añadir la nueva columna 'imagenes' (JSON)
        Schema::table('publicacions', function (Blueprint $table) {
            $table->json('imagenes')->nullable()->after('imagenPost');
        });

        // 2. Migrar los datos existentes (de imagenPost a imagenes)
        DB::table('publicacions')->whereNotNull('imagenPost')->chunkById(100, function ($posts) {
            foreach ($posts as $post) {
                DB::table('publicacions')
                    ->where('id', $post->id)
                    ->update([
                        'imagenes' => json_encode([$post->imagenPost])
                    ]);
            }
        });

        // 3. Eliminar la columna antigua
        Schema::table('publicacions', function (Blueprint $table) {
            $table->dropColumn('imagenPost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Añadir la columna antigua
        Schema::table('publicacions', function (Blueprint $table) {
            $table->string('imagenPost')->nullable()->after('imagenes');
        });

        // 2. Migrar los datos de vuelta (solo la primera imagen)
        DB::table('publicacions')->whereNotNull('imagenes')->chunkById(100, function ($posts) {
            foreach ($posts as $post) {
                $imagenes = json_decode($post->imagenes, true);
                $primeraImagen = (is_array($imagenes) && count($imagenes) > 0) ? $imagenes[0] : null;
                
                DB::table('publicacions')
                    ->where('id', $post->id)
                    ->update([
                        'imagenPost' => $primeraImagen
                    ]);
            }
        });

        // 3. Eliminar la columna nueva
        Schema::table('publicacions', function (Blueprint $table) {
            $table->dropColumn('imagenes');
        });
    }
};
