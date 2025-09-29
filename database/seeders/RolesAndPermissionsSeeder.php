<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear roles
        $adminRole = Role::create(['name' => 'administrador']);
        $estudianteRole = Role::create(['name' => 'estudiante']);
        $docenteRole = Role::create(['name' => 'docente']);
        $administrativoRole = Role::create(['name' => 'administrativo']);

        // Crear usuario administrador por defecto
        $admin = User::create([
            'name' => 'Admin',
            'apellido' => 'Wild',
            'numWhatsapp' => '77074713',
            'numeroCi' => '12345678',
            'email' => 'adm@psiconet.com',
            'registroUniversitario' => '9795157',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);

        // Asignar rol de administrador
        $admin->assignRole('administrador');

        // Crear un usuario estudiante de ejemplo
        $estudiante = User::create([
            'name' => 'Estudiante',
            'apellido' => 'Demo',
            'numWhatsapp' => '77074713',
            'numeroCi' => '87654321',
            'registroUniversitario' => '20252025',
            'email' => 'est@psiconet.com',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);

        // Asignar rol de estudiante
        $estudiante->assignRole('estudiante');

        // Crear un usuario docente de ejemplo
        $docente = User::create([
            'name' => 'Docente',
            'apellido' => 'Demo',
            'numWhatsapp' => '77074713',
            'numeroCi' => '11223344',
            'registroUniversitario' => '30303030',
            'email' => 'docente@psiconet.com',
            'password' => Hash::make('12345678'),
            'email_verified_at' => now(),
        ]);
        // Asignar rol de docente
        $docente->assignRole('docente');
    }
}
