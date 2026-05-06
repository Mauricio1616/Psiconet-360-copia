<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;


class UsersImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public $registrados = [];

    public function model(array $row)
    {
        // Normalizar claves (minúsculas y sin espacios)
        $row = collect($row)->mapWithKeys(fn($value, $key) => [
            strtolower(str_replace(' ', '_', $key)) => $value
        ])->toArray();

        // Crear usuario
        $user = User::create([
            'name' => $row['nombre'],
            'apellido' => $row['apellido'],
            'numWhatsapp' => $row['whatsapp'] ?? '',
            'email' => $row['email'] ?? null,
            'registroUniversitario' => $row['registrouniversitario'] ?? $row['registro_universitario'],
            'numeroCi' => $row['numeroci'] ?? $row['numero_ci'],
            'password' => Hash::make($row['numeroci'] ?? '123456'),
        ]);

        // El rol 'estudiante' se asigna en el booted() del modelo User.

        // Registrar como exitoso
        $this->registrados[] = [
            'nombre' => $user->name . ' ' . $user->apellido,
            'registro' => $user->registroUniversitario,
        ];

        return $user;
    }

    public function rules(): array
    {
        return [
            '*.nombre' => 'required|string|max:255',
            '*.apellido' => 'required|string|max:255',
            '*.numeroci' => 'required|numeric',
            '*.registrouniversitario' => 'required|unique:users,registroUniversitario',
            '*.email' => 'nullable|email|unique:users,email',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.nombre.required' => 'El nombre es obligatorio.',
            '*.apellido.required' => 'El apellido es obligatorio.',
            '*.numeroci.required' => 'El número de CI es obligatorio.',
            '*.numeroci.unique' => 'El número de CI ya existe en la base de datos.',
            '*.registrouniversitario.required' => 'El registro universitario es obligatorio.',
            '*.registrouniversitario.unique' => 'El registro universitario ya existe en la base de datos.',
            '*.email.email' => 'El correo electrónico no es válido.',
            '*.email.unique' => 'El correo electrónico ya existe en la base de datos.',
        ];
    }
}
