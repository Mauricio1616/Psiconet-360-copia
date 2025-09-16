<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class CheckUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:check-roles {--fix : Automatically fix users without roles}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verificar y opcionalmente arreglar los roles de los usuarios';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Verificando usuarios y sus roles...');
        $this->line('==========================================');

        $users = User::with('roles')->get();
        $usersWithoutRoles = [];

        foreach ($users as $user) {
            $roles = $user->getRoleNames();
            $rolesList = $roles->isEmpty() ? '[SIN ROLES]' : $roles->implode(', ');
            
            $this->line("• {$user->name} ({$user->email}): {$rolesList}");
            
            if ($roles->isEmpty()) {
                $usersWithoutRoles[] = $user;
            }
        }

        $this->line('');
        $this->info("Total de usuarios: {$users->count()}");
        $this->warn("Usuarios sin roles: " . count($usersWithoutRoles));

        if (count($usersWithoutRoles) > 0 && $this->option('fix')) {
            $this->line('');
            $this->info('Asignando rol "estudiante" a usuarios sin roles...');
            
            foreach ($usersWithoutRoles as $user) {
                $user->assignRole('estudiante');
                $this->info("✓ Asignado rol estudiante a: {$user->name}");
            }
            
            $this->success('¡Roles asignados correctamente!');
        } elseif (count($usersWithoutRoles) > 0) {
            $this->line('');
            $this->warn('Para asignar automáticamente el rol "estudiante" a usuarios sin roles, usa:');
            $this->line('php artisan users:check-roles --fix');
        }

        return 0;
    }
}
