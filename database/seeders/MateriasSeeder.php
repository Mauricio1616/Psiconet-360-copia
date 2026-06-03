<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Materia;

class MateriasSeeder extends Seeder
{
    public function run(): void
    {
        // ===============================
        // LISTA COMPLETA DE MATERIAS
        // ===============================
        $materias = [

            // ===== 1° SEMESTRE =====
            ['nombre' => 'Filosofía', 'codigo' => 'PSI-101', 'semestre' => 1],
            ['nombre' => 'Estadística I', 'codigo' => 'PSI-102', 'semestre' => 1],
            ['nombre' => 'Sociología I', 'codigo' => 'PSI-103', 'semestre' => 1],
            ['nombre' => 'Antropología Cultural I', 'codigo' => 'PSI-104', 'semestre' => 1],
            ['nombre' => 'Psicología I', 'codigo' => 'PSI-105', 'semestre' => 1],
            ['nombre' => 'Biopsicología', 'codigo' => 'PSI-106', 'semestre' => 1],
            ['nombre' => 'Estrategias de Estudio', 'codigo' => 'PSI-107', 'semestre' => 1],


        ];

        // ===============================
        // GRUPOS
        // ===============================
        $grupos = ['A', 'B'];

        // ===============================
        // REGISTRO AUTOMÁTICO
        // ===============================
        $planes = ['PLAN-148 (ANTIGUO)', 'PLAN 148-2(PLAN NUEVO)'];

        foreach ($materias as $materia) {
            foreach ($grupos as $grupo) {
                Materia::firstOrCreate(
                    [
                        'codigo' => $materia['codigo'],
                        'grupo'  => $grupo,
                        'plan'   => $planes[array_rand($planes)],
                    ],
                    [
                        'nombre'   => $materia['nombre'],
                        'semestre' => $materia['semestre'],
                        'estado'   => true,
                    ]
                );
            }
        }
    }
}
