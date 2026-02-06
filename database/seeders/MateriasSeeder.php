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

            // ===== 2° SEMESTRE =====
            ['nombre' => 'Epistemología', 'codigo' => 'PSI-201', 'semestre' => 2],
            ['nombre' => 'Estadística II', 'codigo' => 'PSI-202', 'semestre' => 2],
            ['nombre' => 'Sociología II', 'codigo' => 'PSI-203', 'semestre' => 2],
            ['nombre' => 'Antropología Cultural II', 'codigo' => 'PSI-204', 'semestre' => 2],
            ['nombre' => 'Psicología II', 'codigo' => 'PSI-205', 'semestre' => 2],
            ['nombre' => 'Psicofisiología', 'codigo' => 'PSI-206', 'semestre' => 2],

            // ===== 3° SEMESTRE =====
            ['nombre' => 'Investigación I', 'codigo' => 'PSI-301', 'semestre' => 3],
            ['nombre' => 'Psicología Social', 'codigo' => 'PSI-302', 'semestre' => 3],
            ['nombre' => 'Psicología Etnopsicológica', 'codigo' => 'PSI-303', 'semestre' => 3],
            ['nombre' => 'Desarrollo Humano I', 'codigo' => 'PSI-304', 'semestre' => 3],
            ['nombre' => 'Teorías y Sistemas I', 'codigo' => 'PSI-305', 'semestre' => 3],
            ['nombre' => 'Neuropsicología I', 'codigo' => 'PSI-306', 'semestre' => 3],
            ['nombre' => 'Aprendizaje', 'codigo' => 'PSI-307', 'semestre' => 3],

            // ===== 4° SEMESTRE =====
            ['nombre' => 'Investigación II', 'codigo' => 'PSI-401', 'semestre' => 4],
            ['nombre' => 'Psicología Grupal', 'codigo' => 'PSI-402', 'semestre' => 4],
            ['nombre' => 'Desarrollo Humano II', 'codigo' => 'PSI-403', 'semestre' => 4],
            ['nombre' => 'Teorías y Sistemas II', 'codigo' => 'PSI-404', 'semestre' => 4],
            ['nombre' => 'Neuropsicología II', 'codigo' => 'PSI-405', 'semestre' => 4],
            ['nombre' => 'Etología', 'codigo' => 'PSI-406', 'semestre' => 4],

            // ===== 5° SEMESTRE =====
            ['nombre' => 'Investigación III', 'codigo' => 'PSI-501', 'semestre' => 5],
            ['nombre' => 'Comportamiento Humano', 'codigo' => 'PSI-502', 'semestre' => 5],
            ['nombre' => 'Psicología de la Personalidad', 'codigo' => 'PSI-503', 'semestre' => 5],
            ['nombre' => 'Evaluación Psicológica I', 'codigo' => 'PSI-504', 'semestre' => 5],
            ['nombre' => 'Psicopatología I', 'codigo' => 'PSI-505', 'semestre' => 5],
            ['nombre' => 'Psicología Cognitiva I', 'codigo' => 'PSI-506', 'semestre' => 5],

            // ===== 6° SEMESTRE =====
            ['nombre' => 'Investigación IV', 'codigo' => 'PSI-601', 'semestre' => 6],
            ['nombre' => 'Diagnóstico de la Personalidad', 'codigo' => 'PSI-602', 'semestre' => 6],
            ['nombre' => 'Psicología de la Personalidad II', 'codigo' => 'PSI-603', 'semestre' => 6],
            ['nombre' => 'Evaluación Psicológica II', 'codigo' => 'PSI-604', 'semestre' => 6],
            ['nombre' => 'Psicopatología II', 'codigo' => 'PSI-605', 'semestre' => 6],
            ['nombre' => 'Psicoanálisis', 'codigo' => 'PSI-606', 'semestre' => 6],
            ['nombre' => 'Psicología Cognitiva II', 'codigo' => 'PSI-607', 'semestre' => 6],

            // ===== 7° SEMESTRE =====
            ['nombre' => 'Investigación V', 'codigo' => 'PSI-701', 'semestre' => 7],
            ['nombre' => 'Proyectos I', 'codigo' => 'PSI-702', 'semestre' => 7],
            ['nombre' => 'Técnicas de Intervención Social', 'codigo' => 'PSI-703', 'semestre' => 7],
            ['nombre' => 'Técnicas Proyectivas', 'codigo' => 'PSI-704', 'semestre' => 7],
            ['nombre' => 'Técnicas de Intervención Clínica', 'codigo' => 'PSI-705', 'semestre' => 7],
            ['nombre' => 'Técnicas de Intervención Educativa', 'codigo' => 'PSI-706', 'semestre' => 7],

            // ===== 8° SEMESTRE =====
            ['nombre' => 'Investigación VI', 'codigo' => 'PSI-801', 'semestre' => 8],
            ['nombre' => 'Proyectos II', 'codigo' => 'PSI-802', 'semestre' => 8],
            ['nombre' => 'Psicodiagnóstico', 'codigo' => 'PSI-803', 'semestre' => 8],
            ['nombre' => 'Técnicas de Intervención Social II', 'codigo' => 'PSI-804', 'semestre' => 8],
            ['nombre' => 'Técnicas de Intervención Clínica II', 'codigo' => 'PSI-805', 'semestre' => 8],
            ['nombre' => 'Técnicas de Intervención Educativa II', 'codigo' => 'PSI-806', 'semestre' => 8],

            // ===== 9° SEMESTRE =====
            ['nombre' => 'Ética Profesional', 'codigo' => 'PSI-901', 'semestre' => 9],
            ['nombre' => 'Abordaje Clínico', 'codigo' => 'PSI-902', 'semestre' => 9],
            ['nombre' => 'Abordaje Educativo', 'codigo' => 'PSI-903', 'semestre' => 9],
            ['nombre' => 'Abordaje Social', 'codigo' => 'PSI-904', 'semestre' => 9],

            // ===== 10° SEMESTRE =====
            ['nombre' => 'Ética Profesional II', 'codigo' => 'PSI-1001', 'semestre' => 10],
            ['nombre' => 'Abordaje Clínico II', 'codigo' => 'PSI-1002', 'semestre' => 10],
            ['nombre' => 'Abordaje Educativo II', 'codigo' => 'PSI-1003', 'semestre' => 10],
            ['nombre' => 'Abordaje Social II', 'codigo' => 'PSI-1004', 'semestre' => 10],

            // ===== ELECTIVAS Y TALLERES =====
            ['nombre' => 'Electiva I Lenguaje', 'codigo' => 'PSI-E01', 'semestre' => 11],
            ['nombre' => 'Electiva II Grupal', 'codigo' => 'PSI-E02', 'semestre' => 11],
            ['nombre' => 'Electiva III Grupal', 'codigo' => 'PSI-E03', 'semestre' => 11],
            ['nombre' => 'Electiva IV Técnica', 'codigo' => 'PSI-E04', 'semestre' => 11],
            ['nombre' => 'Taller I Psicoanálisis', 'codigo' => 'PSI-T01', 'semestre' => 11],
            ['nombre' => 'Taller II Educativo', 'codigo' => 'PSI-T02', 'semestre' => 11],
            ['nombre' => 'Taller III Orientación', 'codigo' => 'PSI-T03', 'semestre' => 11],
            ['nombre' => 'Taller IV', 'codigo' => 'PSI-T04', 'semestre' => 11],
        ];

        // ===============================
        // GRUPOS
        // ===============================
        $grupos = ['A', 'B'];

        // ===============================
        // REGISTRO AUTOMÁTICO
        // ===============================
        foreach ($materias as $materia) {
            foreach ($grupos as $grupo) {
                Materia::firstOrCreate(
                    [
                        'codigo' => $materia['codigo'],
                        'grupo'  => $grupo,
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
