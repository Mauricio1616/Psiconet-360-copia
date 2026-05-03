<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use SoftDeletes;
    use HasApiTokens;
    use HasRoles;

    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    protected $guard_name = 'web'; // ← Importante si usas Sanctum


    protected $fillable = [
        'name',
        'apellido',
        'numWhatsapp',
        'email',
        'password',
        'registroUniversitario',
        'numeroCi',
        'genero',
        'fechaNacimiento',
        'presentacion',
        'estadoCuenta',
        'profile_photo_path',
        'portada_photo_path',
        'datos_actualizados',
    ];

    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'userId');
    }
    public function documentoFormals()
    {
        return $this->hasMany(DocumentoFormal::class);
    }
    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class);
    }
    // relacion con libros
    public function libros()
    {
        return $this->hasMany(Libro::class);
    }

    // relacion con encuestas creadas
    public function encuestas()
    {
        return $this->hasMany(Encuesta::class);
    }

    // relacion con votos realizados
    public function votosEncuestas()
    {
        return $this->hasMany(VotoEncuesta::class);
    }

    // relacion con materias (para docentes)
    public function materias()
    {
        return $this->belongsToMany(Materia::class, 'materia_docentes');
    }
    // relacion con inscripciones
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
    // instituciones que el usuario ha creado
    public function institucionesPropias()
    {
        return $this->hasMany(Institucion::class, 'user_id');
    }

    // instituciones que el usuario sigue
    public function institucionesSeguidas()
    {
        return $this->belongsToMany(Institucion::class, 'institucion_user');
    }

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'registroUniversitario' => 'string',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (User $user) {
            // Asignar rol 'estudiante' por defecto a usuarios recién creados
            if (!$user->hasAnyRole(['administrador', 'estudiante'])) {
                $user->assignRole('estudiante');
            }
        });
    }
}
