<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    public $errores = []; // Guardará errores de la importación

    public function model(array $row)
    {
        // Convertir claves a minúsculas y sin espacios
        $row = collect($row)->mapWithKeys(fn($value, $key) => [
            strtolower(str_replace(' ', '_', $key)) => $value
        ])->toArray();

        // Campos obligatorios
        $nombre = $row['nombre'] ?? null;
        $apellido = $row['apellido'] ?? null;
        $registro = $row['registrouniversitario'] ?? $row['registro_universitario'] ?? null;
        $numeroCi = $row['numeroci'] ?? $row['numero_ci'] ?? null;

        // Validar obligatorios
        if (!$nombre || !$apellido || !$registro || !$numeroCi) {
            $this->errores[] = "Fila incompleta (faltan datos obligatorios): " . json_encode($row);
            return null;
        }

        // Validar duplicados
        if (User::where('numeroCi', $numeroCi)->exists() || User::where('registroUniversitario', $registro)->exists()) {
            $this->errores[] = "Usuario duplicado: " . json_encode($row);
            return null;
        }

        // Crear usuario
        $user = User::create([
            'name' => $nombre,
            'apellido' => $apellido,
            'numWhatsapp' => $row['whatsapp'] ?? '',
            'email' => $row['email'] ?? '',
            'registroUniversitario' => $registro,
            'numeroCi' => $numeroCi,
            'password' => Hash::make($numeroCi),
        ]);

        // Asignar rol estudiante si no lo tiene
        if (!$user->hasRole('estudiante')) {
            $user->assignRole('estudiante');
        }

        return $user;
    }
}
