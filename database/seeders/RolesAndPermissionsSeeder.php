<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Materia;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web'; // Jetstream usa web

        // Crear roles
        $adminRole = Role::firstOrCreate(['name' => 'administrador', 'guard_name' => $guard]);
        $estudianteRole = Role::firstOrCreate(['name' => 'estudiante', 'guard_name' => $guard]);
        $docenteRole = Role::firstOrCreate(['name' => 'docente', 'guard_name' => $guard]);
        $administrativoRole = Role::firstOrCreate(['name' => 'administrativo', 'guard_name' => $guard]);

        // Crear permisos con descripción
        $permisos = [

            'cambiar-panel-admin' => 'Permite cambiar al panel de administración-estudiante',

            'crear-roles' => 'Permite crear nuevos roles',
            'crear-usuarios' => 'Permite agregar nuevos usuarios al sistema',

            'editar-roles' => 'Permite modificar los roles existentes',
            'editar-usuarios' => 'Permite modificar los datos de los usuarios',

            'eliminar-roles' => 'Permite eliminar roles',
            'eliminar-usuarios' => 'Permite borrar usuarios del sistema',

            'responder-consultas' => 'Permite responder consultas de los usuarios',

            'ruta-biblioteca-administrador' => 'Permite ingresar al modulo de Biblioteca en el panel administrador',
            'ruta-consultas-administrador' => 'Permite ingresar al modulo de consultas en el panel administrador',
            'ruta-documentos-formales-administrador' => 'Permite ingresar al modulo de Documentos formales',
            'ruta-encuestas-administrador' => 'Permite ingresar al modulo de encuestas en el panel administrador',
            'ruta-estudiantes-administrador' => 'Permite ingresar al modulo de estudiantes en el panel administrador',
            'ruta-roles-administrador' => 'Permite ingresar al modulo de roles en el panel administrador',
            'ruta-usuarios-administrador' => 'Permite ingresar al modulo de usuario en el panel administrador',
            'ruta-memoria-administrador' => 'Permite ingresar al modulo de memoria en el panel administrador',
            'ruta-boletin-administrador' => 'Permite ingresar al modulo de boletin en el panel administrador',

            'subir-libro-biblioteca-vista-estudiante' => 'Permite subir libros en la vista de Estudiante',

            'ver-consultas' => 'Permite visualizar las consultas enviadas por los usuarios',
            'ver-roles' => 'Permite ver los roles existentes',
            'ver-usuarios' => 'Permite visualizar la lista de usuarios',
            // memoria

        ];

        foreach ($permisos as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => $guard],
                ['description' => $description] // Aquí agregamos la descripción
            );
        }

        // Asignar permisos a los roles
        $adminRole->syncPermissions(Permission::all()); // Todos los permisos
        
        $administrativoRole->syncPermissions(Permission::whereIn('name', ['ver usuarios', 'ver roles', 'ver consultas'])->get());
        $docenteRole->syncPermissions(Permission::whereIn('name', ['ver consultas', 'responder consultas'])->get());
        $estudianteRole->syncPermissions(Permission::whereIn('name', ['ver consultas'])->get());

        // Crear usuarios y asignar roles
        $users = [
            ['name' => 'Admin', 'apellido' => 'Wild', 'numWhatsapp' => '77074713', 'numeroCi' => '12345678', 'registroUniversitario' => '9795157', 'email' => 'adm@psiconet.com', 'role' => $adminRole],
            ['name' => 'Administrativo', 'apellido' => 'Demo', 'numWhatsapp' => '77074713', 'numeroCi' => '97951572', 'registroUniversitario' => '97951572', 'email' => 'adm2@psiconet.com', 'role' => $administrativoRole],
            ['name' => 'Estudiante', 'apellido' => 'Demo', 'numWhatsapp' => '77074713', 'numeroCi' => '87654321', 'registroUniversitario' => '20252025', 'email' => 'est@psiconet.com', 'role' => $estudianteRole],
            ['name' => 'Docente', 'apellido' => 'Demo', 'numWhatsapp' => '77074713', 'numeroCi' => '11223344', 'registroUniversitario' => '30303030', 'email' => 'docente@psiconet.com', 'role' => $docenteRole],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'apellido' => $u['apellido'],
                    'numWhatsapp' => $u['numWhatsapp'],
                    'numeroCi' => $u['numeroCi'],
                    'registroUniversitario' => $u['registroUniversitario'],
                    'password' => Hash::make('12345678'),
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$u['role']]); // Asignar rol seguro
        }
    }
}
